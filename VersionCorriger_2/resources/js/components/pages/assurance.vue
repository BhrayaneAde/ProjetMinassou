<template>
    <div class="content container-fluid">
          <!-- Page Header -->
          <div class="page-header">
              <div class="content-page-header">
                  <h5>Liste des Assurance</h5>
                  <div class="list-btn">
                      <ul class="filter-list">
                          <li>
                              <a class="btn btn-filters w-auto popup-toggle"
                                  data-bs-placement="bottom" @click="showCanvas"><span class="me-2"><i class="fas fa-filter"></i></span>Filtre</a>
                          </li>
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
                              <button class="btn btn-primary" @click="showModal"><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Créer une Assurance</button>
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

                              <DataTable :data="FilterDataItems" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,language:{search:'Recherche :',zeroRecords:'Aucun client enrégisté',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',  lengthMenu: ' _MENU_ entrées par page'}, buttons:buttonsTable}" v-else>
                                  <thead class="thead-light">
                                      <tr>
                                          <th>N° Assurance</th>
                                          <th>Nom Complet</th>
                                          <th>Immatriculation</th>
                                          <th>Methode </th>
                                          <th>Statuts </th>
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
        <div class="modal fade" id="add_assurance" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Créer une Assurance</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">N° Assurance</label>
                                    <div class="input-group">
                                        <input type="text" :class="isEmpty.code ? 'is-invalid' : ''" v-model="data.code" disabled class="form-control rounded-0" placeholder="AZ-23651487">
                                        <button class="btn btn-primary" @click="generateAccountNumber">Générer un code</button>
                                    </div>
                                    <div v-if="isEmpty.code" class="invalid-feedback">
                                        {{ msgInput.code }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Client</label>
                                    <select :class="isEmpty.client_id ? '' : ''" v-model="data.client_id" ref="selectElement">
                                        <option value="">Selectionnez un client</option>
                                        <option v-for="(cli,index) in allClient" :key="index" :value="cli.id">{{ cli.nom }} {{ cli.prenom }}</option>
                                    </select>
                                    <div v-if="isEmpty.client_id" class="text-danger">
                                        {{ msgInput.client_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Catégorie</label>
                                    <select :class="isEmpty.categorie_id ? 'is-invalid' : ''" v-model="data.categorie_id" class="form-select rounded-0" @change="fetchMontant">
                                        <option value="">Selectionnez une catégorie</option>
                                        <option v-for="(cat,index) in allcategorie" :key="index" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                    <div v-if="isEmpty.categorie_id" class="invalid-feedback">
                                        {{ msgInput.categorie_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Type de Garantie</label>
                                    <select :class="isEmpty.type ? 'is-invalid' : ''" v-model="data.type" class="form-select rounded-0" @change="fetchMontant">
                                        <option value="">Selectionnez un type</option>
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
                                    <label for="">Carburant</label>
                                    <select :class="isEmpty.caburant ? 'is-invalid' : ''" v-model="data.caburant" class="form-select rounded-0" @change="fetchMontant">
                                        <option value="">Selectionnez un carburant</option>
                                        <option value="essence">Essence</option>
                                        <option value="diesel">Diesel</option>
                                    </select>
                                    <div v-if="isEmpty.caburant" class="invalid-feedback">
                                        {{ msgInput.caburant }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Puissance du moteur</label>
                                    <div class="input-group">
                                        <input type="text" :class="isEmpty.puissance ? 'is-invalid' : ''" v-model="data.puissance" @input="fetchMontant" class="form-control rounded-0">
                                        <span class=" input-group-text">CV</span>
                                    </div>
                                    <div v-if="isEmpty.puissance" class="invalid-feedback">
                                        {{ msgInput.puissance }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Durée Assurance</label>
                                    <select :class="isEmpty.duree ? 'is-invalid' : ''" v-model="data.duree" class="form-select rounded-0" @change="fetchMontant">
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
                                    <label for="">Nombre de place (Uniquement pour la catégorie TPC)</label>
                                    <div class="input-group">
                                        <input type="text"  v-model="data.place" @input="fetchMontant" class="form-control rounded-0">
                                        <span class=" input-group-text">Place</span>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Poids lourd (Uniquement pour la catégorie TPM)</label>
                                    <div class="input-group">
                                        <input type="text"  v-model="data.poids" @input="fetchMontant" class="form-control rounded-0">
                                        <span class=" input-group-text">T</span>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Plaque d'immatriculation</label>
                                    <input type="text" :class="isEmpty.immatricule ? 'is-invalid' : ''" v-model="data.immatricule" class="form-control rounded-0" placeholder="AA 123456 RB">
                                    <div v-if="isEmpty.immatricule" class="invalid-feedback">
                                        {{ msgInput.immatricule }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Année fiscale</label>
                                    <input type="number" :class="isEmpty.annerFiscal ? 'is-invalid' : ''" v-model="data.annerFiscal" min="0" class="form-control rounded-0">
                                    <div v-if="isEmpty.annerFiscal" class="invalid-feedback">
                                        {{ msgInput.annerFiscal }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Echeance Assurance</label>
                                    <input type="date" :class="isEmpty.echeance ? 'is-invalid' : ''" v-model="data.echeance" class="form-control rounded-0">
                                    <div v-if="isEmpty.echeance" class="invalid-feedback">
                                        {{ msgInput.echeance }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Methode d'épargne</label>
                                    <select :class="isEmpty.method_epargne ? 'is-invalid' : ''" v-model="data.method_epargne" class="form-select rounded-0">
                                        <option value="">Selectionnez une methode</option>
                                        <option value="hebdomadaire">Hebdomadaire</option>
                                        <option value="quinzaine">Quinzaine</option>
                                        <option value="mensuelle">Mensuelle</option>
                                    </select>
                                    <div v-if="isEmpty.method_epargne" class="invalid-feedback">
                                        {{ msgInput.method_epargne }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 mb-3">
                                <div class="form-group">
                                    <label for="">Montant à payer</label>
                                    <div class="input-group">
                                        <input type="number" :class="isEmpty.montant ? 'is-invalid' : ''" v-model="data.montant" min="0" class="form-control rounded-0" placeholder="Le montant sera calculé automatiquement">
                                        <span class=" input-group-text">FCFA</span>
                                    </div>
                                    <div v-if="isEmpty.montant" class="invalid-feedback">
                                        {{ msgInput.montant }}
                                    </div>
                                    <small class="text-muted">Le montant est calculé automatiquement selon les tarifs configurés. Vous pouvez le modifier si nécessaire.</small>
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
                        <button v-else type="button" class="btn btn-primary" @click="AddAssurance">Enrégistrer</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!--  Modal content for the Large example -->
        <div class="modal fade" id="update_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Modifier une Assurance</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">N° Assurance</label>
                                    <div class="input-group">
                                        <input type="text" :class="isEmpty.code ? 'is-invalid' : ''" v-model="getassurance.code" disabled class="form-control rounded-0" placeholder="AZ-23651487">
                                    </div>
                                    <div v-if="isEmpty.code" class="invalid-feedback">
                                        {{ msgInput.code }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group mb-4">
                                    <label for="">Filtré par status</label>
                                    <select v-model="getassurance.status" class="form-select rounded-0">
                                        <option value="">Selectionnez un status</option>
                                        <option value="enCours">En Cours</option>
                                        <option value="solder">Soldé</option>
                                        <option value="valider">Validé</option>
                                        <option value="bloquer">Bloqué</option>
                                    </select>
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
                        <button v-else type="button" class="btn btn-primary" @click="updateAssurance">Modifier</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!--  Modal content for the Large example -->
        <div class="modal fade" id="history_customer" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Historique de paiement</h4>
                        <button type="button" class="btn-close" @click="HideHistoryModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row">

                            <div class="col-lg-6 px-5 profils">
                                <div class="imgs">
                                    <img v-if="getassurance.client?.photo" class="avatar-img rounded-circle" :src="getassurance.client?.photo" alt="User Image">
                                    <div v-else class="avatar-placeholder" :style="{backgroundColor:getassurance.client?.bgcolor}">
                                        {{ getassurance.client?.nom.charAt(0).toUpperCase() }} {{ getassurance.client?.prenom.charAt(0).toUpperCase() }}
                                    </div>
                                </div>
                                <div class="info">
                                    <h4>{{ getassurance.client?.nom }} {{ getassurance.client?.prenom }}</h4>
                                    <a :href="'mailto:'+getassurance.client?.email" style="text-decoration: none; color: #808080;">{{ getassurance.client?.email }}</a>
                                </div>
                            </div>
                            <div class="col-lg-6 px-5 code">
                                <h3>{{ getassurance.code }}</h3>
                                <span v-if="getassurance.status === 'enCours'" class="badge bg-warning mt-2" style="font-size: 13px;">En Cours</span> <span v-if="getassurance.status === 'solder'" class="badge bg-success mt-2" style="font-size: 13px;">Soldé</span> <span v-if="getassurance.status === 'valider'" class="badge bg-primary mt-2" style="font-size: 13px;">Valider</span> <span v-if="getassurance.status === 'bloquer'" class="badge bg-danger mt-2" style="font-size: 13px;">Bloqué</span>
                                <span class="mt-3 h6" >Montant à Payer: {{ getassurance.montant }} FCFA</span>
                                <span class="mt-1 h6" >Reste à Payer: {{ getassurance.restPayer}} FCFA</span>
                            </div>

                        </div>

                        <div class="row mt-3 p-4">
                            <div class="col-sm-12">
                                <div class="card-table">
                                    <div class="card-body">
                                        <table class="table table-center table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Date paiement</th>
                                                    <th>Montant à payer</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(epg,index) in getassurance.epargnes" :key="index">
                                                    <td>{{formatDate(epg.date_paiement)}}</td>
                                                    <td>{{ epg.montant }} FCFA</td>
                                                    <td> <span v-if="epg.statuts === 'en Attente'" class="badge bg-warning">En Attente</span> <span v-else-if="epg.statuts === 'non Payé'" class="badge bg-danger">non Payé</span> <span v-else class="badge bg-success">Payé</span> </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <button v-if="epg.statuts === 'en Attente'" @click="GetEpargne(epg.id)" class="btn btn-primary">Marquer Payé (Cash)</button>
                                                            <button v-if="epg.statuts === 'en Attente'" @click="initiateFedaPayFromTranche(epg)" class="btn btn-outline-primary">Payer via MoMo</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger me-3" @click="HideHistoryModal">Fermer</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 id="offcanvasRightLabel"><span class="me-2"><i class="fas fa-filter"></i></span>Filtre</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div> <!-- end offcanvas-header-->

            <div class="offcanvas-body">

                <div class="form-group mb-4">
                    <label for="">Filtré par mois d'échéance</label>
                    <select v-model="mounth" class="form-select rounded-0">
                        <option value="">Selectionnez un mois</option>
                        <option value="01">Janvier</option>
                        <option value="02">Février</option>
                        <option value="03">Mars</option>
                        <option value="04">Avril</option>
                        <option value="05">Mai</option>
                        <option value="06">Juin</option>
                        <option value="07">Juillet</option>
                        <option value="08">Août</option>
                        <option value="09">Septembre</option>
                        <option value="10">Octobre</option>
                        <option value="11">Novembre</option>
                        <option value="12">Décembre</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="">Filtré par status</label>
                    <select v-model="status" class="form-select rounded-0">
                        <option value="">Selectionnez un status</option>
                        <option value="enCours">En Cours</option>
                        <option value="solder">Soldé</option>
                        <option value="valider">Validé</option>
                        <option value="bloquer">Bloqué</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="">Filtré par méthode d'épargne</label>
                    <select v-model="methode" class="form-select rounded-0">
                        <option value="">Selectionnez une méthode</option>
                        <option value="hebdomadaire">Hebdomadaire</option>
                        <option value="quinzaine">Quinzaine</option>
                        <option value="mensuelle">Mensuelle</option>
                    </select>
                </div>

            </div> <!-- end offcanvas-body-->

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-danger " data-bs-dismiss="offcanvas">Fermer</button>
            </div>
        </div> <!-- end offcanvas-->

      </div>
  </template>

  <script setup>
    import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
    import { useRoute, useRouter } from 'vue-router';
    import TomSelect from 'tom-select'
    import 'tom-select/dist/css/tom-select.css'
    import axiosInstance from '../../plugin';
    import { isAuthenticated } from '../../router';
    import Swal from 'sweetalert2';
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

    DataTable.use(DataTableLib)
    DataTable.use(DataTableCore)
    DataTable.use(pdfmake)
    DataTable.use(ButtonsHtml5)

    let addmodal;
    const route = useRoute();
    const router = useRouter();
    let updatemodal;
    let historymodal;
    let filtercanvas;

    const selectElement = ref(null)
    let tomSelectInstance = null

    const selectElementupdate = ref(null)
    let tomSelectInstanceupdate = null

    const allClient = ref([])
    const allcategorie = ref([])
    const currentUser = ref([])
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const isLoaderData = ref(false)
    const getassurance = ref({})
    const getepargne = ref({})
    const allassurance = ref([])

    // Handle return/cancel from FedaPay via query param in dashboard
    onMounted(() => {
        const status = route.query.payment_status;
        if (status) {
            if (status === 'success') {
                Swal.fire({
                    title: 'Paiement terminé',
                    text: 'Votre paiement a été confirmé ou est en cours de confirmation.',
                    icon: 'success',
                    timer: 3000
                });
            } else if (status === 'cancelled') {
                Swal.fire({
                    title: 'Paiement annulé',
                    text: 'Vous avez annulé le paiement.',
                    icon: 'info',
                    timer: 2500
                });
            }
            // Clean the query params
            router.replace({ path: '/assurance' });
        }
    });

    // Initier un paiement FedaPay pour une tranche spécifique
    const initiateFedaPayFromTranche = async (epg) => {
        try {
            isLoader.value = true;
            const user = await isAuthenticated();
            const paymentData = {
                assurance_id: Number(getassurance.value.id || epg.assurance_id || 0),
                method_paiement: 'momo',
                montant: Number(epg.montant),
                phone: String(getassurance.value.client?.phone || ''),
                user_id: Number(user?.id || 0),
                epargne_id: Number(epg.id),
            };

            const returnUrl = `${window.location.origin}/#/assurance?payment_status=success`;
            const cancelUrl = `${window.location.origin}/#/assurance?payment_status=cancelled`;

            const res = await axiosInstance.post('/fedapay/initiate', { ...paymentData, return_url: returnUrl, cancel_url: cancelUrl }, {
                headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
            });

            if (res.data.success) {
                window.location.href = res.data.payment_url;

                Swal.fire({
                    title: 'Paiement initié!',
                    text: 'Redirection vers FedaPay pour finaliser le paiement',
                    icon: 'success',
                    timer: 3000
                });
            } else {
                Swal.fire({
                    title: 'Erreur de paiement!',
                    text: res.data.message || "Erreur lors de l'initiation du paiement",
                    icon: 'error',
                    confirmButtonText: 'Réessayer'
                });
            }
        } catch (error) {
            console.error('Erreur FedaPay (assurance dashboard):', error);
            Swal.fire({
                title: 'Erreur',
                text: "Impossible d'initier le paiement",
                icon: 'error',
            });
        } finally {
            isLoader.value = false;
        }
    };

    const mounth = ref("")
    const status = ref("")
    const methode = ref("")

    const data = ref({
        code:"",
        client_id:"",
        categorie_id:"",
        type:"",
        caburant:"",
        puissance:"",
        duree:"",
        immatricule:"",
        annerFiscal:"",
        echeance:"",
        method_epargne:"",
        montant:"",
        place:"",
        poids:"",
        status:1,
        user_id:"",
    })

    // Calcule le montant à partir des tarifs en normalisant les valeurs
    const fetchMontant = async () => {
        try {
            if (!data.value.puissance || !data.value.categorie_id || !data.value.duree || !data.value.caburant || !data.value.type) {
                data.value.montant = "";
                return;
            }

            const puissanceNum = parseInt(String(data.value.puissance).replace(/[^0-9]/g, ''), 10);
            if (!Number.isFinite(puissanceNum) || puissanceNum <= 0) {
                data.value.montant = "";
                return;
            }

            const payload = {
                categorie_id: parseInt(data.value.categorie_id),
                duree: String(data.value.duree).toUpperCase().trim(),
                caburant: String(data.value.caburant).toLowerCase().trim(),
                type: String(data.value.type).toUpperCase().trim(),
                place: (data.value.place === '' || data.value.place === undefined || data.value.place === null) ? null : parseInt(data.value.place),
                poids: (data.value.poids === '' || data.value.poids === undefined || data.value.poids === null) ? null : parseFloat(data.value.poids),
                puissance_moteur: puissanceNum,
            };

            console.log('Payload envoyé pour calcul montant:', payload);

            const res = await axiosInstance.post('/getmontant', payload, {
                headers: { Authorization: `Bearer ${localStorage.getItem('token')}` },
            });

            console.log('Réponse calcul montant:', res.data);

            if (res.status === 200) {
                if (typeof res.data.montant === 'number' && res.data.montant > 0) {
                    data.value.montant = res.data.montant;
                } else {
                    data.value.montant = "";
                    console.warn('Aucun tarif trouvé pour ces critères');
                }
            }
        } catch (error) {
            console.error('Erreur fetchMontant (admin assurance)', error?.response?.data || error);
            data.value.montant = "";
        }
    };


    //table DataTable
    const columns = ref([
        { title: 'N° Assurance', data: 'code' },
        {
            title: 'Nom complet',
            data: null,
            render: (data, type, row) => {
                // Vérifier si l'utilisateur a une image
                let userImage = row.client.photo
                    ? `<img class="avatar-img rounded-circle" src="${row.client.photo}" alt="User Image">`
                    : `<div class="avatar-placeholder" style="background-color: ${row.client.bgcolor}; border-radius:50%; width:40px; height:40px; color:#fff; display:flex; justify-content:center; align-items:center;">
                            ${row.client.nom.charAt(0).toUpperCase()}${row.client.prenom.charAt(0).toUpperCase()}
                    </div>`;

                return `
                    <h2 class="table-avatar">
                        <a href="#" class="avatar avatar-md me-2">${userImage}</a>
                        <a href="#">${row.client.nom} ${row.client.prenom} <span>${row.client.email}</span></a>
                    </h2>
                `;
            }
        },
        { title: 'N° Immatriculation', data: 'immatricule' },
        { title: "Methode d'épargne", data: 'method_epargne' },
        {
            title: 'Status',
            data: 'status',
            render: (data, type, row) =>{
                return row.status === "enCours" ? `<span class="badge bg-warning"> En Cours </span>` : row.status === "solder" ? `<span class="badge bg-success"> Soldé </span>`: row.status === "valider" ? `<span class="badge bg-primary"> Valider </span>`:`<span class="badge bg-danger"> Bloqué </span>`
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
                                <a class="dropdown-item" onClick="HistoryFunction(${row.id})" ><i class="far fa-eye me-2"></i>Historique</a>
                            </li>

                            ${row.status === "solder" ? `
                            <li>
                                <a class="dropdown-item" onClick="showAssurance(${row.id})" >
                                    <i class="far fa-edit me-2"></i>Modifier
                                </a>
                            </li>
                            ` : ''}

                            <li>
                                <a class="dropdown-item" onClick="deleteAssurance(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Supprimer</a>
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

    //Liste des client dans le select
    const AllClientFunction = async ()=>{
        const res = await axiosInstance.get('/allclient',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            currentUser.value = await isAuthenticated()

            if (currentUser.value && (currentUser.value.role === "administrateur" || currentUser.value.role === "superadmin")){
                allClient.value = res.data.Client
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                const clients = res.data.Client
                allClient.value = clients.filter(item => item.user.id === currentUser.value.id)
            }

        }
    }

    //Liste des categorie dans le select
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

    //Information de l'utilisateur connecté
    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }

    //generation du code d'assurance
    const generateAccountNumber = () => {
        const prefix = 'AZ-';
        const randomNumber = Math.floor(1000000 + Math.random() * 9999999);
        data.value.code = `${prefix}${randomNumber}`;
    }

    //Liste des assurance
    const AllAssurrance = async()=>{
        isLoaderData.value = true
        const res = await axiosInstance.get('/allassurance',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })

        if (res.status === 200) {

            currentUser.value = await isAuthenticated()

            if (currentUser.value && (currentUser.value.role === "administrateur" || currentUser.value.role === "superadmin")) {
                isLoaderData.value = false
                allassurance.value = res.data.Assurance
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                isLoaderData.value = false
                const assurances = res.data.Assurance
                allassurance.value = assurances.filter(item=> item.user.id === currentUser.value.id)
            }

        }
    }

    // Filtrage des données
    const FilterDataItems = computed(() => {
        return allassurance.value.filter(item => {
            const echeanceMois = new Date(item.echeance).getMonth() + 1; // Mois entre 1 et 12

            return (
                (mounth.value === "" || echeanceMois === parseInt(mounth.value)) &&
                (status.value === "" || item.status.toLowerCase().includes(status.value.toLowerCase())) &&
                (methode.value === "" || item.method_epargne.toLowerCase().includes(methode.value.toLowerCase()))
            );
        });
    });

    //Vérification des champs
    const inputEmpty = ()=>{

        const today = new Date()
        today.setHours(0,0,0,0)

        const selectDate = new Date(data.value.echeance)

        if (data.value.code === '') {
            isEmpty.value.code = true
            msgInput.value.code = 'Ce champs est vide'
        }else{
            isEmpty.value.code = false
            msgInput.value.code = ''
        }

        if (data.value.client_id === '') {
            isEmpty.value.client_id = true
            msgInput.value.client_id = 'Ce champs est vide'
        }else{
            isEmpty.value.client_id = false
            msgInput.value.client_id = ''
        }

        if (data.value.categorie_id === '') {
            isEmpty.value.categorie_id = true
            msgInput.value.categorie_id = 'Ce champs est vide'
        }else{
            isEmpty.value.categorie_id = false
            msgInput.value.categorie_id = ''
        }

        if (data.value.type === '') {
            isEmpty.value.type = true
            msgInput.value.type = 'Ce champs est vide'
        }else{
            isEmpty.value.type = false
            msgInput.value.type = ''
        }

        if (data.value.caburant === '') {
            isEmpty.value.caburant = true
            msgInput.value.caburant = 'Ce champs est vide'
        }else{
            isEmpty.value.caburant = false
            msgInput.value.caburant = ''
        }

        if (data.value.puissance === '') {
            isEmpty.value.puissance = true
            msgInput.value.puissance = 'Ce champs est vide'
        }else{
            isEmpty.value.puissance = false
            msgInput.value.puissance = ''
        }

        if (data.value.duree === '') {
            isEmpty.value.duree = true
            msgInput.value.duree = 'Ce champs est vide'
        }else{
            isEmpty.value.duree = false
            msgInput.value.duree = ''
        }

        if (data.value.immatricule === '') {
            isEmpty.value.immatricule = true
            msgInput.value.immatricule = 'Ce champs est vide'
        }else{
            isEmpty.value.immatricule = false
            msgInput.value.immatricule = ''
        }

        if (data.value.annerFiscal === '') {
            isEmpty.value.annerFiscal = true
            msgInput.value.annerFiscal = 'Ce champs est vide'
        }else{
            isEmpty.value.annerFiscal = false
            msgInput.value.annerFiscal = ''
        }

        if (data.value.echeance === '') {
            isEmpty.value.echeance = true
            msgInput.value.echeance = 'Ce champs est vide'
        }else if (data.value.echeance !== '' && selectDate <= today) {
            isEmpty.value.echeance = true
            msgInput.value.echeance = "La date d'échéance doit être dans le futur."
        }else{
            isEmpty.value.echeance = false
            msgInput.value.echeance = ''
        }

        if (data.value.method_epargne === '') {
            isEmpty.value.method_epargne = true
            msgInput.value.method_epargne = 'Ce champs est vide'
        }else{
            isEmpty.value.method_epargne = false
            msgInput.value.method_epargne = ''
        }

        if (data.value.montant === '' || data.value.montant === null || data.value.montant === undefined || parseFloat(data.value.montant) <= 0) {
            isEmpty.value.montant = true
            msgInput.value.montant = 'Le montant doit être supérieur à 0'
        }else{
            isEmpty.value.montant = false
            msgInput.value.montant = ''
        }



    }

    //Creation d'une assurance
    const AddAssurance = async () => {
        try {
            inputEmpty();
            const allEmpty = Object.values(isEmpty.value).every(value => value === false);

            if (allEmpty) {
                // Vérification supplémentaire du montant
                const montantValue = parseFloat(data.value.montant);
                if (isNaN(montantValue) || montantValue <= 0) {
                    Swal.fire({
                        title: 'Montant invalide',
                        text: 'Le montant doit être un nombre supérieur à 0. Vérifiez que tous les champs sont remplis pour le calcul automatique.',
                        icon: 'warning'
                    });
                    return;
                }

                isLoader.value = true;
                data.value.user_id = currentUser.value.id;

                // 🔸 Étape 1 : Sauvegarder le montant initial (non majoré)
                const montantInitial = montantValue;

                // 🔸 Étape 2 : Appliquer la bonne majoration selon la méthode
                let coefficient = 1;
                switch (data.value.method_epargne) {
                    case "hebdomadaire":
                    case "quinzaine":
                        coefficient = 1.04;
                        break;
                    case "mensuelle":
                        coefficient = 1.03;
                        break;
                }

                // 🔸 Étape 3 : Appliquer le coefficient sur le montant
                data.value.montant = Math.floor(montantInitial * coefficient);

                // 🔸 Étape 4 : Enregistrer dans la base avec le montant majoré
                const res = await axiosInstance.post('/createassurance', data.value, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });

                if (res.status === 200) {
                    isLoader.value = false;
                    const assure = res.data.Assurance;

                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: "Enrégistrement éffectué avec succès",
                        showConfirmButton: false,
                        timer: 1500
                    });

                    data.value = {
                        code: "",
                        client_id: "",
                        categorie_id: "",
                        type: "",
                        caburant: "",
                        puissance: "",
                        duree: "",
                        immatricule: "",
                        annerFiscal: "",
                        echeance: "",
                        method_epargne: "",
                        montant: "",
                        place: "",
                        poids: "",
                        status: 1,
                        user_id: "",
                    };

                    AllAssurrance();
                    addmodal.hide();

                    // 🔸 Étape 5 : calculerEpargne avec montant initial (sans majoration)
                    if (assure) {
                        calculerEpargne(
                            assure.echeance,
                            assure.method_epargne,
                            montantInitial,
                            assure.id
                        );
                    }
                }
            }
        } catch (error) {
            console.log(error);
            isLoader.value = false;

            if (error.response && error.response.status === 403) {
                isEmpty.value.immatricule = true;
                msgInput.value.immatricule = error.response.data.message;
            } else if (error.response && error.response.status === 422) {
                Swal.fire({
                    title: 'Erreur de validation',
                    text: error.response.data.message || 'Vérifiez les données saisies',
                    icon: 'error'
                });
            } else {
                Swal.fire({
                    title: 'Erreur',
                    text: 'Une erreur est survenue lors de la création de l\'assurance',
                    icon: 'error'
                });
            }
        }
    };

    const calculerEpargne = async (echeance, method, montant_total, assurance_id) => {
        const dateActuelle = new Date();
        const dateEcheance = new Date(echeance);

        if (dateEcheance <= dateActuelle) {
            console.log("La date d'échéance doit être dans le futur.");
            return [];
        }

        const anneeDiff = dateEcheance.getFullYear() - dateActuelle.getFullYear();
        const moisDiff = dateEcheance.getMonth() - dateActuelle.getMonth();
        let totalMois = anneeDiff * 12 + moisDiff + 1;

        let paiementsRestants = 0;
        let intervalJours = 30;

        // ✅ Appliquer les frais en fonction de la méthode
        let montantFloat = parseFloat(montant_total);
        if (method === "hebdomadaire" || method === "quinzaine") {
            montantFloat *= 1.04; // +4%
        } else if (method === "mensuelle") {
            montantFloat *= 1.03; // +3%
        }

        switch (method) {
            case "mensuelle":
                paiementsRestants = totalMois;
                intervalJours = 30;
                break;
            case "quinzaine":
                paiementsRestants = totalMois * 2;
                intervalJours = 15;
                break;
            case "hebdomadaire":
                paiementsRestants = Math.floor(((dateEcheance - dateActuelle) / (1000 * 60 * 60 * 24)) / 7);
                intervalJours = 7;
                break;
            default:
                console.log("Méthode de paiement invalide.");
                return [];
        }

        if (paiementsRestants < 1) paiementsRestants = 1;

        const paiementBase = Math.floor(montantFloat / paiementsRestants);
        const totalInitial = paiementBase * (paiementsRestants - 1);
        const dernierPaiement = montantFloat - totalInitial;

        const epargne = [];
        let datePaiement = new Date(dateActuelle);

        for (let i = 0; i < paiementsRestants; i++) {
            let paiementDate;

            if (i === paiementsRestants - 1) {
                // ✅ Dernier paiement : 1 semaine avant la date d'échéance
                paiementDate = new Date(dateEcheance);
                paiementDate.setDate(paiementDate.getDate() - 7);
            } else {
                paiementDate = new Date(datePaiement);
                paiementDate.setDate(datePaiement.getDate() + intervalJours * i);
            }

            epargne.push({
                assurance_id,
                date_paiement: paiementDate.toISOString().split("T")[0],
                montant: i === paiementsRestants - 1 ? Math.round(dernierPaiement) : paiementBase,
                statuts: "en Attente"
            });
        }

        Swal.fire({
            toast: true,
            position: "top-end",
            text: "Création de l'épargne en cours. Veuillez patienter...",
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        const promise = epargne.map(async (item) => {
            try {
                const res = await axiosInstance.post('/createepargne', item, {
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                });
                return res.status === 200;
            } catch (error) {
                console.error("Erreur lors de l'envoi de l'épargne:", error);
                return false;
            }
        });

        Promise.all(promise).then((result) => {
            if (result.every(success => success)) {
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    text: "Epargne créée avec succès",
                    showConfirmButton: false,
                    timer: 1500
                });
            } else {
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "error",
                    text: "Certaines épargnes n'ont pas pu être enregistrées.",
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        }).catch(() => {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "error",
                text: "Une erreur s'est produite pendant l'enregistrement.",
                showConfirmButton: false,
                timer: 1500
            });
        });

        console.log(epargne);
        return epargne;
    };






    //selectionnez une assurance
    const showAssurance = async (id)=>{
        updatemodal.show()
        const res = await axiosInstance.get('/showassurance/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            getassurance.value = res.data.Assurance
        }
    }

    //Modifier une assurance
    const updateAssurance = async ()=>{
        try {
            isLoader.value = true
            const res = await axiosInstance.put('/updateassurance/'+getassurance.value.id,getassurance.value,{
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
                AllAssurrance()
                getassurance.value = {}
                updatemodal.hide()
            }
        } catch (error) {
            console.log(error)
        }
    }

    //Supprimer une assurance
    const deleteAssurance = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé cet Assurance ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deleteassurance/' + id, {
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
                    AllAssurrance()
                }
            }
        })
    }



    //Historique de paiement
    const HistoryFunction = async (id)=>{
        historymodal.show()
        const res = await axiosInstance.get('/showassurance/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            getassurance.value = res.data.Assurance

            // Trier les épargnes par mois et année
            getassurance.value.epargnes.sort((a, b) => {
                const dateA = new Date(a.date_paiement);
                const dateB = new Date(b.date_paiement);
                // Trier d'abord par année, puis par mois, puis par jour
                return dateA - dateB;
            });

            // Calcul du reste à payer = Montant initial de l'assurance - Somme déjà payée
            const montantTotal = parseFloat(getassurance.value.montant || 0)
            const totalPaye = (getassurance.value.epargnes || [])
                .filter(item => item.statuts === "Payé")
                .reduce((sum, item) => sum + parseFloat(item.montant || 0), 0)
            const reste = montantTotal - totalPaye
            getassurance.value.restPayer = Math.max(0, Math.floor(reste))

            // Ne pas modifier le statut ici. Le backend (webhook FedaPay / recalcul) est la source de vérité.

            //Création du nouveau trande de paiement
            const dataActuelle = new Date()

            const moisNonPayerPasser = getassurance.value.epargnes.filter(item => {
                const datePaiement = new Date(item.date_paiement);
                return item.statuts === "en Attente" &&
                    (datePaiement.getFullYear() < dataActuelle.getFullYear() ||
                    (datePaiement.getFullYear() === dataActuelle.getFullYear() && datePaiement.getMonth() < dataActuelle.getMonth()));
            });

            const moisNonPayerAvenir = getassurance.value.epargnes.filter(item => {
                const datePaiement = new Date(item.date_paiement);
                return item.statuts === "en Attente" &&
                    (datePaiement.getFullYear() > dataActuelle.getFullYear() ||
                    (datePaiement.getFullYear() === dataActuelle.getFullYear() && datePaiement.getMonth() > dataActuelle.getMonth()));
            });

            const totalImpayer = moisNonPayerPasser.reduce((sum,p)=> sum + parseFloat(p.montant), 0) // Calcul total des montant Impayer

            const aPayerParMois = getassurance.value.montant / getassurance.value.epargnes.length //Montant a payer normalement par mois


            if (moisNonPayerPasser.length > 0 && totalImpayer > 0) {

                //Modification du status des mois précédent impayer
                moisNonPayerPasser.forEach(async(item) =>{
                    item.statuts = "non Payé"
                    const res = await axiosInstance.put('/updateepargne/'+item.id,{
                        statuts: item.statuts
                    },{
                        headers: {
                            'Authorization': `Bearer ${localStorage.getItem('token')}`
                        }
                    })

                    if (res.status === 200) {
                        return res.data
                    }
                })


                // Calule du nouveau solde
                const reste = totalImpayer / moisNonPayerAvenir.length
                const newTranche = aPayerParMois + reste


                //Loader des modification
                Swal.fire({
                    toast:true,
                    position:"top-end",
                    text: "Répartition des tranches en cours...",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading(); // Active le loader
                    }
                });


                //Enrégistrement du nouveau solde dans la base de donnée
                const promises = moisNonPayerAvenir.map(async(data) => {
                    data.montant = Math.floor(newTranche)
                    try {

                        const res = await axiosInstance.put('/updateepargne/'+data.id,{montant: data.montant},{
                            headers: {
                                'Authorization': `Bearer ${localStorage.getItem('token')}`
                            }
                        })
                        return res.status === 200; // Retourne true si succès

                    } catch (error) {
                        console.log(error)
                        return false
                    }
                })

                Promise.all(promises).then((result)=>{
                    if (result.every(success => success)){
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            text: "Nouvelle tranche répartie avec succès",
                            showConfirmButton: false,
                            timer: 1500
                        })
                    }else{
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "error",
                            text: "Certaines Tranches n'ont pas pu être modifié.",
                            showConfirmButton: false,
                            timer: 1500
                        })
                    }
                }).catch((error) => {
                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "error",
                        text: "Une erreur s'est produite pendant l'enregistrement.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    console.log(error)
                });

                console.log(moisNonPayerAvenir)
            }

        }
    }



    //Selectionnez l'épargne
    const GetEpargne = async (id)=>{
        const res = await axiosInstance('/showepargne/'+id,{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if(res.status === 200){
            getepargne.value = res.data.Epargne
            if (getepargne.value ) {
                // Choix du mode de paiement
                const { value: method } = await Swal.fire({
                    title: 'Choisir le mode de paiement',
                    input: 'radio',
                    inputOptions: {
                        momo: 'Mobile Money (FedaPay)',
                        cash: 'Cash (en caisse)'
                    },
                    inputValidator: (value) => !value && 'Veuillez choisir un mode',
                    confirmButtonText: 'Continuer',
                    showCancelButton: true,
                    cancelButtonText: 'Annuler'
                })

                if (!method) return;

                if (method === 'cash') {
                    try {
                        // Créer un paiement cash côté backend (status completed immédiat)
                        const payload = {
                            assurance_id: Number(getassurance.value.id),
                            method_paiement: 'cash',
                            montant: Number(getepargne.value.montant),
                            user_id: Number(currentUser.value.id),
                        };

                        const payRes = await axiosInstance.post('/createpaiement', payload, {
                            headers: {
                                Authorization: `Bearer ${localStorage.getItem("token")}`,
                            },
                        });

                        if (payRes.data?.success) {
                            // Marquer la tranche comme Payée
                            await axiosInstance.put('/updateepargne/'+getepargne.value.id,{ statuts: 'Payé' },{
                                headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
                            })

                            Swal.fire({
                                icon: 'success',
                                title: 'Paiement cash enregistré',
                                timer: 1500,
                                showConfirmButton: false
                            })
                            AllAssurrance()
                            // Recharger l'assurance affichée
                            HistoryFunction(getassurance.value.id)
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: 'Impossible d\'enregistrer le paiement cash.'
                            })
                        }
                    } catch (err) {
                        console.error(err)
                        Swal.fire({ icon: 'error', title: 'Erreur', text: 'Echec du paiement cash.' })
                    }
                } else {
                    // Momo via FedaPay
                    FedaPayFunction(
                        getassurance.value.client.email,
                        getepargne.value.montant,
                        getassurance.value.client.nom,
                        getassurance.value.client.prenom,
                        getassurance.value.client.phone
                    )
                }
            }
        }
    }

    const FedaPayFunction = async (email,amount,nom,prenom,phone)=>{
        try {
            // Pré-validation côté front pour éviter 422
            const parsedAmount = Number(amount);
            if (Number.isNaN(parsedAmount) || parsedAmount < 100) {
                return Swal.fire({
                    title: 'Montant invalide',
                    text: 'Le montant doit être numérique et supérieur ou égal à 100 FCFA.',
                    icon: 'warning'
                });
            }

            const paymentData = {
                assurance_id: Number(getassurance.value.id),
                method_paiement: 'momo',
                montant: parsedAmount,
                phone: String(phone),
                user_id: Number(currentUser.value.id)
            };

            const res = await axiosInstance.post('/fedapay/initiate', paymentData, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            if (res.data.success) {
                // Rediriger vers l'URL de paiement FedaPay
                window.location.href = res.data.payment_url;

                Swal.fire({
                    title: 'Paiement initié!',
                    text: `Paiement de ${amount} FCFA pour ${nom} ${prenom}`,
                    icon: 'success',
                    timer: 3000
                });

                // Rafraîchir les données
                AllAssurrance();
            } else {
                Swal.fire({
                    title: 'Erreur de paiement!',
                    text: res.data.message || 'Erreur lors de l\'initiation du paiement',
                    icon: 'error',
                    confirmButtonText: 'Réessayer'
                });
            }
        } catch (error) {
            console.error('Erreur FedaPay:', error);
            if (error.response && error.response.status === 422) {
                const errs = error.response.data?.errors || {};
                const messages = Object.values(errs).flat().join('\n');
                Swal.fire({
                    title: 'Validation invalide (422)',
                    text: messages || 'Vérifiez les champs requis du paiement.',
                    icon: 'warning',
                });
            } else {
                Swal.fire({
                    title: 'Erreur de connexion!',
                    text: 'Impossible de se connecter au service de paiement. Veuillez réessayer.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    }

    // Fonction pour vérifier le statut d'un paiement
    const checkPaymentStatus = async (paiementId) => {
        try {
            const res = await axiosInstance.get(`/fedapay/status/${paiementId}`, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            if (res.data.success) {
                const status = res.data.status;
                if (status === 'completed') {
                    Swal.fire({
                        title: 'Paiement confirmé!',
                        text: 'Le paiement a été traité avec succès',
                        icon: 'success'
                    });
                    AllAssurrance(); // Rafraîchir les données
                }
            }
        } catch (error) {
            console.error('Erreur vérification statut:', error);
        }
    }

    const successHandler = async (response)=>{
        // Ancienne logique supprimée: ne plus mettre à jour localement les statuts
        // On attend la confirmation backend (webhook FedaPay ou /fedapay/status)
        console.log('Callback paiement reçu (legacy):', response);
        Swal.fire({
            title: 'Paiement en cours de confirmation',
            text: 'Le statut sera mis à jour automatiquement dès confirmation du paiement.',
            icon: 'info',
            timer: 2500
        });
        AllAssurrance();
    }

    const HideHistoryModal = ()=>{
        historymodal.hide()
        getassurance.value = {}
    }

    const formatDate = (dateString) => {
        if (!dateString) return "";

        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    };

    watch(()=> [data.value.categorie_id,data.value.duree,data.value.caburant,data.value.type,data.value.puissance],fetchMontant)


    onMounted(()=>{
        const modalElement = document.getElementById('add_assurance')
        addmodal = new bootstrap.Modal(modalElement)

        const modalElementUpdate = document.getElementById('update_customer')
        updatemodal = new bootstrap.Modal(modalElementUpdate)

        historymodal = new bootstrap.Modal(document.getElementById('history_customer'))

        filtercanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasRight'))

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

        window.showAssurance = showAssurance
        window.deleteAssurance = deleteAssurance
        window.HistoryFunction = HistoryFunction

        AllClientFunction()
        AllCategorie()
        CurrentUserFunction()
        AllAssurrance()

        // Listeners FedaPay supprimés car gérés via API
    })

    onBeforeUnmount(()=>{
        // Cleanup si nécessaire
    })

    const showModal = ()=>{
        addmodal.show()
    }

    const showCanvas = ()=>{
        filtercanvas.show()
    }
  </script>

  <style scoped>
  @import 'datatables.net-bs5';
    .ts-control{
        height: 38px !important;
    }

    .profils{
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 13px;
    }
    .code{
        display: flex;
        align-items: flex-end;
        justify-content: center;
        flex-direction: column;
    }
    .imgs{
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e1e1e1;
        border-radius: 50%;
    }
    .avatar-placeholder{
        width: 100%;
        height: 100%;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 35px;
        font-weight: bold;
    }
  </style>
