import { createRouter, createWebHistory } from "vue-router";
import axiosInstance from "../plugins";

const routes = [
    {
        path: "/",
        component: ()=>import('../contentWrapper.vue'),
        children:[
            {
                path: "",
                component: ()=>import('../pages/home.vue')
            },
            {
                path: "login",
                component: ()=>import('../pages/login.vue')
            },
            {
                path: "inscription",
                component: ()=>import('../pages/inscription.vue')
            },
            {
                path: "assurance",
                component: ()=>import('../pages/assurance.vue'),
                meta: {requiresAuth: true},
            },
            {
                path: "tarifs",
                component: ()=>import('../pages/tarif.vue'),
                meta: {requiresAuth: true, adminOnly: true},
            },
            {
                path: "paiement",
                redirect: "/assurance"
            },
            {
                path: "paiement/success",
                component: ()=>import('../pages/payment-success.vue')
            },
            {
                path: "paiement/cancel",
                component: ()=>import('../pages/payment-cancel.vue')
            },
            {
                path: "paiement-annule",
                component: ()=>import('../pages/payment-cancel.vue')
            },
            {
                path: "paiement-succes",
                component: ()=>import('../pages/payment-success.vue')
            },

        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition){
        return savedPosition || {top:0}
    }
})

export async function isAuthenticated(){
    try {
        const token = localStorage.getItem("token");
        // Si aucun token, ne pas appeler l'API -> évite les 401 au démarrage
        if (!token) {
            return null;
        }

        // Essayer d'abord en tant que client
        try {
            const resClient = await axiosInstance.get('/client')
            if (resClient.status === 200) {
                return resClient.data.Client
            }
        } catch {}

        // Puis en tant qu'utilisateur (admin)
        try {
            const resUser = await axiosInstance.get('/user')
            if (resUser.status === 200) {
                return resUser.data.User
            }
        } catch {}

    } catch (error) {
        console.error(
            "Erreur lors de la vérification de l'authentification :",
            error
        );
        return null;
    }
}

router.beforeEach(async (to, from, next) => {
    // Fermer tout overlay/menu du thème qui pourrait bloquer les clics/saisie
    try {
        document.querySelectorAll('.sidebar-overlay, .menu-overlay').forEach(el => {
            el.classList.remove('show');
            el.style.display = 'none';
        });
        document.querySelectorAll('.responsive__menu').forEach(el => el.classList.remove('show'));
    } catch {}
    if (to.matched.some((record) => record.meta.requiresAuth)){
        try {
            
            const auth = await isAuthenticated()
            const token = localStorage.getItem("token");

            if (auth && token){
                // Admin-only routes
                if (to.matched.some(r => r.meta.adminOnly)){
                    try {
                        const resUser = await axiosInstance.get('/user')
                        if (resUser.status === 200) {
                            return next()
                        }
                    } catch {}
                    // Not admin -> redirect to dashboard assurance
                    return next('/assurance')
                }
                next()
            }else{
                next('/login')
            }

        } catch (error) {
            console.error(
                "Erreur lors de la vérification de l'authentification :",
                error
            );
            next("/login");
        }
    }else{
        // Rediriger les utilisateurs authentifiés accédant à la page de connexion
        if (to.path === '/login' ) {
            const auth = await isAuthenticated()
            const token = localStorage.getItem("token");
            if (auth && token) {
                next('/assurance')
            } else {
                next()
            }
        } else {
            next();
        }
    }
})

export default router