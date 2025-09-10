<template>

    <!-- Loader circulaire global -->
    <div v-if="isLoaderImport" class="global-loader">
        <div class="spinner-border text-primary" role="status" style="width: 5rem; height: 5rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <div class="text-center mt-3" style="font-size: 19px;">{{ progress }}%</div>
    </div>


    <div class="content container-fluid">
          <!-- Page Header -->
          <div class="page-header">
              <div class="content-page-header">
                  <h5>Grille Tarifaire</h5>
                  <div class="list-btn">
                      <ul class="filter-list">
                          <!--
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
                              <label for="upload" class="btn btn-filters w-auto popup-toggle" data-bs-toggle="tooltip"
                                  data-bs-placement="bottom" title="Filter"><span class="me-2"><i class="fe fe-database"></i></span>Importer un fichier excel <input type="file" @change="handleFileUpload" id="upload" class="upload" accept="xlsx/*" hidden> </label>

                          </li>
                          <li>
                              <button class="btn btn-primary" @click="showModal" ><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Ajouter un tarifs</button>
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

                              <DataTable v-else :data="alltarif" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,dom:'Bfrtip',language:{search:'Recherche :',zeroRecords:'Tarifs non disponible ',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',}, buttons:buttonsTable}">
                                  <thead class="thead-light">
                                      <tr>
                                          <th>Catégorie</th>
                                          <th>Puissance</th>
                                          <th>Type</th>
                                          <th>Montant</th>
                                          <th>Créer le </th>
                                          <th>Créer par </th>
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
              <div class="modal-dialog modal-dialog-scrollable modal-lg">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h4 class="modal-title" id="myLargeModalLabel">Ajouter un tarifs</h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Catégorie</label>
                                    <select ref="selectElement" :class="isEmpty.categorie_id ? '' : ''" v-model="data.categorie_id">
                                        <option value="">Selectionnez une catégorie</option>
                                        <option v-for="(cat,index) in allcategorie" :key="index" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                    <div v-if="isEmpty.categorie_id" class="text-danger">
                                        {{ msgInput.categorie_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Interval de puissance du moteur</label>
                                    <input type="text" :class="isEmpty.interval_puissance ? 'is-invalid' : ''" v-model="data.interval_puissance" class="form-control rounded-0" placeholder="ex:3CV-6CV">
                                    <div v-if="isEmpty.interval_puissance" class="invalid-feedback">
                                        {{ msgInput.interval_puissance }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Durée</label>
                                    <select :class="isEmpty.duree ? 'is-invalid' : ''" v-model="data.duree" class="form-select rounded-0">
                                        <option value="">Selectionnez une durée</option>
                                        <option value="5JOURS">5JOURS</option>
                                        <option value="10JOURS">10JOURS</option>
                                        <option value="20JOURS">20JOURS</option>
                                        <option value="1MOIS">1MOIS</option>
                                        <option value="3MOIS">3MOIS</option>
                                        <option value="6MOIS">6MOIS</option>
                                        <option value="1ANS">1ANS</option>
                                    </select>
                                    <div v-if="isEmpty.duree" class="invalid-feedback">
                                        {{ msgInput.duree }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Carburant</label>
                                    <select :class="isEmpty.caburant ? 'is-invalid' : ''" v-model="data.caburant" class="form-select rounded-0">
                                        <option value="">Selectionnez un carburant</option>
                                        <option value="essence">essence</option>
                                        <option value="diesel">diesel</option>
                                    </select>
                                    <div v-if="isEmpty.caburant" class="invalid-feedback">
                                        {{ msgInput.caburant }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Type</label>
                                    <select :class="isEmpty.type ? 'is-invalid' : ''" v-model="data.type" class="form-select rounded-0">
                                        <option value="">Selectionnez un Type</option>
                                        <option value="ADMINISTRATIF">ADMINISTRATIF</option>
                                        <option value="COMMERCIAL">COMMERCIAL</option>
                                        
                                        
                                    </select>
                                    <div v-if="isEmpty.type" class="invalid-feedback">
                                        {{ msgInput.type }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Nombre de place (Si nécéssaire)</label>
                                    <div class="input-group">
                                        <input type="number"  v-model="data.place" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">Place</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Poids Lourd(Si nécéssaire)</label>
                                    <div class="input-group">
                                        <input type="number"  v-model="data.poids" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">T</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Montant</label>
                                    <div class="input-group">
                                        <input type="number" :class="isEmpty.montant ? 'is-invalid' : ''" v-model="data.montant" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">FCFA</span>
                                    </div>
                                    <div v-if="isEmpty.montant" class="invalid-feedback">
                                        {{ msgInput.montant }}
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
                          <button v-else type="button" class="btn btn-primary" @click="AddTaris">Enrégistrer</button>
                      </div>
                  </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
          </div><!-- /.modal -->

          <!--  Modal content for the Large example -->
          <div class="modal fade" id="update_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-scrollable modal-lg">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h4 class="modal-title" id="myLargeModalLabel">Modifier un tarifs</h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Catégorie</label>
                                    <select ref="selectElementupdate" :class="isEmpty.categorie_id ? '' : ''" v-model="gettarif.categorie_id">
                                        <option value="">Selectionnez une catégorie</option>
                                        <option v-for="(cat,index) in allcategorie" :key="index" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                    <div v-if="isEmpty.categorie_id" class="text-danger">
                                        {{ msgInput.categorie_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Interval de puissance du moteur</label>
                                    <input type="text" :class="isEmpty.interval_puissance ? 'is-invalid' : ''" v-model="gettarif.interval_puissance" class="form-control rounded-0" placeholder="ex:3CV-6CV">
                                    <div v-if="isEmpty.interval_puissance" class="invalid-feedback">
                                        {{ msgInput.interval_puissance }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Durée</label>
                                    <select :class="isEmpty.duree ? 'is-invalid' : ''" v-model="gettarif.duree" class="form-select rounded-0">
                                        <option value="">Selectionnez une durée</option>
                                        <option value="5JOURS">5JOURS</option>
                                        <option value="10JOURS">10JOURS</option>
                                        <option value="20JOURS">20JOURS</option>
                                        <option value="1MOIS">1MOIS</option>
                                        <option value="3MOIS">3MOIS</option>
                                        <option value="6MOIS">6MOIS</option>
                                        <option value="1ANS">1ANS</option>
                                    </select>
                                    <div v-if="isEmpty.duree" class="invalid-feedback">
                                        {{ msgInput.duree }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Carburant</label>
                                    <select :class="isEmpty.caburant ? 'is-invalid' : ''" v-model="gettarif.caburant" class="form-select rounded-0">
                                        <option value="">Selectionnez un carburant</option>
                                        <option value="essence">essence</option>
                                        <option value="diesel">diesel</option>
                                    </select>
                                    <div v-if="isEmpty.caburant" class="invalid-feedback">
                                        {{ msgInput.caburant }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Type</label>
                                    <select :class="isEmpty.type ? 'is-invalid' : ''" v-model="gettarif.type" class="form-select rounded-0">
                                        <option value="">Selectionnez un Type</option>
                                        <option value="ADMINISTRATIF">ADMINISTRATIF</option>
                                        <option value="COMMERCIAL">COMMERCIAL</option>
                                        
                                        
                                    </select>
                                    <div v-if="isEmpty.type" class="invalid-feedback">
                                        {{ msgInput.type }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Nombre de place</label>
                                    <div class="input-group">
                                        <input type="number"  v-model="gettarif.place" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">Place</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Poids Lourd(Si nécéssaire)</label>
                                    <div class="input-group">
                                        <input type="number"  v-model="gettarif.poids" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">T</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Montant</label>
                                    <div class="input-group">
                                        <input type="number" :class="isEmpty.montant ? 'is-invalid' : ''" v-model="gettarif.montant" min="0" class="form-control rounded-0" >
                                        <span class=" input-group-text">FCFA</span>
                                    </div>
                                    <div v-if="isEmpty.montant" class="invalid-feedback">
                                        {{ msgInput.montant }}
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
                          <button v-else type="button" class="btn btn-primary" @click="updateTarif">Modifier</button>
                      </div>
                  </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
          </div><!-- /.modal -->

          <!--  Modal content for the Large example -->
          <div class="modal fade" id="import_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-scrollable modal-lg">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h4 class="modal-title" id="myLargeModalLabel">Importer un fichier Excel</h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">

                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-center table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Catégorie</th>
                                            <th>Puissance</th>
                                            <th>Durée</th>
                                            <th>Caburant</th>
                                            <th>Type</th>
                                            <th>Nombre de place</th>
                                            <th>Poids</th>
                                            <th>Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(excel,index) in excelData" :key="index">
                                            <td>{{ excel.categorie }}</td>
                                            <td>{{ excel.puissance }}</td>
                                            <td>{{ excel.duree }}</td>
                                            <td>{{ excel.carburant }}</td>
                                            <td>{{ excel.type }}</td>
                                            <td>{{ excel.place }}</td>
                                            <td>{{ excel.poids }}</td>
                                            <td>{{ excel.montant }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-outline-danger me-3" data-bs-dismiss="modal" @click="closeModalImport">Fermer</button>
                          <button disabled v-if="isLoader" class="btn btn-primary">
                            <div class="spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                          </button>
                          <button v-else type="button" class="btn btn-primary" @click="prepareDataToSend">Importer</button>
                      </div>
                  </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
          </div><!-- /.modal -->

      </div>
  </template>

  <script setup>
    import { onMounted, ref, nextTick } from 'vue';
    import TomSelect from 'tom-select'
    import 'tom-select/dist/css/tom-select.css'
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
    import * as XLSX from "xlsx"
    DataTable.use(DataTableLib)
    DataTable.use(DataTableCore)
    DataTable.use(pdfmake)
    DataTable.use(ButtonsHtml5)

    let addmodal;
    let updatemodal;
    let importmodal;

    const selectElement = ref(null)
    let tomSelectInstance = null

    const selectElementupdate = ref(null)
    let tomSelectInstanceupdate = null

    const data = ref({
        categorie_id:"",
        user_id:"",
        interval_puissance:"",
        duree:"",
        caburant:"",
        type:"",
        place:"",
        poids:"",
        montant:"",
    })

    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const isLoaderImport = ref(false)
    const gettarif = ref({})
    const alltarif = ref([])
    const allcategorie = ref([])
    const currentUser = ref([])
    const isLoaderData = ref(false)
    const  excelData = ref([])
    const progress = ref(0)
    const totalItems = ref(0)

    //table DataTable
    const columns = ref([
        {
            title: 'Categorie',
            data: null,
            render: (data, type, row) => {
                return `${row.categorie.name}`;
            }
        },
        { title: 'Puissance', data: 'interval_puissance' },
        { title: 'Type', data: 'type' },
        {
            title: 'Montant',
            data: 'montant',
            render: (data, type, row) => {
                return `${row.montant} FCFA`;
            }
        },
        {
          title: 'Créer le', data: 'created_at', render: (data, type, row) => {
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
        {
            title: 'Créer par',
            data: null,
            render: (data, type, row) => {
                return `${row.user.nom} ${row.user.prenom}`;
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
                                <a class="dropdown-item" onClick="showTarif(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>
                            <li>
                                <a class="dropdown-item" onClick="deleteTarif(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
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
                title: 'Grille Tarifaire',
                extend: 'excelHtml5',
                text: '<i class="fa-solid fa-file-excel"></i> Exporter en excel',
                className: 'btn btn-success',
                customize: function (xlsx) {
                    const sheet = xlsx.xl.worksheets['sheet1.xml'];
                    const sheetData = sheet.getElementsByTagName('sheetData')[0];


                    const styles = xlsx.xl['styles.xml'];
                    const cellXfs = styles.getElementsByTagName('cellXfs')[0];
                    const styleIndex = cellXfs.childNodes.length;

                    const parser = new DOMParser();
                    const newStyle = parser.parseFromString(
                        `<xf xfId="0" applyAlignment="1" applyFont="1">
                            <alignment horizontal="center" vertical="center"/>
                            <font>
                                <b/>
                            </font>
                        </xf>`, 'application/xml'
                    ).documentElement;

                    cellXfs.appendChild(newStyle);




                    // 1. Supprimer toutes les lignes existantes
                    while (sheetData.firstChild) {
                        sheetData.removeChild(sheetData.firstChild);
                    }

                    //Titre du tableau
                    const navRow = `
                        <row r="1">
                            <c t="inlineStr" r="A1" s="${styleIndex}" ><is><t>Grille Tarifaire</t></is></c>
                        </row>
                    `
                    sheetData.innerHTML += navRow;

                    // 2. Ligne d'en-tête
                    const headerRow = `
                        <row r="2">
                            <c t="inlineStr" r="A2"><is><t>Catégorie</t></is></c>
                            <c t="inlineStr" r="B2"><is><t>Puissance</t></is></c>
                            <c t="inlineStr" r="C2"><is><t>Durée</t></is></c>
                            <c t="inlineStr" r="D2"><is><t>Carburant</t></is></c>
                            <c t="inlineStr" r="E2"><is><t>Type</t></is></c>
                            <c t="inlineStr" r="F2"><is><t>Nombre de place</t></is></c>
                            <c t="inlineStr" r="G2"><is><t>Montant</t></is></c>
                        </row>
                    `;
                    sheetData.innerHTML += headerRow;


                    // 3. Ajouter les données de alltarif
                    alltarif.value.forEach((item, index) => {
                        const rowIndex = index + 3;
                        const rowXml = `
                            <row r="${rowIndex}">
                                <c t="inlineStr" r="A${rowIndex}"><is><t>${item.categorie?.name || ''}</t></is></c>
                                <c t="inlineStr" r="B${rowIndex}"><is><t>${item.interval_puissance || ''}</t></is></c>
                                <c t="inlineStr" r="C${rowIndex}"><is><t>${item.duree || ''}</t></is></c>
                                <c t="inlineStr" r="D${rowIndex}"><is><t>${item.caburant || ''}</t></is></c>
                                <c t="inlineStr" r="E${rowIndex}"><is><t>${item.type || ''}</t></is></c>
                                <c t="inlineStr" r="F${rowIndex}"><is><t>${item.place || ''}</t></is></c>
                                <c t="inlineStr" r="G${rowIndex}"><is><t>${item.montant +' FCFA' || ''}</t></is></c>
                            </row>
                        `;
                        sheetData.innerHTML += rowXml;
                    });
                }
            }


        // {
        //     title:'Grille Tarifaire',
        //     extend:'pdfHtml5',
        //     text:'<i class="fa-solid fa-file-pdf"></i> PDF',
        //     className:'btn btn-danger',
        //     customize: function (doc) {

        //         // Style global
        //         doc.defaultStyle = {
        //             fontSize: 12,
        //             alignment: 'center'
        //         };

        //         // Centrer le titre
        //         doc.styles.title = {
        //             alignment: 'center',
        //             fontSize: 16,
        //             bold: true
        //         };

        //         // Style des en-têtes
        //         doc.styles.tableHeader = {
        //             bold: true,
        //             fontSize: 13,
        //             color: 'white',
        //             fillColor: '#7539FF',
        //             alignment: 'center'
        //         };

        //         // Génération des lignes du tableau
        //         let data = alltarif.value.map((item) => {
        //             return [
        //                 { text: item.categorie.name, alignment: 'center' },
        //                 { text: item.interval_puissance, alignment: 'center' },
        //                 { text: item.type, alignment: 'center' },
        //                 { text: item.duree, alignment: 'center' },
        //                 { text: `${item.montant} FCFA`, alignment: 'center' },
        //                 { text: `${item.user.nom} ${item.user.prenom}`, alignment: 'center' }
        //             ];
        //         });

        //         // Construction manuelle du tableau
        //         doc.content[1].table.body = [
        //             [
        //                 { text: 'Catégorie', style: 'tableHeader' },
        //                 { text: 'Puissance', style: 'tableHeader' },
        //                 { text: 'Type', style: 'tableHeader' },
        //                 { text: 'Durée', style: 'tableHeader' },
        //                 { text: 'Montant', style: 'tableHeader' },
        //                 { text: 'Créé par', style: 'tableHeader' }
        //             ],
        //             ...data
        //         ];

        //         // Largeur des colonnes : toute la largeur partagée également
        //         doc.content[1].table.widths = ['*', '*', '*', '*', '*','*']; // ou des valeurs précises ['20%', '20%', '20%', '20%', '20%']

        //         // Lignes alternées : gris clair et blanc
        //         let body = doc.content[1].table.body;
        //         for (let i = 1; i < body.length; i++) {
        //             let backgroundColor = (i % 2 === 0) ? '#f2f2f2' : '#ffffff';
        //             body[i].forEach(cell => {
        //             cell.fillColor = backgroundColor;
        //             });
        //         }

        //         // Optionnel : réduire les marges globales si besoin
        //         doc.pageMargins = [20, 40, 20, 40]; // gauche, haut, droite, bas
        //     }

        // },
        // {
        //     title:'Grille Tarifaire',
        //     extend:'print',
        //     text:'<i class="fa-solid fa-print"></i> Imprimé',
        //     className:'btn btn-secondary',
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5] // n'exporter que les colonnes Nom et Créer le
        //     },
        // },
        // {
        //     title:'Grille Tarifaire',
        //     extend:'copy',
        //     text:'<i class="fa-solid fa-copy"></i> Copié',
        //     className:'btn btn-light',
        //     exportOptions: {
        //         columns: [0, 1, 2, 3, 4, 5] // n'exporter que les colonnes Nom et Créer le
        //     },
        // },
    ])

    const AllCategorie = async ()=>{
        const res = await axiosInstance.get('/allcategorie',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            allcategorie.value = res.data.Categorie
        }
    }

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    const AllTarifs = async ()=>{
        isLoaderData.value = true
        const res = await axiosInstance.get('/alltarif',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            isLoaderData.value = false
            alltarif.value = res.data.Tarif
        }
    }

    const inputEmty = ()=>{
        if (data.value.categorie_id === '') {
            isEmpty.value.categorie_id = true
            msgInput.value.categorie_id = 'Ce champs est vide'
        }else{
            isEmpty.value.categorie_id = false
            msgInput.value.categorie_id = ''
        }

        if (data.value.interval_puissance.trim() === '') {
            isEmpty.value.interval_puissance = true
            msgInput.value.interval_puissance = 'Ce champs est vide'
        }else{
            isEmpty.value.interval_puissance = false
            msgInput.value.interval_puissance = ''
        }

        if (data.value.duree.trim() === '') {
            isEmpty.value.duree = true
            msgInput.value.duree = 'Ce champs est vide'
        }else{
            isEmpty.value.duree = false
            msgInput.value.duree = ''
        }

        if (data.value.caburant.trim() === '') {
            isEmpty.value.caburant = true
            msgInput.value.caburant = 'Ce champs est vide'
        }else{
            isEmpty.value.caburant = false
            msgInput.value.caburant = ''
        }

        if (data.value.type.trim() === '') {
            isEmpty.value.type = true
            msgInput.value.type = 'Ce champs est vide'
        }else{
            isEmpty.value.type = false
            msgInput.value.type = ''
        }


        if (data.value.montant === '') {
            isEmpty.value.montant = true
            msgInput.value.montant = 'Ce champs est vide'
        }else{
            isEmpty.value.montant = false
            msgInput.value.montant = ''
        }
    }

    const AddTaris = async ()=>{
        try {

            inputEmty()
            const allEmpty = Object.values(isEmpty.value).every(value => value === false)

            if (allEmpty) {
                isLoader.value = true
                data.value.user_id = currentUser.value.id
                const res = await axiosInstance.post('/createtarif',data.value,{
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
                        categorie_id:"",
                        user_id:"",
                        interval_puissance:"",
                        duree:"",
                        caburant:"",
                        type:"",
                        montant:"",
                    }
                    AllTarifs()
                    addmodal.hide()
                }
            }

        } catch (error) {
            console.log(error)
        }
    }

    const showTarif = async(id)=>{
        updatemodal.show()
        const res = await axiosInstance.get('/showtarif/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            gettarif.value = res.data.Tarif
        }
    }

    const updateTarif = async (id)=>{
        try {

            isLoader.value = true
            const res = await axiosInstance.put('/updatetarif/'+gettarif.value.id,gettarif.value,{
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
                AllTarifs()
                gettarif.value = {}
                updatemodal.hide()
            }

        } catch (error) {
            console.log(error)
        }
    }

    const deleteTarif = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé ce Tarif ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deletetarif/' + id, {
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
                    AllTarifs()
                }
            }
        })
    }

    const handleFileUpload = (event)=>{
        const file = event.target.files[0]

        if (!file) {
            console.error("Aucun fichier sélectionné !");
            return;
        }else{
            console.log("fichier sélectionné !");
            importmodal.show()
        }

        const reader = new FileReader()

        reader.onload = (e)=>{
            const data = new Uint8Array(e.target.result);

            const workbook = XLSX.read(data, { type: "array" });

            const sheetName = workbook.SheetNames[0];
            const worksheet = workbook.Sheets[sheetName];

            const jsonData = XLSX.utils.sheet_to_json(worksheet);

            excelData.value = jsonData;
            console.log(excelData.value)
        }

        reader.readAsArrayBuffer(file);
    }

    const closeModalImport = ()=>{
        importmodal.hide()
        excelData.value = []
    }

    const prepareDataToSend = async () => {
        Swal.fire({
            toast: true,
            position: "top-end",
            text: "Traitement en cours. Veuillez patienter...",
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        isLoaderImport.value = true;
        progress.value = 0;
        totalItems.value = excelData.value.length;

        let successCount = 0;

        for (let i = 0; i < excelData.value.length; i++) {
            const item = excelData.value[i];
            const category = allcategorie.value.find(c => c.name === item.categorie);

            if (!category) {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: `Catégorie "${item.categorie}" introuvable !`,
                    showConfirmButton: false,
                    timer: 1500
                });
                continue;
            }

            const data = {
                categorie_id: category.id,
                user_id: currentUser.value.id,
                interval_puissance: item.puissance,
                duree: item.duree,
                caburant: item.carburant,
                type: item.type,
                place: item.place,
                poids: item.poids,
                montant: item.montant,
            };

            try {
                const res = await axiosInstance.post('/createtarif', data, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });

                if (res.status === 200) successCount++;

            } catch (error) {
                console.log(error);
            }

            // Mettre à jour la barre de progression
            progress.value = Math.round(((i + 1) / totalItems.value) * 100);
        }

        isLoaderImport.value = false;

        if (successCount === totalItems.value) {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                text: "Données importées avec succès",
                showConfirmButton: false,
                timer: 1500
            });
            importmodal.hide();
            excelData.value = [];
            AllTarifs();
        } else {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "error",
                text: "Certaines données n'ont pas été enregistrées",
                showConfirmButton: false,
                timer: 1500
            });
        }
    };


    onMounted(()=>{
        const modalElement = document.getElementById('add_customer')
        addmodal = new bootstrap.Modal(modalElement)

        const modalElementUpdate = document.getElementById('update_customer')
        updatemodal = new bootstrap.Modal(modalElementUpdate)

        const modalElementImport = document.getElementById('import_customer')
        importmodal = new bootstrap.Modal(modalElementImport)

        modalElement.addEventListener("shown.bs.modal", async ()=>{
            await nextTick()
            if (!tomSelectInstance) {
                tomSelectInstance = new TomSelect(selectElement.value,{
                    create:false,
                    sortField:{
                        field:"text",
                        direction:"asc"
                    },
                    maxItems:1
                })
            }
        })
        modalElement.addEventListener('hidden.bs.modal',()=>{
            if (tomSelectInstance) {
                tomSelectInstance.destroy()
                tomSelectInstance = null
            }
        })

        modalElementUpdate.addEventListener("shown.bs.modal", async ()=>{
            await nextTick()
            if (!tomSelectInstanceupdate) {
                tomSelectInstanceupdate = new TomSelect(selectElementupdate.value,{
                    create:false,
                    sortField:{
                        field:"text",
                        direction:"asc"
                    },
                    maxItems:1
                })
            }
        })
        modalElementUpdate.addEventListener('hidden.bs.modal',()=>{
            if (tomSelectInstanceupdate) {
                tomSelectInstanceupdate.destroy()
                tomSelectInstanceupdate = null
            }
        })

        window.showTarif=showTarif
        window.deleteTarif = deleteTarif

        AllCategorie()
        CurrentUserFunction()
        AllTarifs()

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

    .global-loader {
        position: fixed;
        top: 0px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2055; /* au-dessus du modal */
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
    }
  </style>
