<template>
  <div class="content container-fluid">
    <div class="row">

        <div class="col-xl-12 col-md-8">
            <div class="card">
                <div class="card-body w-100">
                    <div class="content-page-header">
                        <h5 class="setting-menu">Paramètre du compte</h5>
                    </div>
                    <div class="row">
                        <div class="profile-picture">
                            <div class="upload-profile me-2">
                                <div class="profile-img" v-if="currentUser.photo !== null">
                                    <img id="blah" class="avatar" :src="currentUser.photo" alt="profile-img">
                                </div>
                            </div>
                            <div class="img-upload">
                                <label class="btn btn-primary" v-if="currentUser.photo === null">
                                    Chosir une photo de profils <input type="file" @change="handleFileImg" class="upload" accept="image/*">
                                </label>
                                <button v-else @click="delImage" class="btn btn-remove">Delete</button>
                                <div class="progress mt-3 " v-if="ShowProgress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" :style="{ width: percent + '%' }" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">{{ percent }}%</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-title">
                                <h5>Information de l'utilisateur</h5>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-3">
                                <label>Nom</label>
                                <input type="text"  v-model="currentUser.nom" class="form-control" placeholder="Enter First Name">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-3">
                                <label>Prénom</label>
                                <input type="text" v-model="currentUser.prenom" class="form-control" placeholder="Enter Last Name">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-3">
                                <label>Email</label>
                                <input type="text" v-model="currentUser.email" class="form-control" placeholder="Enter Email Address">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-3">
                                <label>Téléphone</label>
                                <input type="text" v-model="currentUser.phone" class="form-control" placeholder="Enter Mobile Number">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-0">
                                <label>Genre</label>
                                <select v-model="currentUser.genre" class="form-select">
                                    <option value="">Selectionnez un genre</option>
                                    <option value="M">Masculin</option>
                                    <option value="F">Féminin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="input-block mb-3">
                                <label>Role</label>
                                <input type="text" v-model="currentUser.role" class="form-control" disabled>
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="btn-path text-end">
                                <button disabled v-if="isLoader" class="btn btn-primary">
                                    <div class="spinner-border text-light" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>
                                <button v-else @click="UpdateUserInformation" class="btn btn-primary">Enrégistré les modification</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
  </div>
</template>

<script setup>

    import { onMounted, ref } from 'vue';
    import { isAuthenticated } from '../../router';
    import axiosInstance from '../../plugin';
    import Swal from 'sweetalert2';

    const currentUser = ref([])
    const isLoader = ref(false)

    const ShowProgress = ref(false)
    const ShowUploded = ref(false)
    const percent = ref('')
    const names = ref('')
    const size = ref('')

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    const handleFileImg = async (event)=>{
        const selectImg = event.target.files[0]
        if (selectImg && selectImg.type.startsWith('image/')){
            const formData = new FormData()
            formData.append('photo',selectImg)

            try {

                const res = await axiosInstance.post('/uploadimg',formData,{
                    onUploadProgress: (ProgressEvent)=>{
                        const percentCompleted = Math.round((ProgressEvent.loaded * 100) / ProgressEvent.total)
                        percent.value = percentCompleted
                        names.value = selectImg.name

                        if (percent.value < 100) {
                            ShowProgress.value = true
                        }else if(percent.value && selectImg.name){
                            ShowProgress.value= false
                            ShowUploded.value = true
                        }

                        if (selectImg.size < 1000) {
                            size.value = selectImg.size + " o";
                        } else if (selectImg.size >= 1000 && selectImg.size < 1000000) {
                            size.value = (selectImg.size / 1000).toFixed(2) + " ko";
                        } else if (selectImg.size >= 1000000) {
                            size.value = (selectImg.size / 1000000).toFixed(2) + " Mo";
                        }

                    }
                })

                if (res.status === 200) {
                    currentUser.value.photo = res.data.image_url
                }

            } catch (error) {
                console.log(error)
            }
        }
    }

    const delImage = async () =>{
        const res = await axiosInstance.post('/deleteimg',{photo: currentUser.value.photo})
        if (res.status === 200) {
            currentUser.value.photo = null
        }
    }

    const UpdateUserInformation = async ()=>{
        try{
            isLoader.value = true
            const res = await axiosInstance.put('/updateuser/'+currentUser.value.id,currentUser.value,{
                headers:{
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                }
            })
            if (res.status === 200) {
                isLoader.value = false
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    text:"Modification Enrégistré",
                    timerProgressBar: true,
                    showConfirmButton: false,
                    timer: 3000
                })
            }
        }catch(error){
            console.log(error)
            if(error.response.status === 500){
                isLoader.value = false
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "error",
                    text:"Veuillez vérifier s'il y a un champs vide",
                    timerProgressBar: true,
                    showConfirmButton: false,
                    timer: 3000
                })
            }
        }
    }

    onMounted(()=>{
        CurrentUserFunction()
    })

</script>

<style>

</style>
