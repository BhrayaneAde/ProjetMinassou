<template>
  <!-- Main Wrapper -->
  <div class="main-wrapper login-body">
            <div class="login-wrapper">
            	<div class="container">
					<!-- <img class="img-fluid logo-dark mb-2" src="/assets/img/logo.png" alt="Logo">
					<img class="img-fluid logo-light mb-2" src="/assets/img/logo-white.png" alt="Logo"> -->
                	<div class="loginbox">
                        <div class="login-right">
							<div class="login-right-wrap">
								<h1>Modifier mon mot de passe </h1>
								<p class="account-subtitle">Veuillez saisir votre nouveau mot de passe</p>

								<!-- Form -->
								<div>
									<div class="input-block mb-3">
										<label class="form-control-label">Nouveau mot de passe</label>
										<input class="form-control" :class="isEmpty.password ? 'is-invalid border border-danger' : ''" v-model="data.password" type="password">
                                        <div v-if="isEmpty.password" class="invalid-feedback">
                                            {{ msgInput.password }}
                                        </div>
									</div>
                                    <div class="input-block mb-3">
										<label class="form-control-label">Confirmez le mot de passe</label>
										<input class="form-control" :class="isEmpty.password_confirmation ? 'is-invalid border border-danger' : ''" v-model="data.password_confirmation" type="password">
                                        <div v-if="isEmpty.password_confirmation" class="invalid-feedback">
                                            {{ msgInput.password_confirmation }}
                                        </div>
									</div>
									<div class="input-block mb-0">
                                        <button disabled v-if="isLoader" class="btn btn-lg btn-primary w-100">
                                            <div class="spinner-border text-light" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </button>
                                        <button v-else class="btn btn-lg btn-primary w-100" @click="resetPassword">Modifier</button>
									</div>
								</div>
								<!-- /Form -->
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- /Main Wrapper -->
</template>

<script setup>
    import { onMounted, ref } from 'vue';
    import { isAuthenticated } from '../../router.js';
    import Swal from 'sweetalert2';
    import { useRouter } from 'vue-router';
import axiosInstance from '../../plugin';

    const currentUser = ref({})

    const data = ref({
        password:"",
        password_confirmation:"",
    })
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const router = useRouter()

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    const inputEmty = ()=>{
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

    const resetPassword = async ()=>{
        inputEmty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty) {
            try {
                isLoader.value = true
                const user = await isAuthenticated()
                const res = await axiosInstance.put('/resetpasswords/'+user.id,data.value,{
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                if (res.status === 200) {
                    isLoader.value = false
                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "success",
                        text:"Modification éffectué",
                        timerProgressBar: true,
                        showConfirmButton: false,
                        timer: 3000
                    })
                    data.value= {
                        password:"",
                        password_confirmation:"",
                    }
                    router.push('/')
                }
            } catch (error) {
                console.log(error)
                if (error.response.status === 422) {
                    isLoader.value = false
                    isEmpty.value.password_confirmation = true
                    msgInput.value.password_confirmation = "Vous n'aviez pas entré le même mot de passe"
                }
            }
        }
    }

    onMounted(()=>{
        CurrentUserFunction()
    })
</script>

<style>

</style>
