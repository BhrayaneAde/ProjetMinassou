<template>
    <!-- Main Wrapper -->
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">

                <!-- <img class="img-fluid logo-dark mb-2 logo-color" src="/assets/img/logo.png" alt="Logo">
                <img class="img-fluid logo-light mb-2" src="/assets/img/logo2-white.png" alt="Logo"> -->
                <div class="loginbox">

                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1>Connexion</h1>
                            <p class="account-subtitle">Connectez-vous pour accédé à vos données</p>

                            <div class="input-block mb-3">
                                <label class="form-control-label">Email</label>
                                <input type="email" :class="isEmpty.email ? 'is-invalid border border-danger' : ''" v-model="dataLogin.email" class="form-control">
                                <div v-if="isEmpty.email" class="invalid-feedback">
                                    {{ msgInput.email }}
                                </div>
                            </div>
                            <div class="input-block mb-3">
                                <label class="form-control-label">Mot de passe</label>
                                <div class="pass-group">
                                    <input :type="showPassword ? 'text' : 'password'" :class="isEmpty.password ? 'is-invalid border border-danger' : ''" v-model="dataLogin.password" class="form-control pass-input">
                                    <span @click="toggleShow" :class="!showPassword ? 'fas fa-eye toggle-password' : 'fas fa-eye-slash toggle-password'"></span>
                                    <div v-if="isEmpty.password" class="invalid-feedback">
                                        {{ msgInput.password }}
                                    </div>
                                </div>

                            </div>
                            <div class="input-block mb-3">
                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-6 text-end">
                                        <RouterLink class="forgot-link" to="/forgotPassword">Mot de Passe Oublié ?</RouterLink>
                                    </div>
                                </div>
                            </div>
                            <button disabled v-if="isLoader" class="btn btn-primary w-100">
                                <div class="spinner-border text-light" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                            <button v-else class="btn btn-lg  btn-outline-primary w-100" @click="LoginForm" type="submit">Se connecter</button>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
</template>

<script setup>
    import { ref } from 'vue';
    import { RouterLink, useRouter } from 'vue-router';
    import axiosInstance from '../../plugin';

    const showPassword = ref(false)

    const dataLogin = ref({
        email:'',
        password:''
    })
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)

    const router = useRouter()

    const inputIsEmpty = ()=>{
        if (dataLogin.value.email.trim() === "") {
            isEmpty.value.email = true
            msgInput.value.email = "Veuillez saisie l'adresse email"
        }else{
            isEmpty.value.email = false
            msgInput.value.email = ""
        }
        if (dataLogin.value.password.trim() === "") {
            isEmpty.value.password = true
            msgInput.value.password = "Veuillez saisie votre mot de passe"
        }else{
            isEmpty.value.password = false
            msgInput.value.password = ""
        }
    }

    const toggleShow = ()=>{
        showPassword.value = !showPassword.value;
    }

    const LoginForm = async ()=>{
        inputIsEmpty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty) {
            try {

                isLoader.value = true
                const res = await axiosInstance.post('/login', dataLogin.value)
                if (res.status === 200) {

                    // if (res.data.user.status === 0) {
                    //     errorMsg.value = true
                    // }else{
                    //     errorMsg.value = false
                    // }

                    localStorage.setItem('token', res.data.token)

                    isLoader.value = false

                    router.push('/')
                }

            } catch (error) {
                if (error.response) {
                    if (error.response.status === 401) {
                        isLoader.value = false
                        isEmpty.value.email = true
                        isEmpty.value.password = true
                        msgInput.value.email = error.response.data.message
                        msgInput.value.password = error.response.data.message
                    } else {
                        console.error("Erreur du serveur :", error.response.data.message || "Veuillez réessayer plus tard.");
                    }
                }
            }
        }
    }

</script>

<style>

</style>
