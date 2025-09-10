<template>
    <!-- Breadcrumb Area Start -->
    <div class="breadcrumb__area" style="background-image: url(assets/img/banner/breadcrumb.jpg);">
        <div class="container">
            <div class="breadcrumb__area-content">
                <h2>S'inscription</h2>
                <span>
                    <RouterLink to="/">
                        <i class="fas fa-home"></i>
                        Accueil
                    </RouterLink>
                    <i class="fas fa-chevron-right"></i>
                    Inscription
                </span>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End -->


    <div class="container py-5">
        <h2>Crée un compte</h2>
        <div class="card mt-3">
            <div class="card-body">
                <form @submit.prevent="AddClient">
                    <div class="row mb-3">

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Nom :</label>
                                <input type="text" name="" id="" v-model="data.nom">
                                <span v-if="isEmpty.nom" class="text-danger">{{ msgInput.nom }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Prénoms :</label>
                                <input type="text" name="" id="" v-model="data.prenom">
                                <span v-if="isEmpty.prenom" class="text-danger">{{ msgInput.prenom }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Email :</label>
                                <input type="email" name="" id="" v-model="data.email">
                                <span v-if="isEmpty.email" class="text-danger">{{ msgInput.email }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Téléphone :</label>
                                <input type="text" name="" id="" @input="filterDigits" v-model="data.phone">
                                <span v-if="isEmpty.phone" class="text-danger">{{ msgInput.phone }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Genre :</label>
                                <select class="form-control " style="height: 60px;" v-model="data.genre">
                                    <option value="">Selectionnez un genre</option>
                                    <option value="M">Homme</option>
                                    <option value="F">Femme</option>
                                </select>
                                <span v-if="isEmpty.genre" class="text-danger">{{ msgInput.genre }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Date de naissance :</label>
                                <input type="date" name="" id="" v-model="data.naissance">
                                <span v-if="isEmpty.naissance" class="text-danger">{{ msgInput.naissance }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Lieu :</label>
                                <input type="text" name="" id="" v-model="data.lieu">
                                <span v-if="isEmpty.lieu" class="text-danger">{{ msgInput.lieu }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Ville :</label>
                                <input type="text" name="" id="" v-model="data.ville">
                                <span v-if="isEmpty.ville" class="text-danger">{{ msgInput.ville }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Quartier :</label>
                                <input type="text" name="" id="" v-model="data.quartier">
                                <span v-if="isEmpty.quartier" class="text-danger">{{ msgInput.quartier }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">NPI (Numéro Personnelle d'Identification) :</label>
                                <input type="text" name="" id="" v-model="data.npi">
                                <span v-if="isEmpty.npi" class="text-danger">{{ msgInput.npi }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Mot de passe :</label>
                                <input type="password" name="" id="" v-model="data.password">
                                <span v-if="isEmpty.password" class="text-danger">{{ msgInput.password }}</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="">Confirmez le mot de passe :</label>
                                <input type="password" name="" id="" v-model="data.password_confirmation">
                                <span v-if="isEmpty.password_confirmation" class="text-danger">{{ msgInput.password_confirmation }}</span>
                            </div>
                        </div>

                    </div>
                    <div style="display: flex; align-items: center; justify-content: center;width: 100%; flex-direction: column; " class="btns">
                        <button class="btn-one mb-3" disabled v-if="isLoader">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                        <button v-else style="border-radius: 30px; width: 25%; display: flex; align-items: center; justify-content: center; " type="submit" class="btn-one mb-2">S'inscrire</button>
                        <p style="display: flex; align-items: center; justify-content: center;">Vous avez déjà un compte ? <RouterLink to="/login" class="ms-2" style="text-decoration: underline;"> Connectez-vous</RouterLink></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

</template>

<script  setup>
    import { ref } from 'vue';
import axiosInstance from '../plugins';
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';

    const data = ref({
        nom:"",
        prenom:"",
        email:"",
        phone:"",
        genre:"",
        naissance:"",
        ville:"",
        quartier:"",
        npi:"",
        lieu:"",
        password:"",
        password_confirmation:"",
        bgcolor:"",
        user_id:"",
    })

    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const router = useRouter()

    const inputEmty = ()=>{

        const today = new Date();
        const birthDate = new Date(data.value.naissance);
        const age = today.getFullYear() - birthDate.getFullYear();
        const month = today.getMonth();
        const day = today.getDate();


        if (data.value.nom.trim() === '') {
            isEmpty.value.nom = true
            msgInput.value.nom = 'Ce champs est vide'
        }else{
            isEmpty.value.nom = false
            msgInput.value.nom = ''
        }
        if (data.value.prenom.trim() === '') {
            isEmpty.value.prenom = true
            msgInput.value.prenom = 'Ce champs est vide'
        }else{
            isEmpty.value.prenom = false
            msgInput.value.prenom = ''
        }
        if (data.value.genre.trim() === '') {
            isEmpty.value.genre = true
            msgInput.value.genre = 'Ce champs est vide'
        }else{
            isEmpty.value.genre = false
            msgInput.value.genre = ''
        }

        if (data.value.lieu.trim() === '') {
            isEmpty.value.lieu = true
            msgInput.value.lieu = 'Ce champs est vide'
        }else{
            isEmpty.value.lieu = false
            msgInput.value.lieu = ''
        }

        if (data.value.email.trim() === '') {
            isEmpty.value.email = true
            msgInput.value.email = 'Ce champs est vide'
        }else{
            isEmpty.value.email = false
            msgInput.value.email = ''
        }
        if (data.value.phone === '') {
            isEmpty.value.phone = true
            msgInput.value.phone = 'Ce champs est vide'
        }else if (!/^\d{10}$/.test(data.value.phone)) {
            isEmpty.value.phone = true
            msgInput.value.phone = 'Format de numéro de téléphone invalide. Doit contenir 10 chiffres.'
        }else{
            isEmpty.value.phone = false
            msgInput.value.phone = ''
        }

        if (data.value.naissance === '') {
            isEmpty.value.naissance = true
            msgInput.value.naissance = 'Ce champs est vide'
        }else if(age < 18 || (age === 18 && (month < birthDate.getMonth() || (month === birthDate.getMonth() && day < birthDate.getDate())))){
            isEmpty.value.naissance = true
            msgInput.value.naissance = 'Vous devez avoir au moins 18 ans'
        }else{
            isEmpty.value.naissance = false
            msgInput.value.naissance = ''
        }

        if (data.value.ville === '') {
            isEmpty.value.ville = true
            msgInput.value.ville = 'Ce champs est vide'
        }else{
            isEmpty.value.ville = false
            msgInput.value.ville = ''
        }
        if (data.value.quartier === '') {
            isEmpty.value.quartier = true
            msgInput.value.quartier = 'Ce champs est vide'
        }else{
            isEmpty.value.quartier = false
            msgInput.value.quartier = ''
        }
        if (data.value.npi === '') {
            isEmpty.value.npi = true
            msgInput.value.npi = 'Ce champs est vide'
        }else{
            isEmpty.value.npi = false
            msgInput.value.npi = ''
        }
        if (data.value.password.trim() === '') {
            isEmpty.value.password = true
            msgInput.value.password = 'Ce champs est vide'
        }else{
            isEmpty.value.password = false
            msgInput.value.password = ''
        }
        if (data.value.password_confirmation.trim() === '') {
            isEmpty.value.password_confirmation = true
            msgInput.value.password_confirmation = 'Ce champs est vide'
        }else{
            isEmpty.value.password_confirmation = false
            msgInput.value.password_confirmation = ''
        }
    }

    const color = (() => {
        let c;
        while (!c || c === "ffffff") {
            c = Math.floor(Math.random() * 16777215).toString(16).padStart(6, "0");
        }
        return `#${c}`;
    })();

    const AddClient = async ()=>{
        inputEmty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty) {
            try {
                isLoader.value = true
                data.value.bgcolor = color
                data.value.user_id = 3
                const res = await axiosInstance.post('/addclient',data.value,{
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                if (res.status === 200) {
                    isLoader.value = false
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: "Enrégistrement éffectuer avec succès",
                        showConfirmButton: false,
                        timer: 1500
                    })
                    data.value = {
                        nom:"",
                        prenom:"",
                        email:"",
                        phone:"",
                        genre:"",
                        naissance:"",
                        ville:"",
                        quartier:"",
                        npi:"",
                        password:"",
                        password_confirmation:"",
                        bgcolor:"",
                        user_id:"",
                    }
                    router.push('/login')
                }
            } catch (error) {
                isLoader.value = false
                // Gérer les erreurs de validation Laravel (422)
                if (error.response && error.response.status === 422) {
                    const payload = error.response.data || {}
                    const errors = payload.errors || {}
                    // Réinitialiser les états
                    isEmpty.value = {}
                    msgInput.value = {}
                    // Mapper les messages backend sur les champs
                    Object.entries(errors).forEach(([field, messages]) => {
                        isEmpty.value[field] = true
                        msgInput.value[field] = Array.isArray(messages) ? messages[0] : String(messages)
                    })
                    // Feedback utilisateur
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation',
                        text: 'Veuillez corriger les champs indiqués.',
                    })
                    console.error('Validation 422:', payload)
                } else {
                    console.error(error)
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: "Une erreur s'est produite. Veuillez réessayer.",
                    })
                }
            }
        }
    }

    const filterDigits = (e) => {
        // Ne garder que les chiffres
        data.value.phone = e.target.value.replace(/\D/g, '');
    };

</script>

<style>

</style>