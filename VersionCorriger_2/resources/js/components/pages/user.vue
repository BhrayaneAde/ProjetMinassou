<template>
    <div class="content container-fluid">
          <!-- Page Header -->
          <div class="page-header">
              <div class="content-page-header">
                  <h5>Liste des utilisateurs</h5>
                  <div class="list-btn">
                      <ul class="filter-list">
                          <!-- <li>
                              <a class="btn btn-filters w-auto popup-toggle" data-bs-toggle="tooltip"
                                  data-bs-placement="bottom" title="Filter"><span class="me-2"><img src="/assets/img/icons/filter-icon.svg" alt="filter"></span>Filter </a>
                          </li>
                          <li>
                              <div class="dropdown dropdown-action" data-bs-toggle="tooltip" data-bs-placement="top" title="Download">
                                  <a href="#" class="btn-filters" data-bs-toggle="dropdown" aria-expanded="false"><span><i class="fe fe-download"></i></span></a>
                                  <div class="dropdown-menu dropdown-menu-end">
                                      <ul class="d-block">
                                          <li>
                                              <a class="d-flex align-items-center download-item" href="javascript:void(0);" download><i class="far fa-file-pdf me-2"></i>PDF</a>
                                          </li>
                                          <li>
                                              <a class="d-flex align-items-center download-item" href="javascript:void(0);" download><i class="far fa-file-text me-2"></i>CVS</a>
                                          </li>
                                      </ul>
                                  </div>
                              </div>
                          </li>
                          <li>
                              <a class="btn-filters" href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Print"><span><i class="fe fe-printer"></i></span> </a>
                          </li> -->
                          <li>
                              <button class="btn btn-primary" @click="showModal"><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Ajouter un utilisateur</button>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- /Page Header -->


          <div class="row">
              <div class="col-sm-12">
                   <div class="card-table p-2 bg-white" style="border-radius: 10px; overflow-y: scroll;">
                      <div class="card-body">
                          <div class="table">

                            <div class="loader" v-if="isLoaderData" style="width: 100%;height: 400px; display: flex; align-items: center; justify-content: center;">
                                <div class="spinner-border text-primary" style="width: 100px; height: 100px;" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>

                              <DataTable v-else :data="allusers" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,language:{search:'Recherche :',zeroRecords:'Aucun Utilisateur enrégisté',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',lengthMenu: ' _MENU_ entrées par page'}, buttons:buttonsTable}">
                                  <thead class="thead-light">
                                      <tr>
                                          <th>Nom Complet</th>
                                          <th>Téléphone</th>
                                          <th>Role </th>
                                          <th>Status </th>
                                          <th>Created </th>
                                          <th class="no-sort">Actions</th>
                                      </tr>
                                  </thead>
                              </DataTable>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!--  Modal content for the Large example -->
        <div class="modal fade" id="add_user" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Ajouter un Utilisateur</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Nom</label>
                                    <input type="text" :class="isEmpty.nom ? 'is-invalid' : ''" v-model="dataUser.nom" class="form-control rounded-0">
                                    <div v-if="isEmpty.nom" class="invalid-feedback">
                                        {{ msgInput.nom }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Prénom</label>
                                    <input type="text" :class="isEmpty.prenom ? 'is-invalid' : ''" v-model="dataUser.prenom" class="form-control rounded-0">
                                    <div v-if="isEmpty.prenom" class="invalid-feedback">
                                        {{ msgInput.prenom }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Genre</label>
                                    <select :class="isEmpty.genre ? 'is-invalid' : ''" v-model="dataUser.genre" class="form-select rounded-0">
                                        <option value="">Selectionnez un genre</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                    <div v-if="isEmpty.genre" class="invalid-feedback">
                                        {{ msgInput.genre }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Role</label>
                                    <select :class="isEmpty.role ? 'is-invalid' : ''" v-model="dataUser.role" class="form-select rounded-0">
                                        <option value="">Selectionnez un role</option>
                                        <option value="superadmin">Super Admin</option>
                                        <option value="administrateur">Administrateur</option>
                                        <option value="commerciale">Commerciale</option>
                                    </select>
                                    <div v-if="isEmpty.role" class="invalid-feedback">
                                        {{ msgInput.role }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Téléphone</label>
                                    <input type="number" :class="isEmpty.phone ? 'is-invalid' : ''" v-model="dataUser.phone" min="0" class="form-control rounded-0">
                                    <div v-if="isEmpty.phone" class="invalid-feedback">
                                        {{ msgInput.phone }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Adresse email</label>
                                    <input type="email" :class="isEmpty.email ? 'is-invalid' : ''" v-model="dataUser.email" class="form-control rounded-0">
                                    <div v-if="isEmpty.email" class="invalid-feedback">
                                        {{ msgInput.email }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Mot de passe</label>
                                    <input type="password" :class="isEmpty.password ? 'is-invalid' : ''" v-model="dataUser.password" class="form-control rounded-0">
                                    <div v-if="isEmpty.password" class="invalid-feedback">
                                        {{ msgInput.password }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Confirmez le mot de passe</label>
                                    <input type="password" :class="isEmpty.password_confirmation ? 'is-invalid' : ''" v-model="dataUser.password_confirmation" class="form-control rounded-0">
                                    <div v-if="isEmpty.password_confirmation" class="invalid-feedback">
                                        {{ msgInput.password_confirmation }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger me-3" data-bs-dismiss="modal">Fermer</button>
                        <button disabled v-if="isLoader" class="btn btn-primary">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                        <button type="button" v-else class="btn btn-primary" @click="AddUserFunction">Enrégistrer</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!--  Modal content for the Large example -->
        <div class="modal fade" id="update_user" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Modifier un Utilisateur</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Nom</label>
                                    <input type="text" :class="isEmpty.nom ? 'is-invalid' : ''" v-model="getuser.nom" class="form-control rounded-0">
                                    <div v-if="isEmpty.nom" class="invalid-feedback">
                                        {{ msgInput.nom }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Prénom</label>
                                    <input type="text" :class="isEmpty.prenom ? 'is-invalid' : ''" v-model="getuser.prenom" class="form-control rounded-0">
                                    <div v-if="isEmpty.prenom" class="invalid-feedback">
                                        {{ msgInput.prenom }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Genre</label>
                                    <select :class="isEmpty.genre ? 'is-invalid' : ''" v-model="getuser.genre" class="form-select rounded-0">
                                        <option value="">Selectionnez un genre</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                    <div v-if="isEmpty.genre" class="invalid-feedback">
                                        {{ msgInput.genre }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Role</label>
                                    <select :class="isEmpty.role ? 'is-invalid' : ''" v-model="getuser.role" class="form-select rounded-0">
                                        <option value="">Selectionnez un role</option>
                                        <option value="superadmin">Super Admin</option>
                                        <option value="administrateur">Administrateur</option>
                                        <option value="commerciale">Commerciale</option>
                                    </select>
                                    <div v-if="isEmpty.role" class="invalid-feedback">
                                        {{ msgInput.role }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Téléphone</label>
                                    <input type="number" :class="isEmpty.phone ? 'is-invalid' : ''" v-model="getuser.phone" min="0" class="form-control rounded-0">
                                    <div v-if="isEmpty.phone" class="invalid-feedback">
                                        {{ msgInput.phone }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Adresse email</label>
                                    <input type="email" :class="isEmpty.email ? 'is-invalid' : ''" v-model="getuser.email" class="form-control rounded-0">
                                    <div v-if="isEmpty.email" class="invalid-feedback">
                                        {{ msgInput.email }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Statuts du compte</label>
                                    <select :class="isEmpty.role ? 'is-invalid' : ''" v-model="getuser.status" class="form-select rounded-0">
                                        <option value="">Selectionnez un status</option>
                                        <option value="1">Actif</option>
                                        <option value="0">Inactif</option>
                                    </select>
                                    <div v-if="isEmpty.role" class="invalid-feedback">
                                        {{ msgInput.role }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger me-3" data-bs-dismiss="modal">Fermer</button>
                        <button disabled v-if="isLoader" class="btn btn-primary">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </button>
                        <button type="button" v-else class="btn btn-primary" @click="UpdateUser">Modifier</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

      </div>
  </template>

  <script setup>
    import { onMounted, ref } from 'vue';
    import { DataTable } from 'datatables.net-vue3';
    import DataTableLib from 'datatables.net-bs5'
    import DataTableCore from 'datatables.net'
    import Buttons from 'datatables.net-buttons-bs5'
    import ButtonsHtml5 from 'datatables.net-buttons/js/buttons.html5'
    import print from 'datatables.net-buttons/js/buttons.print'
    import pdfmake from 'pdfmake'
    import pdfFonts from 'pdfmake/build/vfs_fonts'
    import 'datatables.net-responsive-bs5'
    import JSZip from 'jszip';
    window.JSZip = JSZip
    import axiosInstance from '../../plugin';
    import Swal from 'sweetalert2';
    import { isAuthenticated } from '../../router';
    DataTable.use(DataTableLib)
    DataTable.use(DataTableCore)
    DataTable.use(pdfmake)
    DataTable.use(ButtonsHtml5)

    let addmodal;
    let updatemodal;

    const allusers = ref([])
    const dataUser = ref({
        nom:"",
        prenom:"",
        genre:"",
        role:"",
        email:"",
        phone:"",
        password:"",
        password_confirmation:"",
        photo:"",
        bgcolor:"",
        status:1
    })
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const getuser = ref({})
    const isLoaderData = ref(false)
    const currentUser = ref({})

    const CurrentUserFunction = async()=>{
        currentUser.value = await isAuthenticated()
    }

    //table DataTable
    const columns = ref([
        {
            title: 'Nom complet',
            data: null,
            render: (data, type, row) => {
                // Vérifier si l'utilisateur a une image
                let userImage = row.photo
                    ? `<img class="avatar-img rounded-circle" src="${row.photo}" alt="User Image">`
                    : `<div class="avatar-placeholder" style="background-color: ${row.bgcolor}; border-radius:50%; width:40px; height:40px; color:#fff; display:flex; justify-content:center; align-items:center;">
                            ${row.nom.charAt(0).toUpperCase()}${row.prenom.charAt(0).toUpperCase()}
                    </div>`;

                return `
                    <h2 class="table-avatar">
                        <a href="#" class="avatar avatar-md me-2">${userImage}</a>
                        <a href="#">${row.nom} ${row.prenom} <span>${row.email}</span></a>
                    </h2>
                `;
            }
        },
        { title: 'Téléphone', data: 'phone' },        // phone est le champ dans la réponse API
        { title: 'Role', data: 'role' },              // role est le champ dans la réponse API
        {
            title: 'Status',
            data: 'status',
            render: (data, type, row) =>{
                return row.status === 1 ? `<span class="badge bg-success"> Actif </span>` : `<span class="badge bg-danger"> Inactif </span>`
            }
        },
        {
          title: 'Created', data: 'created_at', render: (data, type, row) => {
            // Formater la date
            const date = new Date(row.created_at); // Assure-toi que `created_at` est au format ISO ou timestamp
            return new Intl.DateTimeFormat('fr-FR', {
              year: 'numeric',
              month: 'short',
              day: 'numeric',
              hour: '2-digit',
              minute: '2-digit',
            }).format(date); // Formater la date à la française
          }
        },  // created_at est le champ dans la réponse API
        { title: 'Actions', data: null, render: (data, type, row) => {
            // Personnalise ici l'affichage des actions si nécessaire
            return row.role !== 'superadmin' && currentUser.value.role !== 'superadmin' ? `
                <div class="dropdown dropdown-action">
                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <ul class="p-0">
                            <li>
                                <a class="dropdown-item" onClick="showUser(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>
                            <li>
                                <a class="dropdown-item" onClick="deleteUser(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
                            </li>
                        </ul>
                    </div>
                </div>
            `: currentUser.value.role === 'superadmin'? `
                <div class="dropdown dropdown-action">
                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <ul class="p-0">
                            <li>
                                <a class="dropdown-item" onClick="showUser(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>
                            <li>
                                <a class="dropdown-item" onClick="deleteUser(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
                            </li>
                        </ul>
                    </div>
                </div>
            `:'';
          }
        }
    ])

    const buttonsTable = ref([
        {
            title:'Grille Tarifaire',
            extend:'excelHtml5',
            text:'<i class="fa-solid fa-file-excel"></i> Excel',
            className:'btn btn-success',

        },
        {
            title:'Grille Tarifaire',
            extend:'pdfHtml5',
            text:'<i class="fa-solid fa-file-pdf"></i> PDF',
            className:'btn btn-danger',
            customize: function (doc) {

                // Style global
                doc.defaultStyle = {
                    fontSize: 12,
                    alignment: 'center'
                };

                // Centrer le titre
                doc.styles.title = {
                    alignment: 'center',
                    fontSize: 16,
                    bold: true
                };

                // Style des en-têtes
                doc.styles.tableHeader = {
                    bold: true,
                    fontSize: 13,
                    color: 'white',
                    fillColor: '#7539FF',
                    alignment: 'center'
                };

                // Génération des lignes du tableau
                let data = alltarif.value.map((item) => {
                    return [
                        { text: item.categorie.name, alignment: 'center' },
                        { text: item.interval_puissance, alignment: 'center' },
                        { text: item.type, alignment: 'center' },
                        { text: item.duree, alignment: 'center' },
                        { text: `${item.montant} FCFA`, alignment: 'center' },
                        { text: `${item.user.nom} ${item.user.prenom}`, alignment: 'center' }
                    ];
                });

                // Construction manuelle du tableau
                doc.content[1].table.body = [
                    [
                        { text: 'Catégorie', style: 'tableHeader' },
                        { text: 'Puissance', style: 'tableHeader' },
                        { text: 'Type', style: 'tableHeader' },
                        { text: 'Durée', style: 'tableHeader' },
                        { text: 'Montant', style: 'tableHeader' },
                        { text: 'Créé par', style: 'tableHeader' }
                    ],
                    ...data
                ];

                // Largeur des colonnes : toute la largeur partagée également
                doc.content[1].table.widths = ['*', '*', '*', '*', '*','*']; // ou des valeurs précises ['20%', '20%', '20%', '20%', '20%']

                // Lignes alternées : gris clair et blanc
                let body = doc.content[1].table.body;
                for (let i = 1; i < body.length; i++) {
                    let backgroundColor = (i % 2 === 0) ? '#f2f2f2' : '#ffffff';
                    body[i].forEach(cell => {
                    cell.fillColor = backgroundColor;
                    });
                }

                // Optionnel : réduire les marges globales si besoin
                doc.pageMargins = [20, 40, 20, 40]; // gauche, haut, droite, bas
            }

        },
        {
            title:'Grille Tarifaire',
            extend:'print',
            text:'<i class="fa-solid fa-print"></i> Imprimé',
            className:'btn btn-secondary',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5] // n'exporter que les colonnes Nom et Créer le
            },
        },
        {
            title:'Grille Tarifaire',
            extend:'copy',
            text:'<i class="fa-solid fa-copy"></i> Copié',
            className:'btn btn-light',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5] // n'exporter que les colonnes Nom et Créer le
            },
        },
    ])

    const AllUsersFunction = async ()=>{
        isLoaderData.value = true
        const res = await axiosInstance.get('/alluser',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            isLoaderData.value = false
            allusers.value = res.data.user
        }
    }

    const inputEmty = ()=>{
        if (dataUser.value.nom.trim() === '') {
            isEmpty.value.nom = true
            msgInput.value.nom = 'Ce champs est vide'
        }else{
            isEmpty.value.nom = false
            msgInput.value.nom = ''
        }
        if (dataUser.value.prenom.trim() === '') {
            isEmpty.value.prenom = true
            msgInput.value.prenom = 'Ce champs est vide'
        }else{
            isEmpty.value.prenom = false
            msgInput.value.prenom = ''
        }
        if (dataUser.value.genre.trim() === '') {
            isEmpty.value.genre = true
            msgInput.value.genre = 'Ce champs est vide'
        }else{
            isEmpty.value.genre = false
            msgInput.value.genre = ''
        }
        if (dataUser.value.role.trim() === '') {
            isEmpty.value.role = true
            msgInput.value.role = 'Ce champs est vide'
        }else{
            isEmpty.value.role = false
            msgInput.value.role = ''
        }
        if (dataUser.value.email.trim() === '') {
            isEmpty.value.email = true
            msgInput.value.email = 'Ce champs est vide'
        }else{
            isEmpty.value.email = false
            msgInput.value.email = ''
        }
        if (dataUser.value.phone === '') {
            isEmpty.value.phone = true
            msgInput.value.phone = 'Ce champs est vide'
        }else{
            isEmpty.value.phone = false
            msgInput.value.phone = ''
        }
        if (dataUser.value.password.trim() === '') {
            isEmpty.value.password = true
            msgInput.value.password = 'Ce champs est vide'
        }else{
            isEmpty.value.password = false
            msgInput.value.password = ''
        }
        if (dataUser.value.password_confirmation.trim() === '') {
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

    const AddUserFunction = async ()=>{
        inputEmty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty) {
            try {

                isLoader.value = true
                dataUser.value.bgcolor = color
                const res = await axiosInstance.post('/createuser',dataUser.value,{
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
                    dataUser.value = {
                        nom:"",
                        prenom:"",
                        genre:"",
                        role:"",
                        email:"",
                        phone:"",
                        password:"",
                        password_confirmation:"",
                        photo:"",
                        bgcolor:"",
                        status:1
                    }
                    AllUsersFunction()
                    addmodal.hide()
                }

            } catch (error) {
                if (error.response.status === 422){
                    isLoader.value = false
                    isEmpty.value.password_confirmation = true
                    // msgInput.value.password_confirmation = error.response.data.message
                    msgInput.value.password_confirmation = "Vous n'avez pas entré le même mot de passe"
                }else if (error.response.status === 500) {
                    isLoader.value = false
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        icon:"error",
                        text:"L'adresse email ou le numéro de téléphone existe déjà"
                    })
                }
            }
        }
    }

    const showUser= async (id)=>{
        updatemodal.show()
        const res = await axiosInstance.get('/showuser/'+id,{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
        })
        if (res.status === 200) {
                getuser.value = res.data.user
        }
    }

    const UpdateUser = async ()=>{
        try {

            isLoader.value = true
            const res = await axiosInstance.put('/updateuser/'+getuser.value.id,getuser.value,{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {
                isLoader.value = false
                AllUsersFunction()
                getuser.value = {}
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Modification éffectuer avec succès",
                    showConfirmButton: false,
                    timer: 1500
                })
                updatemodal.hide()
            }

        } catch (error) {
            if (error.response.status === 500) {
                isLoader.value = false
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    icon:"error",
                    text:"L'adresse email ou le numéro de téléphone existe déjà"
                })
            }
        }
    }

    const deleteUser = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé cet utilisateur ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deleteuser/' + id, {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                })
                if (del.status === 200) {
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: "Suppression éffectuer",
                        showConfirmButton: false,
                        timer: 1500
                    })
                    AllUsersFunction()
                }
            }
        })
    }



    onMounted(()=>{
        addmodal = new bootstrap.Modal(document.getElementById('add_user'))
        updatemodal = new bootstrap.Modal(document.getElementById('update_user'))
        window.showUser = showUser
        window.deleteUser = deleteUser
        CurrentUserFunction()
        AllUsersFunction()
    })

    const showModal = ()=>{
        addmodal.show()
    }
  </script>

  <style scoped>

    @import 'datatables.net-bs5';

  </style>
