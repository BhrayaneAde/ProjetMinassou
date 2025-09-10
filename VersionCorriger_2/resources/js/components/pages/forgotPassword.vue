<template>
    <!-- Main Wrapper -->
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <!-- <img class="img-fluid logo-dark mb-2" src="/assets/img/logo.png" alt="Logo">
                <img class="img-fluid logo-light mb-2" src="/assets/img/logo2-white.png" alt="Logo"> -->
                <div class="loginbox">
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1>Mot de Passe Oublié ?</h1>
                            <p class="account-subtitle">Veuillez saisir votre adresse email</p>

                            <!-- Form -->
                            <div>
                                <div class="input-block mb-3">
                                    <label class="form-control-label">Adresse Email</label>
                                    <input class="form-control" :class="isEmpty.email ? 'is-invalid border border-danger' : ''" v-model="data.email" type="text">
                                    <div v-if="isEmpty.email" class="invalid-feedback">
                                        {{ msgInput.email }}
                                    </div>
                                </div>
                                <div class="input-block mb-0">
                                    <button disabled v-if="isLoader" class="btn btn-lg btn-primary w-100">
                                        <div class="spinner-border text-light" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </button>
                                    <button v-else class="btn btn-lg btn-primary w-100" @click="sendCodeMail">Recevoir un code</button>
                                </div>
                            </div>
                            <!-- /Form -->
                            <div class="text-center dont-have" v-if="Object.keys(getuser).length > 0">Vous avez reçus un code par mail ? <a @click="showModal">Cliquez ici</a></div>
                            <div class="text-center mt-3">Connaissez-vous votre mot de passe ? <RouterLink to="/login">Se connecter</RouterLink></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!--  Modal content for the Large example -->
    <div class="modal fade" id="add_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable ">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Vérification du code</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="inputsCode">
                        <input v-for="(digit, index) in code" :key="index"
                            type="text"
                            maxlength="1"
                            class="w-12 h-12 text-center border rounded text-xl"
                            :class="isEmptyCode.code ? 'is-invalid border border-danger' : ''"
                            v-model="code[index]"
                            @input="focusNext(index, $event)"
                            @keydown.backspace="focusPrev(index, $event)"
                            ref="inputs"
                        />

                    </div>
                    <div v-if="isEmptyCode.code" class=" ms-4 mt-3 text-danger">
                        {{ msgInputCode.code }}
                    </div>

                </div>
                <div class="modal-footer mt-3">
                    <button disabled v-if="isLoader" class="btn btn-primary">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    </button>
                    <button v-else type="button" class="btn btn-primary" @click="VerifyCode">Vérifier</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

</template>

<script  setup>
    import { onMounted, ref, reactive } from 'vue';
    import { RouterLink, useRouter } from 'vue-router';
    import axiosInstance from '../../plugin';
import Swal from 'sweetalert2';

    const data = ref({
        email:""
    })

    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const getuser = ref({})

    const code = reactive(['','','','','',''])
    const inputs = ref([])

    const focusNext = (index, event) => {
        const value = event.target.value
        if (value.length === 1 && index < code.length - 1) {
            inputs.value[index + 1].focus()
        }
    }

    const focusPrev = (index, event) => {
        if (!code[index] && index > 0) {
            inputs.value[index - 1].focus()
        }
    }

    const dataVerify = ref({
        email: "",
        reset_code: ""
    });
    const isEmptyCode = ref({})
    const msgInputCode = ref({})


    let addmodal;

    const router = useRouter()

    const inputIsEmpty = ()=>{
        if (data.value.email.trim() === "") {
            isEmpty.value.email = true
            msgInput.value.email = "Veuillez saisie l'adresse email"
        }else{
            isEmpty.value.email = false
            msgInput.value.email = ""
        }
    }

    const sendCodeMail = async ()=>{
        inputIsEmpty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty){
            try {
                isLoader.value = true
                const res = await axiosInstance.post('/sendcode',data.value)
                if (res.status === 200) {
                    isLoader.value = false
                    getuser.value = res.data.user
                    addmodal.show()
                }
            } catch (error) {
                console.log(error)
                if (error.response.status === 404) {
                    isLoader.value = false
                    isEmpty.value.email = true
                    msgInput.value.email = error.response.data.message
                }
            }
        }
    }

    const codeEmpty = ()=>{
        const filled = code.every((digit) => digit.trim() === '')
        if (filled) {
            isEmptyCode.value.code = true
            msgInputCode.value.code = 'Veuillez entrer le code complet'
        } else {
            isEmptyCode.value.code = false
            msgInputCode.value.code = ''
        }
    }

    const VerifyCode = async ()=>{
        codeEmpty()
        const allEmpty = Object.values(isEmptyCode.value).every(value => value === false)
        if (allEmpty) {
            try {
                isLoader.value = true
                dataVerify.value.email = getuser.value.email
                dataVerify.value.reset_code = code.join('')

                const res = await axiosInstance.post('/verifycode',dataVerify.value)
                if (res.status === 200) {
                    isLoader.value = false
                    localStorage.setItem('token', res.data.token)
                    data.value.email = ""
                    dataVerify.value = {
                        email: "",
                        reset_code: ""
                    }
                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "success",
                        text:"Code vérifié avec succès et connexion effectuée",
                        timerProgressBar: true,
                        showConfirmButton: false,
                        timer: 3000
                    })
                    addmodal.hide()
                    router.push('/changePassword')
                }
            } catch (error) {
                console.log(error)
                if (error.response.status === 400) {
                    isLoader.value = false
                    isEmptyCode.value.code = true
                    msgInputCode.value.code = error.response.data.message
                }
            }
        }
    }

    const showModal = ()=>{
        addmodal.show()
    }

    onMounted(()=>{
        addmodal = new bootstrap.Modal(document.getElementById('add_customer'))
        inputs.value[0]?.focus()

    })



</script>

<style scoped>
    .inputsCode{
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .inputsCode input{
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 20px;
        width: 60px;
        height: 60px;
    }
</style>
