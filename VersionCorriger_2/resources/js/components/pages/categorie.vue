<template>
    <div class="content container-fluid">
          <!-- Page Header -->
          <div class="page-header">
              <div class="content-page-header">
                  <h5>Liste des catégories</h5>
                  <div class="list-btn">
                      <ul class="filter-list">
                          <!-- <li>
                              <a class="btn btn-filters w-auto popup-toggle" data-bs-toggle="tooltip"
                                  data-bs-placement="bottom" title="Filter"><span class="me-2"><img src="../../../../public//assets/img/icons/filter-icon.svg" alt="filter"></span>Filter </a>
                          </li> -->
                          <!-- <li>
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
                              <button class="btn btn-primary" @click="showModal" ><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Ajouter une catégorie</button>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- /Page Header -->


          <div class="row">
              <div class="col-sm-12">
                  <div class="card-table">
                      <div class="card-body">
                        <div class="card-table p-2 bg-white" style="border-radius: 10px; overflow-y: scroll;">

                            <div class="loader" v-if="isLoaderData" style="width: 100%;height: 400px; display: flex; align-items: center; justify-content: center;">
                                <div class="spinner-border text-primary" style="width: 100px; height: 100px;" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>

                              <DataTable v-else :data="allcategorie" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,dom:'Bfrtip',language:{search:'Recherche :',zeroRecords:'Aucune catégorie disponible',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',}, buttons:buttonsTable}">
                                  <thead class="thead-light">
                                      <tr>
                                          <th>Nom</th>
                                          <th>Créer le </th>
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
          <div class="modal fade" id="add_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-scrollable ">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h4 class="modal-title" id="myLargeModalLabel">Ajouter une catégorie</h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <div class="row">

                            <div class="col-lg-12 mb-3">
                                <div class="form-group">
                                    <label for="">Nom de la catégorie</label>
                                    <input type="text" :class="isEmpty.name ? 'is-invalid' : ''" v-model="data.name" class="form-control rounded-0" >
                                    <div v-if="isEmpty.name" class="invalid-feedback">
                                        {{ msgInput.name }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 mb-3">
                                <div class="form-group">
                                    <label for="">Montant de base (optionnel)</label>
                                    <div class="input-group">
                                        <input type="number" v-model="data.montant" min="0" class="form-control rounded-0" placeholder="0">
                                        <span class="input-group-text">FCFA</span>
                                    </div>
                                    <small class="text-muted">Montant de base pour cette catégorie (peut être utilisé pour les calculs)</small>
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
                          <button v-else type="button" class="btn btn-primary" @click="AddCategorie">Enrégistrer</button>
                      </div>
                  </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
          </div><!-- /.modal -->

          <!--  Modal content for the Large example -->
          <div class="modal fade" id="update_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-scrollable ">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h4 class="modal-title" id="myLargeModalLabel">Modifier une catégorie</h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <div class="row">

                            <div class="col-lg-12 mb-3">
                                <div class="form-group">
                                    <label for="">Nom de la catégorie</label>
                                    <input type="text" :class="isEmpty.name ? 'is-invalid' : ''" v-model="getcategorie.name" class="form-control rounded-0" >
                                    <div v-if="isEmpty.name" class="invalid-feedback">
                                        {{ msgInput.name }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 mb-3">
                                <div class="form-group">
                                    <label for="">Montant de base (optionnel)</label>
                                    <div class="input-group">
                                        <input type="number" v-model="getcategorie.montant" min="0" class="form-control rounded-0" placeholder="0">
                                        <span class="input-group-text">FCFA</span>
                                    </div>
                                    <small class="text-muted">Montant de base pour cette catégorie (peut être utilisé pour les calculs)</small>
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
                          <button v-else type="button" class="btn btn-primary" @click="updateCategorie">Modifier</button>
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
    DataTable.use(DataTableLib)
    DataTable.use(DataTableCore)
    DataTable.use(pdfmake)
    DataTable.use(ButtonsHtml5)

    let addmodal;
    let updatemodal;

    const data = ref({
        name:"",
        montant: 0
    })

    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const getcategorie = ref({})
    const allcategorie = ref([])
    const isLoaderData = ref(false)

    //table DataTable
    const columns = ref([
        { title: 'Nom', data: 'name' },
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
        },
        { title: 'Actions', data: null, render: (data, type, row) => {
            // Personnalise ici l'affichage des actions si nécessaire
            return `
                <div class="dropdown dropdown-action">
                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <ul class="p-0">
                            <li>
                                <a class="dropdown-item" onClick="showCategorie(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>
                            <li>
                                <a class="dropdown-item" onClick="deleteCategorie(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
                            </li>
                        </ul>
                    </div>
                </div>
            `;
          }
        }
    ])

    const buttonsTable = ref([
        {
            title:'Liste des Catégorie',
            extend:'excelHtml5',
            text:'<i class="fa-solid fa-file-excel"></i> Exporter en excel',
            className:'btn btn-success',
            exportOptions: {
                columns: [0, 1] // n'exporter que les colonnes Nom et Créer le
            },
        },
        // {
        //     title:'Liste des Catégorie',
        //     extend:'pdfHtml5',
        //     text:'<i class="fa-solid fa-file-pdf"></i> PDF',
        //     className:'btn btn-danger',
        //     exportOptions: {
        //         columns: [0, 1] // n'exporter que les colonnes Nom et Créer le
        //     },
        //     customize: function (doc) {
        //         // Style global
        //         doc.defaultStyle = {
        //             fontSize: 12,
        //             alignment: 'center'
        //         };

        //         // Style du titre
        //         doc.styles.title = {
        //             alignment: 'center',
        //             fontSize: 16,
        //             bold: true
        //         };

        //         // Style des entêtes de colonnes
        //         doc.styles.tableHeader = {
        //             bold: true,
        //             fontSize: 13,
        //             color: 'white',
        //             fillColor: '#7539FF',
        //             alignment: 'center'
        //         };

        //         // Largeurs des colonnes
        //         doc.content[1].table.widths = ['*', '*'];

        //         // Lignes alternées : gris clair et blanc
        //         let body = doc.content[1].table.body;
        //         for (let i = 1; i < body.length; i++) {
        //             let backgroundColor = (i % 2 === 0) ? '#f2f2f2' : '#ffffff';
        //             body[i].forEach(cell => {
        //             cell.fillColor = backgroundColor;
        //             });
        //         }
        //     }

        // },
        // {
        //     title:'Liste des Catégorie',
        //     extend:'print',
        //     text:'<i class="fa-solid fa-print"></i> Imprimé',
        //     className:'btn btn-secondary',
        //     exportOptions: {
        //         columns: [0, 1] // n'exporter que les colonnes Nom et Créer le
        //     },
        // },
        // {
        //     title:'Liste des Catégorie',
        //     extend:'copy',
        //     text:'<i class="fa-solid fa-copy"></i> Copié',
        //     className:'btn btn-light',
        //     exportOptions: {
        //         columns: [0, 1] // n'exporter que les colonnes Nom et Créer le
        //     },
        // },
    ])

    const inputEmty = ()=>{
        if (data.value.name.trim() === '') {
            isEmpty.value.name = true
            msgInput.value.name = 'Ce champs est vide'
        }else{
            isEmpty.value.name = false
            msgInput.value.name = ''
        }
    }

    const AllCategorie = async ()=>{
        isLoaderData.value = true
        const res = await axiosInstance.get('/allcategorie',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            isLoaderData.value = false
            allcategorie.value = res.data.Categorie
        }
    }

    const AddCategorie = async ()=>{
        inputEmty()
        const allEmpty = Object.values(isEmpty.value).every(value => value === false)
        if (allEmpty){
            try {
                isLoader.value = true
                const res = await axiosInstance.post('/createcategori',data.value,{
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
                        name:"",
                        montant: 0
                    }
                    AllCategorie()
                    addmodal.hide()
                }
            } catch (error) {
                console.log(error)
            }
        }
    }

    const showCategorie = async (id)=>{
        updatemodal.show()
        const res = await axiosInstance.get('/showcategorie/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            getcategorie.value = res.data.Categorie
        }
    }

    const updateCategorie = async ()=>{
        try {
            isLoader.value = true
            const res = await axiosInstance.put('/updatecategorie/'+getcategorie.value.id,getcategorie.value,{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {
                isLoader.value = false
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Modification éffectuer avec succès",
                    showConfirmButton: false,
                    timer: 1500
                })
                getcategorie.value = {}
                updatemodal.hide()
                AllCategorie()
            }
        } catch (error) {
            console.log(error)
        }
    }

    const deleteCategorie = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé cette catégorie ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deletecategorie/' + id, {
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
                    AllCategorie()
                }
            }
        })
    }

    onMounted(()=>{
        addmodal = new bootstrap.Modal(document.getElementById('add_customer'))
        updatemodal = new bootstrap.Modal(document.getElementById('update_customer'))
        window.showCategorie = showCategorie
        window.deleteCategorie = deleteCategorie
        AllCategorie()
    })

    const showModal = ()=>{
        addmodal.show()
    }

  </script>

  <style >
    @import 'datatables.net-bs5';
    .dt-buttons{
        margin-bottom: 10px !important;
    }
    ul.pagination{
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }
  </style>
