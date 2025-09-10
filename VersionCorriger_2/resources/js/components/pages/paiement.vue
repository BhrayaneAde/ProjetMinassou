    // Handle return/cancel from FedaPay via query param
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
                AllPaiement();
            } else if (status === 'cancelled') {
                Swal.fire({
                    title: 'Paiement annulé',
                    text: 'Vous avez annulé le paiement.',
                    icon: 'info',
                    timer: 2500
                });
            }
            // Clean the query params
            router.replace({ path: '/paiement' });
        }
    });
<template>
    <div class="content container-fluid">
          <!-- Page Header -->
          <div class="page-header">
              <div class="content-page-header">
                  <h5>Historique des paiements</h5>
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
                              <button class="btn btn-primary" @click="showModal"><i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Créer un paiement</button>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- /Page Header -->


          <div class="row ">
              <div class="col-sm-12">
                <div class="card-table p-2 bg-white" style="border-radius: 10px; overflow-y: scroll;">
                      <div class="card-body">
                          <div class="table">

                            <div class="loader" v-if="isLoaderDatas" style="width: 100%;height: 400px; display: flex; align-items: center; justify-content: center;">
                                <div class="spinner-border text-primary" style="width: 100px; height: 100px;" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>

                              <DataTable v-else :data="allPaiement" :columns="columns" class="table table-center table-hover datatable mt-4" :options="{responsive: true,autoWidth:false,language:{search:'Recherche :',zeroRecords:'Aucun paiement enrégisté',info:'Affichage de _START_ a _END_ sur _TOTAL_ entrées',lengthMenu: ' _MENU_ entrées par page'}, buttons:buttonsTable}">
                                  <thead class="thead-light">
                                      <tr>
                                          <th>Nom complet</th>
                                          <th>Mode de Paiement</th>
                                          <th>Montant Payer </th>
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
        <div class="modal fade" id="add_paiement" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myLargeModalLabel">Créer un paiement</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Client</label>
                                    <select ref="selectElement" :class="isEmpty.assurance_id ? '' : ''" v-model="data.assurance_id">
                                        <option value="">Selectionnez un client</option>
                                        <option v-for="(asr,index) in allassurance" :key="index" :value="asr.id">{{ asr.client.nom }} {{ asr.client.prenom }}</option>
                                    </select>
                                    <div v-if="isEmpty.assurance_id" class="text-danger">
                                        {{ msgInput.assurance_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Mode de paiement</label>
                                    <select class="form-select rounded-0" :class="isEmpty.method_paiement ? 'is-invalid' : ''" v-model="data.method_paiement">
                                        <option value="">Selectionnez un mode de paiement</option>
                                        <option value="cash">Cash</option>
                                        <option value="momo">Via Mobile Money</option>
                                    </select>
                                    <div v-if="isEmpty.method_paiement" class="invalid-feedback">
                                        {{ msgInput.method_paiement }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3" v-if="data.method_paiement === 'momo'">
                                <div class="form-group">
                                    <label for="">Quel Numéros de téléphone ?</label>
                                    <select :class="isEmpty.select_phone ? 'is-invalid' : ''" class="form-select rounded-0" v-model="data.select_phone">
                                        <option value="">Selectionnez une option</option>
                                        <option value="myphone">Mon numéro de téléphone</option>
                                        <option value="other">Utilisé un autre numéro</option>
                                    </select>
                                    <div v-if="isEmpty.select_phone" class="invalid-feedback">
                                        {{ msgInput.select_phone }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3" v-if="data.select_phone === 'other'">
                                <div class="form-group">
                                    <label for="">Téléphone</label>
                                    <input :class="isEmpty.phone ? 'is-invalid' : ''" type="tel" inputmode="numeric" pattern="[0-9]*" class="form-control rounded-0" v-model="data.phone" placeholder="Ex: 01234567">
                                    <div v-if="isEmpty.phone" class="invalid-feedback">
                                        {{ msgInput.phone }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="">Montant</label>
                                    <div class="input-group">
                                        <input :class="isEmpty.montant ? 'is-invalid' : ''" type="number" min="0" v-model="data.montant" class="form-control rounded-0">
                                        <span class=" input-group-text rounded-0">FCFA</span>
                                        <div v-if="isEmpty.montant" class="invalid-feedback">
                                            {{ msgInput.montant }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12" v-if="isLoaderData" style="display: flex; align-items: center; justify-content: center; height: 200px;">
                                <div class="spinner-border text-primary" style="width: 90px; height: 90px;" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>

                            <div v-else class="col-lg-12 mt-3" v-if="data.assurance_id !== ''">
                                <h4 class="mb-3">Epargne du client</h4>
                                <span>Reste à payer : {{ getassurance.restPaye }} FCFA</span>
                                <div class="card-table">
                                    <div class="card-body">
                                        <table  class="table table-center table-hover mt-3 mb-3">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Sélection</th>
                                                    <th>Date de paiement</th>
                                                    <th>Montant</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(epg,index) in getassurance.epargnes" :key="index">
                                                    <td>
                                                        <input type="radio" name="epargneRadio" :value="epg.id" v-model="selectedEpargneId" :disabled="epg.statuts !== 'en Attente'" />
                                                    </td>
                                                    <td>{{formatDate(epg.date_paiement)}}</td>
                                                    <td>{{ epg.montant }} FCFA</td>
                                                    <td> <span v-if="epg.statuts === 'en Attente'" class="badge bg-warning">En Attente</span> <span v-else-if="epg.statuts === 'non Payé'" class="badge bg-danger">non Payé</span> <span v-else class="badge bg-success">Payé</span> </td>
                                                </tr>
                                            </tbody>
                                        </table>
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
                        <button v-else type="button" @click="AddPaiementFunction" class="btn btn-primary">Enrégistrer</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

      </div>
  </template>

  <script setup>

    import { nextTick, onMounted, ref, watch, onBeforeUnmount } from 'vue';
    import { useRoute, useRouter } from 'vue-router';
    import TomSelect from 'tom-select'
    import 'tom-select/dist/css/tom-select.css'
    import { isAuthenticated } from '../../router';
    import axiosInstance from '../../plugin';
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

    const selectElement = ref(null)
    let tomSelectInstance = null

    const currentUser = ref({})
    const data = ref({
        assurance_id:"",
        method_paiement:"",
        select_phone:"",
        phone:"",
        montant:"",
        user_id:"",
    })
    const selectedEpargneId = ref("")
    const isEmpty = ref({})
    const msgInput = ref({})
    const isLoader = ref(false)
    const isLoaderData = ref(false)
    const isLoaderDatas = ref(false)
    const allassurance = ref([])
    const getassurance = ref({})
    const allPaiement = ref([])

    //Liste des assurance
    const AllAssurrance = async()=>{
        const res = await axiosInstance.get('/allassurance',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })

        if (res.status === 200) {

            currentUser.value = await isAuthenticated()

            if (currentUser.value && (currentUser.value.role === "administrateur" || currentUser.value.role === "superadmin")) {
                const assurances = res.data.Assurance
                allassurance.value = assurances.filter(item=> item.status === "enCours")
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                const assurances = res.data.Assurance
                allassurance.value = assurances.filter(item=> item.user.id === currentUser.value.id &&  item.status === "enCours")
            }

        }
    }

    const GetAssurance = async ()=>{
        if (data.value.assurance_id !== "") {
            try {
                isLoaderData.value = true
                const res = await axiosInstance.get('/showassurance/'+data.value.assurance_id,{
                    headers: {
                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                    },
                })
                if (res.status === 200) {
                    isLoaderData.value = false
                    getassurance.value = res.data.Assurance

                    const moisRestant = getassurance.value.epargnes.filter(item => item.statuts === "en Attente")
                    getassurance.value.restPaye = moisRestant.reduce((total,item)=> total + parseFloat(item.montant), 0)
                }
            } catch (error) {
                console.log(error)
            }
        }
    }

    //table DataTable
    const columns = ref([

        {
            title: 'Nom complet',
            data: null,
            render: (data, type, row) => {
                // Vérifier si l'utilisateur a une image
                let userImage = row.assurance.client.photo
                    ? `<img class="avatar-img rounded-circle" src="${row.assurance.client.photo}" alt="User Image">`
                    : `<div class="avatar-placeholder" style="background-color: ${row.assurance.client.bgcolor}; border-radius:50%; width:40px; height:40px; color:#fff; display:flex; justify-content:center; align-items:center;">
                            ${row.assurance.client.nom.charAt(0).toUpperCase()}${row.assurance.client.prenom.charAt(0).toUpperCase()}
                    </div>`;

                return `
                    <h2 class="table-avatar">
                        <a href="#" class="avatar avatar-md me-2">${userImage}</a>
                        <a href="#">${row.assurance.client.nom} ${row.assurance.client.prenom} <span>${row.assurance.client.email}</span></a>
                    </h2>
                `;
            }
        },
        { title: 'Mode de Paiement', data: 'method_paiement' },
        {
            title: 'Montant Payé',
            data: 'montant',
            render: (data, type, row) =>{
                return `${row.montant} FCFA`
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
                                <a class="dropdown-item" onClick="deletePaiement(${row.id})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="far fa-trash-alt me-2"></i>Delete</a>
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

    const AllPaiement = async ()=>{
        isLoaderDatas.value = true
        const res = await axiosInstance.get('/allpaiement',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            currentUser.value = await isAuthenticated()
            if (currentUser.value && (currentUser.value.role === "administrateur" || currentUser.value.role === "superadmin")){
                isLoaderDatas.value = false
                allPaiement.value = res.data.Paiement
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                isLoaderDatas.value = false
                const paiement = res.data.Paiement
                allPaiement.value = paiement.filter(item=> item.user.id === currentUser.value.id)
            }

        }
    }

    const inputEmpty = ()=>{
        if (data.value.assurance_id === '') {
            isEmpty.value.assurance_id = true
            msgInput.value.assurance_id = 'Ce champs est vide'
        }else{
            isEmpty.value.assurance_id = false
            msgInput.value.assurance_id = ''
        }

        if (data.value.method_paiement === '') {
            isEmpty.value.method_paiement = true
            msgInput.value.method_paiement = 'Ce champs est vide'
        }else{
            isEmpty.value.method_paiement = false
            msgInput.value.method_paiement = ''
        }

        if (data.value.method_paiement === 'momo' && data.value.select_phone === "") {
            isEmpty.value.select_phone = true
            msgInput.value.select_phone = 'Ce champs est vide'
        }else{
            isEmpty.value.select_phone = false
            msgInput.value.select_phone = ''
        }

        if (data.value.select_phone === 'other' && data.value.phone === "") {
            isEmpty.value.phone = true
            msgInput.value.phone = 'Ce champs est vide'
        }else{
            isEmpty.value.phone = false
            msgInput.value.phone = ''
        }

        const montantNumber = Number(data.value.montant)
        if (data.value.montant === '' || isNaN(montantNumber)) {
            isEmpty.value.montant = true
            msgInput.value.montant = 'Veuillez saisir un montant valide'
        } else if (montantNumber < 100) {
            isEmpty.value.montant = true
            msgInput.value.montant = 'Le montant minimum est 100 FCFA'
        } else {
            isEmpty.value.montant = false
            msgInput.value.montant = ''
        }
    }

    const AddPaiementFunction = async ()=>{
        try {
            isLoader.value = true
            inputEmpty()
            const allEmpty = Object.values(isEmpty.value).every(value => value === false)

            if (allEmpty) {

                currentUser.value = await isAuthenticated()

                data.value.user_id = currentUser.value.id

                if (data.value.method_paiement === "cash") {
                    isLoader.value = true
                    const res = await axiosInstance.post('/createpaiement',{
                        ...data.value,
                        assurance_id: Number(data.value.assurance_id),
                        montant: Number(data.value.montant),
                        user_id: Number(currentUser.value.id)
                    },{
                        headers: {
                            Authorization: `Bearer ${localStorage.getItem("token")}`,
                        },
                    })
                    if (res.status === 200) {

                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            text: "Traitement en cours. Veuillez patienter...",
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading(); // Active le loader
                            }
                        });

                        const moisRestant = getassurance.value.epargnes.filter(item => item.statuts === "en Attente") //les mois en Attente
                        const total = moisRestant.reduce((total,item)=> total + parseFloat(item.montant), 0) //Reste à payer


                        const montantMensuel  = Math.floor(total / moisRestant.length) //Montant mensuelle à payer

                        const nombreEpargnes = Math.floor(parseFloat(data.value.montant) / montantMensuel) // Nombre de mois couvert par le paiement

                        const resteApresPaiement = parseFloat(data.value.montant) % montantMensuel // Reste de l'agent

                        const epargnesAPayer  = moisRestant.slice(0, nombreEpargnes) //Récupération des mois couverte

                        //Modification du status des mois couvert
                        const promises = epargnesAPayer.map(async (item)=>{
                            try {

                               const updateEpargne = await axiosInstance.put('/updateepargne/'+item.id,{statuts: "Payé"},{
                                    headers: {
                                        Authorization: `Bearer ${localStorage.getItem("token")}`,
                                    },
                                })

                                return updateEpargne.status === 200

                            } catch (error) {
                                console.log(error)
                            }
                        })
                        //Fin modification

                        // Gestion du reste de l'argent en le répartissant sur les mois suivants
                        if (resteApresPaiement > 0 && moisRestant.length >= nombreEpargnes){
                            const moisRestants = moisRestant.length - nombreEpargnes;
                            const reductionParMois = Math.floor(resteApresPaiement / moisRestants);

                            for (let i = nombreEpargnes; i < moisRestant.length; i++) {
                                const nouveauResteAPayer = montantMensuel - reductionParMois;

                                promises.push(
                                    axiosInstance.put('/updateepargne/' + moisRestant[i].id,
                                        { montant: nouveauResteAPayer },
                                        { headers: { Authorization: `Bearer ${localStorage.getItem("token")}` } }
                                    )
                                );
                            }
                        }

                        Promise.all(promises).then((result)=>{
                            if (result.every(success => success)){
                                isLoader.value = false
                                Swal.fire({
                                    position: "center",
                                    icon: "success",
                                    title: "Modification éffectuer avec succès",
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                                data.value = {
                                    assurance_id:"",
                                    method_paiement:"",
                                    select_phone:"",
                                    phone:"",
                                    montant:"",
                                    user_id:"",
                                }

                                addmodal.hide()
                                AllPaiement()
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

                    }
                }else if (data.value.select_phone === "myphone"){

                    await initiateFedaPayPayment({
                        assurance_id: Number(data.value.assurance_id),
                        method_paiement: data.value.method_paiement,
                        montant: Number(data.value.montant),
                        phone: String(getassurance.value.client.phone),
                        user_id: Number(currentUser.value.id),
                        epargne_id: selectedEpargneId.value ? Number(selectedEpargneId.value) : null
                    });

                }else{
                    await initiateFedaPayPayment({
                        assurance_id: Number(data.value.assurance_id),
                        method_paiement: data.value.method_paiement,
                        montant: Number(data.value.montant),
                        phone: String(data.value.phone),
                        user_id: Number(currentUser.value.id),
                        epargne_id: selectedEpargneId.value ? Number(selectedEpargneId.value) : null
                    });
                }
            }
        } catch (error) {
            console.log(error)
        }
    }

    // Fonction pour initier un paiement FedaPay
    const initiateFedaPayPayment = async (paymentData) => {
        try {
            isLoader.value = true;
            const returnUrl = `${window.location.origin}/#/paiement?payment_status=success`;
            const cancelUrl = `${window.location.origin}/#/paiement?payment_status=cancelled`;
            const res = await axiosInstance.post('/fedapay/initiate', { ...paymentData, return_url: returnUrl, cancel_url: cancelUrl }, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            if (res.data.success) {
                // Rediriger vers l'URL de paiement FedaPay (évite le blocage popup)
                window.location.href = res.data.payment_url;
                
                Swal.fire({
                    title: 'Paiement initié!',
                    text: 'Vous allez être redirigé vers FedaPay pour finaliser le paiement',
                    icon: 'success',
                    timer: 3000
                });

                // Réinitialiser le formulaire
                data.value = {
                    assurance_id:"",
                    method_paiement:"",
                    select_phone:"",
                    phone:"",
                    montant:"",
                    user_id:"",
                }
                addmodal.hide();
                AllPaiement();
                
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
            if (error?.response?.status === 422 && error.response.data) {
                const errors = error.response.data.errors || {};
                const messages = Object.values(errors).flat().join('\n') || (error.response.data.message || 'Validation échouée');
                Swal.fire({
                    title: 'Erreur de validation!',
                    text: messages,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: 'Erreur de connexion!',
                    text: 'Impossible de se connecter au service de paiement. Veuillez réessayer.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        } finally {
            isLoader.value = false;
        }
    }

    // Fonction pour vérifier le statut d'un paiement FedaPay
    const checkPaymentStatus = async (paiementId) => {
        try {
            const res = await axiosInstance.get(`/fedapay/status/${paiementId}`, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            if (res.data.success) {
                const status = res.data.status;
                let message = '';
                let icon = '';
                
                switch(status) {
                    case 'completed':
                        message = 'Paiement confirmé avec succès!';
                        icon = 'success';
                        break;
                    case 'failed':
                        message = 'Le paiement a échoué. Veuillez réessayer.';
                        icon = 'error';
                        break;
                    case 'canceled':
                        message = 'Le paiement a été annulé.';
                        icon = 'warning';
                        break;
                    default:
                        message = 'Paiement en cours de traitement...';
                        icon = 'info';
                }
                
                Swal.fire({
                    title: 'Statut du paiement',
                    text: message,
                    icon: icon
                });
                
                AllPaiement(); // Rafraîchir la liste
            }
        } catch (error) {
            console.error('Erreur vérification statut:', error);
            Swal.fire({
                title: 'Erreur!',
                text: 'Impossible de vérifier le statut du paiement',
                icon: 'error'
            });
        }
    }

    const successHandler = async (response) => {
        if (response){
            isLoader.value = true
            const res = await axiosInstance.post('/createpaiement',data.value,{
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    text: "Traitement en cours. Veuillez patienter...",
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading(); // Active le loader
                    }
                });

                const moisRestant = getassurance.value.epargnes.filter(item => item.statuts === "en Attente") //les mois en Attente
                const total = moisRestant.reduce((total,item)=> total + parseFloat(item.montant), 0) //Reste à payer


                const montantMensuel  = Math.floor(total / moisRestant.length) //Montant mensuelle à payer

                const nombreEpargnes = Math.floor(parseFloat(data.value.montant) / montantMensuel) // Nombre de mois couvert par le paiement

                const resteApresPaiement = parseFloat(data.value.montant) % montantMensuel // Reste de l'agent

                const epargnesAPayer  = moisRestant.slice(0, nombreEpargnes) //Récupération des mois couverte

                //Modification du status des mois couvert
                const promises = epargnesAPayer.map(async (item)=>{
                    try {

                        const updateEpargne = await axiosInstance.put('/updateepargne/'+item.id,{statuts: "Payé"},{
                            headers: {
                                Authorization: `Bearer ${localStorage.getItem("token")}`,
                            },
                        })

                        return updateEpargne.status === 200

                    } catch (error) {
                        console.log(error)
                    }
                })
                //Fin modification

                // Gestion du reste de l'argent en le répartissant sur les mois suivants
                if (resteApresPaiement > 0 && moisRestant.length >= nombreEpargnes){
                    const moisRestants = moisRestant.length - nombreEpargnes;
                    const reductionParMois = Math.floor(resteApresPaiement / moisRestants);

                    for (let i = nombreEpargnes; i < moisRestant.length; i++) {
                        const nouveauResteAPayer = montantMensuel - reductionParMois;

                        promises.push(
                            axiosInstance.put('/updateepargne/' + moisRestant[i].id,
                                { montant: nouveauResteAPayer },
                                { headers: { Authorization: `Bearer ${localStorage.getItem("token")}` } }
                            )
                        );
                    }
                }

                Promise.all(promises).then((result)=>{
                    if (result.every(success => success)){
                        isLoader.value = false
                        Swal.fire({
                            position: "center",
                            icon: "success",
                            title: "Modification éffectuer avec succès",
                            showConfirmButton: false,
                            timer: 1500
                        })
                        data.value = {
                            assurance_id:"",
                            method_paiement:"",
                            select_phone:"",
                            phone:"",
                            montant:"",
                            user_id:"",
                        }

                        addmodal.hide()
                        AllPaiement()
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

            }
        }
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

    const deletePaiement = async (id)=>{
        Swal.fire({
            title: "Voulez-vous supprimé ce paiement ?",
            text: "Vous ne pouvez plus revenir en arrière !",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#d33",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "Supprimer",
            cancelButtonText: "Fermer"
        }).then(async (result) => {
            if (result.isConfirmed) {
                const del = await axiosInstance.delete('/deletepaiement/' + id, {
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
                    AllPaiement()
                }
            }
        })
    }

    watch(
        ()=>data.value.assurance_id,
        (newVal)=>{
            if (newVal) {
                GetAssurance()
            }
        }
    )

    onMounted(()=>{
        const modalElement = document.getElementById('add_paiement')
        addmodal = new bootstrap.Modal(modalElement)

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
        window.deletePaiement = deletePaiement
        AllAssurrance()
        AllPaiement()

        // Listeners FedaPay supprimés car gérés via API

    })

    onBeforeUnmount(()=>{
        // Cleanup si nécessaire
    })

    const showModal = ()=>{
        addmodal.show()
    }

  </script>

  <style >
    @import 'datatables.net-bs5';
  </style>
