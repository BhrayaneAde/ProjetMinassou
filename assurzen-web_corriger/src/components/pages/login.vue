<template>
    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb__area" style="background-image: url(assets/img/banner/breadcrumb.jpg);">
        <div class="container">
            <div class="breadcrumb__area-content">
                <h2>Se connecter</h2>
                <span>
                    <RouterLink to="/">
                        <i class="fas fa-home"></i>
                        Accueil
                    </RouterLink>
                    <i class="fas fa-chevron-right"></i>
                    Connexion
                </span>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->

    <!-- Login Area Start -->
    <div class="login__area section-padding">
        <div class="container ">
            <form @submit.prevent="LoginForm" class="login-form mb-4">
                <h2>Connexion</h2>
                <div v-if="errorMessage" class="alert alert-danger" role="alert">{{ errorMessage }}</div>
                <div class="form-group">
                    <label for="email">Numéro de téléphone <span>*</span></label>
                    <input
                        type="tel"
                        id="email"
                        required
                        v-model="dataLogin.phone"
                        @input="filterDigits"
                        inputmode="numeric"
                        autocomplete="tel"
                        placeholder="Ex: 97000000"
                    >
                    <span v-if="isEmpty.phone" class="text-danger">{{ msgInput.phone }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Mot de passe <span>*</span></label>
                    <input
                        type="password"
                        id="password"
                        required
                        v-model="dataLogin.password"
                        autocomplete="current-password"
                        autocapitalize="off"
                        spellcheck="false"
                    >
                    <span v-if="isEmpty.password" class="text-danger">{{ msgInput.password }}</span>
                </div>
                <button class="btn-one mb-3" disabled v-if="isLoader" aria-busy="true">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </button>
                <button v-else type="submit" class="btn-one mb-3" :disabled="isLoader">Se connecter</button>
            </form>
            <p style="display: flex; align-items: center; justify-content: center;">Vous n'avez pas de compte ? <a @click="showModal" class="ms-2" style="text-decoration: underline; cursor: pointer;"> Inscrivez-vous</a></p>
        </div>
    </div>
    <!-- Login Area End -->

    <!--  Modal content for the Large example -->
    <div class="modal fade" id="history_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">📄 Contrat d’adhésion</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">1. Introduction</h6>
                        <p>
                            Bienvenue sur notre plateforme de déposit pour le renouvellement
                            de votre assurance. En utilisant nos services, vous acceptez les
                            termes et conditions de ce contrat d’adhésion.
                        </p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">2. Objet du Contrat</h6>
                        <p>
                            Ce contrat définit les droits et obligations des utilisateurs et de la plateforme en ce qui
                            concerne la gestion des fonds déposés pour l’assurance des véhicules immatriculés lors de
                            l’inscription.
                        </p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">3. Conditions d’Utilisation</h6>
                        <ul>
                            <li>
                                Vous devez être majeur ou disposer d’une autorisation parentale pour utiliser nos
                                services.
                            </li>
                            <li>
                                Vous êtes responsable de la confidentialité de vos identifiants et de toutes les opérations
                                effectuées sous votre compte
                            </li>
                            <li>
                                L’assurance ne couvre que les véhicules immatriculés et renseignés lors de l’inscription.
                            </li>
                            <li>
                                Toute fausse déclaration peut entraîner la suspension ou la suppression de votre compte.
                            </li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">4. Sécurité et Protection des Données</h6>
                        <ul>
                            <li>Nous nous engageons à protéger vos données personnelles conformément aux
                                réglementations en vigueur.</li>
                            <li>
                                Aucune information ne sera partagée avec des tiers sans votre consentement, sauf en cas
                                d’obligation légale.
                            </li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">
                            5. Engagements de la Plateforme
                        </h6>
                        <ul>
                            <li>Assurer la gestion sécurisée des fonds déposés et des informations des utilisateurs</li>
                            <li>Garantir la transparence dans la gestion des services d’assurance liés aux véhicules
                                enregistrés</li>
                            <li>Mettre à disposition un support client pour toute demande ou réclamation.</li>
                            <li>Au terme des dépôts, votre assurance automobile sera renouvelée par AFG assurances
                                ou Atlantique assurances</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">
                            6. Frais liés à utilisation de la plateforme
                        </h6>
                        <ul>
                            <li><strong>Un pourcentage de 4% est appliqué aux dépôts hebdomadaires et quinzaines. </strong></li>
                            <li><strong>Un pourcentage de 3% est appliqué aux dépôts mensuels.</strong></li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary">7. Résiliation</h6>
                        <ul>
                            <li>
                                <strong>L’utilisateur peut à tout moment résilier le contrat à raison que la plateforme lui
                                prélève de son solde, 8% de la prime nette l’assurance choisie. Il entrera en
                                possession du solde restant au plus tard 15 jours après la notification de résiliation.</strong>
                            </li>
                            <li>L'utilisateur souscrivant à un déposit de 12 mois par exemple s'engage à respecter son
                            engagement. En cas de suspension, il peut reprendre ses versements à tout moment avant
                            l'échéance. Une fois l’échéance passée, nous serons obligés de vous appliquer ce qui est dit
                            au niveau de 6-1.</li>
                            <li>La plateforme se réserve le droit de suspendre ou résilier un compte en cas de non-respect
                                des conditions du contrat</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">8. Acceptation</h6>
                        <p>
                            En cochant la case ci-dessous et en validant votre inscription, vous reconnaissez avoir lu,
                            compris et accepté les termes de ce contrat.
                        </p>
                        <div class="form-check">
                            <input class="form-check-input" v-model="accepte" type="checkbox" id="acceptContract"/>
                            <label class="form-check-label" for="acceptContract">
                            J’ai lu et j’accepte les termes du contrat.
                            </label>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger me-3" data-bs-dismiss="modal">Fermer</button>
                    
                    <button :disabled="!accepte" @click="urlRoute" class="btn btn-primary" >Accepter et continuer</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

</template>

<script setup>

    import { onMounted, ref } from 'vue';
    import { RouterLink, useRouter } from 'vue-router';
    import axiosInstance from "../plugins";

    let addmodal;

    const dataLogin = ref({
        phone:'',
        password:''
    })
    const isEmpty = ref({})
    const msgInput = ref({})
    const errorMessage = ref("")
    const isLoader = ref(false)
    const accepte = ref(false)
    const router = useRouter()


    const inputIsEmpty = ()=>{
        if (dataLogin.value.phone.trim() === "") {
            isEmpty.value.phone = true
            msgInput.value.phone = "Veuillez saisie votre numéro de téléphone"
        }else{
            isEmpty.value.phone = false
            msgInput.value.phone = ""
        }
        if (dataLogin.value.password.trim() === "") {
            isEmpty.value.password = true
            msgInput.value.password = "Veuillez saisie votre mot de passe"
        }else{
            isEmpty.value.password = false
            msgInput.value.password = ""
        }
    }

    const LoginForm = async ()=>{
        inputIsEmpty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty) {
            try {

                isLoader.value = true
                const res = await axiosInstance.post('/loginclient', dataLogin.value)
                if (res.status === 200) {

                    localStorage.setItem('token', res.data.token)


                    isLoader.value = false
                    // Naviguer sans recharger toute la page
                    router.push('/assurance')
                }

            } catch (error) {
                console.log(error)
                // Message d'erreur côté backend si présent
                errorMessage.value =
                    (error?.response?.data?.message) ||
                    (error?.response?.data?.error) ||
                    'Identifiants invalides. Veuillez réessayer.'
                isLoader.value = false
            }
        }
    }

    const filterDigits = (e) => {
        // Ne garder que les chiffres
        dataLogin.value.phone = e.target.value.replace(/\D/g, '');
    };

    const showModal = () => {
        addmodal.show()
    }

    const urlRoute = ()=>{
        router.push('/inscription')
        addmodal.hide()
    }

    onMounted(()=>{
        addmodal = new bootstrap.Modal(document.getElementById('history_customer'))
        // Fermer toute superposition potentielle du thème sur la page de login
        try {
            document.querySelectorAll('.sidebar-overlay, .menu-overlay').forEach(el => {
                el.classList.remove('show');
                el.style.display = 'none';
            });
            document.querySelectorAll('.responsive__menu').forEach(el => el.classList.remove('show'));
        } catch {}
    })

</script>

<style>

</style>