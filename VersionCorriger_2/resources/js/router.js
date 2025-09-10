import { createRouter, createWebHistory } from "vue-router";
import axiosInstance from "./plugin";


const routes = [
    {
        path:"/",
        component : ()=>import('./components/constants/contentWraper.vue'),
        meta: {requiresAuth: true},
        children:[
            {
                path:'',
                component: ()=>import('./components/pages/home.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
            {
                path:'client',
                component: ()=>import('./components/pages/client.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
            {
                path:'categorie',
                component: ()=>import('./components/pages/categorie.vue'),
                meta: {roles: ['superadmin','administrateur'] }
            },
            {
                path:'tarifs',
                component: ()=>import('./components/pages/tarifs.vue'),
                meta: {roles: ['superadmin','administrateur'] }
            },
            {
                path:'assurance',
                component: ()=>import('./components/pages/assurance.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
            {
                path:'paiement',
                component: ()=>import('./components/pages/paiement.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
            {
                path:'user',
                component: ()=>import('./components/pages/user.vue'),
                meta: {roles: ['superadmin','administrateur'] }
            },
            {
                path:'compte',
                component: ()=>import('./components/pages/compte.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
            {
                path:'password',
                component: ()=>import('./components/pages/password.vue'),
                meta: {roles: ['superadmin','administrateur','commerciale'] }
            },
        ]
    },
    {
        path:"/login",
        component: ()=>import('./components/pages/login.vue')
    },
    {
        path:"/forgotPassword",
        component: ()=>import('./components/pages/forgotPassword.vue')
    },
    {
        path:"/changePassword",
        component: ()=>import('./components/pages/changePassword.vue')
    },
    {
        path:'/unauthorized',
        component: ()=>import('./components/pages/unauth.vue')
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition){
        return savedPosition || {top:0}
    }
})

export async function isAuthenticated() {
    try {
        const res = await axiosInstance.get('/user',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            return res.data.user
        }
    } catch (error) {
        console.error(
            "Erreur lors de la vérification de l'authentification :",
            error
        );
        return null;
    }
}

router.beforeEach(async (to, from, next) => {
    if (to.matched.some((record) => record.meta.requiresAuth)) {
        try {
            const auth = await isAuthenticated()
            const token = localStorage.getItem("token");
            if (auth && token) {

                // Vérifier si le statut de l'utilisateur est égal à 0
                if (auth.status === 0) {
                    localStorage.removeItem("token");
                    return next('/login');
                }

                const requiredRoles = to.meta.roles;
                if (requiredRoles && !requiredRoles.includes(auth.role)) {
                    return next('/unauthorized')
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
        if (to.path === '/login' || to.path === '/forgotPassword') {
            const auth = await isAuthenticated()
            const token = localStorage.getItem("token");
            if (auth && token) {
                next('/')
            } else {
                next()
            }
        } else {
            next();
        }
    }
})

export default router
