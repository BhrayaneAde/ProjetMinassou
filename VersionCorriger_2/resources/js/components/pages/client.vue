<template>
  <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="content-page-header">
                <h5>Liste des clients</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <!-- <li>
                            <a class="btn btn-filters w-auto popup-toggle" data-bs-toggle="tooltip"
                                data-bs-placement="bottom" title="Filter"><span class="me-2"><img src="../../../../public//assets/img/icons/filter-icon.svg" alt="filter"></span>Filter </a>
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
                            <button class="btn btn-primary" @click="showModal" ><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Ajouter un client</button>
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

                            <DataTable v-else :data="allclient" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,dom:'Bfrtip',language:{search:'Recherche :',zeroRecords:'Aucun client enrégisté',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',}, buttons:buttonsTable}">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nom Complet</th>
                                        <th>Téléphone</th>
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
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Ajouter un client</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-12">
                                <div class="form-group-item">

                                    <h5 class="form-title">Information sur le clients</h5>
                                    <div class="row">

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Nom</label>
                                                <input type="text" :class="isEmpty.nom ? 'is-invalid' : ''" v-model="data.nom" class="form-control rounded-0">
                                                <div v-if="isEmpty.nom" class="invalid-feedback">
                                                    {{ msgInput.nom }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Prénom</label>
                                                <input type="text" :class="isEmpty.prenom ? 'is-invalid' : ''" v-model="data.prenom" class="form-control rounded-0">
                                                <div v-if="isEmpty.prenom" class="invalid-feedback">
                                                    {{ msgInput.prenom }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Email</label>
                                                <input type="email" :class="isEmpty.email ? 'is-invalid' : ''" v-model="data.email" class="form-control rounded-0">
                                                <div v-if="isEmpty.email" class="invalid-feedback">
                                                    {{ msgInput.email }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Téléphone</label>
                                                <input type="tel" :class="isEmpty.phone ? 'is-invalid' : ''" v-model="data.phone" min="0" class="form-control rounded-0" @input="filterDigits">
                                                <div v-if="isEmpty.phone" class="invalid-feedback">
                                                    {{ msgInput.phone }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Genre</label>
                                                <select :class="isEmpty.genre ? 'is-invalid' : ''" v-model="data.genre" class="form-select rounded-0">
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
                                                <label for="">Date naissance</label>
                                                <input type="date" :class="isEmpty.naissance ? 'is-invalid' : ''" v-model="data.naissance" class="form-control rounded-0">
                                                <div v-if="isEmpty.naissance" class="invalid-feedback">
                                                    {{ msgInput.naissance }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Lieux de naissance</label>
                                                <input type="text" :class="isEmpty.lieu ? 'is-invalid' : ''" v-model="data.lieu" class="form-control rounded-0">
                                                <div v-if="isEmpty.lieu" class="invalid-feedback">
                                                    {{ msgInput.lieu }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Ville</label>
                                                <input type="text" :class="isEmpty.ville ? 'is-invalid' : ''" v-model="data.ville" class="form-control rounded-0">
                                                <div v-if="isEmpty.ville" class="invalid-feedback">
                                                    {{ msgInput.ville }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Quartier</label>
                                                <input type="text" :class="isEmpty.quartier ? 'is-invalid' : ''" v-model="data.quartier" class="form-control rounded-0">
                                                <div v-if="isEmpty.quartier" class="invalid-feedback">
                                                    {{ msgInput.quartier }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Numéro pièce d'identité</label>
                                                <input type="number" :class="isEmpty.npi ? 'is-invalid' : ''" v-model="data.npi" min="0" class="form-control rounded-0">
                                                <div v-if="isEmpty.npi" class="invalid-feedback">
                                                    {{ msgInput.npi }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Mot de passe</label>
                                                <input type="password" :class="isEmpty.password ? 'is-invalid' : ''" v-model="data.password" class="form-control rounded-0">
                                                <div v-if="isEmpty.password" class="invalid-feedback">
                                                    {{ msgInput.password }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Comfirmez mot de passe</label>
                                                <input type="password" :class="isEmpty.password_confirmation ? 'is-invalid' : ''" v-model="data.password_confirmation" class="form-control rounded-0">
                                                <div v-if="isEmpty.password_confirmation" class="invalid-feedback">
                                                    {{ msgInput.password_confirmation }}
                                                </div>
                                            </div>
                                        </div>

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
                        <button v-else type="button" class="btn btn-primary" @click="AddClient">Enrégistrer</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!--  Modal content for the Large example -->
        <div class="modal fade" id="update_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Modifier un client</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-12">
                                <div class="form-group-item">

                                    <h5 class="form-title">Information sur le clients</h5>
                                    <div class="row">

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Nom</label>
                                                <input type="text" :class="isEmpty.nom ? 'is-invalid' : ''" v-model="getclient.nom" class="form-control rounded-0">
                                                <div v-if="isEmpty.nom" class="invalid-feedback">
                                                    {{ msgInput.nom }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Prénom</label>
                                                <input type="text" :class="isEmpty.prenom ? 'is-invalid' : ''" v-model="getclient.prenom" class="form-control rounded-0">
                                                <div v-if="isEmpty.prenom" class="invalid-feedback">
                                                    {{ msgInput.prenom }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Email</label>
                                                <input type="email" :class="isEmpty.email ? 'is-invalid' : ''" v-model="getclient.email" class="form-control rounded-0">
                                                <div v-if="isEmpty.email" class="invalid-feedback">
                                                    {{ msgInput.email }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Téléphone</label>
                                                <input type="tel" @input="filterDigits" :class="isEmpty.phone ? 'is-invalid' : ''" v-model="getclient.phone" min="0" class="form-control rounded-0">
                                                <div v-if="isEmpty.phone" class="invalid-feedback">
                                                    {{ msgInput.phone }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Genre</label>
                                                <select :class="isEmpty.genre ? 'is-invalid' : ''" v-model="getclient.genre" class="form-select rounded-0">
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
                                                <label for="">Date naissance</label>
                                                <input type="date" :class="isEmpty.naissance ? 'is-invalid' : ''" v-model="getclient.naissance" class="form-control rounded-0">
                                                <div v-if="isEmpty.naissance" class="invalid-feedback">
                                                    {{ msgInput.naissance }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Lieux de naissance</label>
                                                <input type="text" :class="isEmpty.lieu ? 'is-invalid' : ''" v-model="getclient.lieu" class="form-control rounded-0">
                                                <div v-if="isEmpty.lieu" class="invalid-feedback">
                                                    {{ msgInput.lieu }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Ville</label>
                                                <input type="text" :class="isEmpty.ville ? 'is-invalid' : ''" v-model="getclient.ville" class="form-control rounded-0">
                                                <div v-if="isEmpty.ville" class="invalid-feedback">
                                                    {{ msgInput.ville }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Quartier</label>
                                                <input type="text" :class="isEmpty.quartier ? 'is-invalid' : ''" v-model="getclient.quartier" class="form-control rounded-0">
                                                <div v-if="isEmpty.quartier" class="invalid-feedback">
                                                    {{ msgInput.quartier }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3">
                                            <div class="form-group">
                                                <label for="">Numéro pièce d'identité</label>
                                                <input type="number" :class="isEmpty.npi ? 'is-invalid' : ''" v-model="getclient.npi" min="0" class="form-control rounded-0">
                                                <div v-if="isEmpty.npi" class="invalid-feedback">
                                                    {{ msgInput.npi }}
                                                </div>
                                            </div>
                                        </div>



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
                        <button v-else type="button" class="btn btn-primary" @click="updateClient">Modifier</button>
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

    const currentUser = ref([])
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const getclient = ref({})
    const allclient = ref([])
    const isLoaderData = ref(false)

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
        { title: 'Téléphone', data: 'phone' },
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
        {
            title: 'Créer par',
            data: null,
            render: (data, type, row) => {
                return `${row.user.nom} ${row.user.prenom}`;
            }
        },
        { title: 'Actions', data: null, render: (data, type, row) => {
            // Personnalise ici l'affichage des actions si nécessaire
            return row.assurances.length > 0 ? `
                <div class="dropdown dropdown-action">
                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <ul class="p-0">
                            <li>
                                <a class="dropdown-item" onClick="showClient(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>
                        </ul>
                    </div>
                </div>
            ` : `
                <div class="dropdown dropdown-action">
                    <a href="#" class=" btn-action-icon " data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <ul class="p-0">
                            <li>
                                <a class="dropdown-item" onClick="showClient(${row.id})" ><i class="far fa-edit me-2"></i>Edit</a>
                            </li>

                            <li>
                                <a class="dropdown-item" onClick="deleteClient(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
                            </li>
                        </ul>
                    </div>
                </div>
            ` ;
          }
        }
    ])

    const buttonsTable = ref([
        {
            title:'Liste des Clients',
            extend:'excelHtml5',
            text:'<i class="fa-solid fa-file-excel"></i> Exporter en excel',
            className:'btn btn-success',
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
                        <c t="inlineStr" r="A1" s="${styleIndex}" ><is><t>Liste des Clients</t></is></c>
                    </row>
                `
                sheetData.innerHTML += navRow;

                // 2. Ligne d'en-tête
                const headerRow = `
                    <row r="2">
                        <c t="inlineStr" r="A2"><is><t>Nom Complets</t></is></c>
                        <c t="inlineStr" r="B2"><is><t>Téléphone</t></is></c>
                        <c t="inlineStr" r="C2"><is><t>Email</t></is></c>
                        <c t="inlineStr" r="D2"><is><t>Genre</t></is></c>
                        <c t="inlineStr" r="E2"><is><t>Date de Naissance</t></is></c>
                        <c t="inlineStr" r="F2"><is><t>Lieu de naissance</t></is></c>
                        <c t="inlineStr" r="G2"><is><t>Ville</t></is></c>
                        <c t="inlineStr" r="H2"><is><t>Quartier</t></is></c>
                        <c t="inlineStr" r="I2"><is><t>N° Pièce d'identité</t></is></c>
                    </row>
                `;
                sheetData.innerHTML += headerRow;


                // 3. Ajouter les données de alltarif
                allclient.value.forEach((item, index) => {
                    const rowIndex = index + 3;
                    const rowXml = `
                        <row r="${rowIndex}">
                            <c t="inlineStr" r="A${rowIndex}"><is><t>${item.nom + ' ' + item.prenom || ''}</t></is></c>
                            <c t="inlineStr" r="B${rowIndex}"><is><t>${item.phone || ''}</t></is></c>
                            <c t="inlineStr" r="C${rowIndex}"><is><t>${item.email || ''}</t></is></c>
                            <c t="inlineStr" r="D${rowIndex}"><is><t>${item.genre || ''}</t></is></c>
                            <c t="inlineStr" r="E${rowIndex}"><is><t>${item.naissance || ''}</t></is></c>
                            <c t="inlineStr" r="F${rowIndex}"><is><t>${item.lieu || ''}</t></is></c>
                            <c t="inlineStr" r="G${rowIndex}"><is><t>${item.ville || ''}</t></is></c>
                            <c t="inlineStr" r="H${rowIndex}"><is><t>${item.quartier || ''}</t></is></c>
                            <c t="inlineStr" r="I${rowIndex}"><is><t>${item.npi || ''}</t></is></c>
                        </row>
                    `;
                    sheetData.innerHTML += rowXml;
                });
            }

        },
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

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    const AllClientFunction = async ()=>{
        isLoaderData.value = true
        const res = await axiosInstance.get('/allclient',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            currentUser.value = await isAuthenticated()

            if (currentUser.value && (currentUser.value.role === "administrateur" || currentUser.value.role === "superadmin")){
                isLoaderData.value = false
                allclient.value = res.data.Client
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                isLoaderData.value = false
                const clients = res.data.Client
                allclient.value = clients.filter(item => item.user.id === currentUser.value.id)
            }
        }
    }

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
                data.value.user_id = currentUser.value.id
                const res = await axiosInstance.post('/createclient',data.value,{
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
                    AllClientFunction()
                    addmodal.hide()
                }
            } catch (error) {
                console.log(error)
            }
        }
    }

    const showClient = async(id)=>{
        updatemodal.show()
        const res = await axiosInstance.get('/showclient/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            getclient.value = res.data.Client
            console.log(getclient.value)
        }
    }

    const updateClient = async ()=>{
        isLoader.value = true
        const res = await axiosInstance.put('/updateclient/'+getclient.value.id,getclient.value,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            isLoader.value = false
            AllClientFunction()
            getclient.value = {}
            Swal.fire({
                position: "center",
                icon: "success",
                title: "Modification éffectuer avec succès",
                showConfirmButton: false,
                timer: 1500
            })
            updatemodal.hide()
        }
    }

    const deleteClient = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé ce Client ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deleteclient/' + id, {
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
                    AllClientFunction()
                }
            }
        })
    }

    const filterDigits = (e) => {
        // Ne garder que les chiffres
        data.value.phone = e.target.value.replace(/\D/g, '');
    };

    onMounted(()=>{
        addmodal = new bootstrap.Modal(document.getElementById('add_customer'))
        updatemodal = new bootstrap.Modal(document.getElementById('update_customer'))
        window.showClient = showClient
        window.deleteClient = deleteClient
        CurrentUserFunction()
        AllClientFunction()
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
</style>
