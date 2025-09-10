<template>
    <div class="content container-fluid">
        <div class="row">
            <div class="col-xl-3 col-sm-6 col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header m-0">
                            <span class="dash-widget-icon bg-1">
                                <i class="fas fa-dollar-sign"></i>
                            </span>
                            <div class="dash-count">
                                <div class="dash-title">Total Encaissé</div>
                                <div class="dash-counts">
                                    <p v-if="MontantRecus > 0">{{MontantRecus}} FCFA</p>
                                    <p v-else>0 FCFA</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header m-0">
                            <span class="dash-widget-icon bg-2">
                                <i class="fas fa-users"></i>
                            </span>
                            <div class="dash-count">
                                <div class="dash-title">Clients</div>
                                <div class="dash-counts">
                                    <p>{{allClient.length}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header m-0">
                            <span class="dash-widget-icon bg-3">
                                <i class="fas fa-shield"></i>
                            </span>
                            <div class="dash-count">
                                <div class="dash-title">Assurance Validé </div>
                                <div class="dash-counts">
                                    <p>{{AssuranceValider}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dash-widget-header m-0">
                            <span class="dash-widget-icon bg-4">
                                <i class="far fa-user"></i>
                            </span>
                            <div class="dash-count">
                                <div class="dash-title">Utilisateur</div>
                                <div class="dash-counts">
                                    <p>{{ allusers.length }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Analyse des données</h5>

                            <div class="dropdown main" v-if="currentUser.role === 'administrateur' || currentUser.role === 'superadmin'">
                                <select v-model="userId" class="form-select" @input="AllAssurrance">
                                    <option value="">Afficher Tous</option>
                                    <option v-for="(com,index) in allcomm" :key="index" :value="com.id">{{ com.nom }} {{com.prenom}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between flex-wrap flex-md-nowrap">
                            <div class="w-md-100 d-flex align-items-center mb-3 flex-wrap flex-md-nowrap">
                                <div>
                                    <span>Total Encaissé</span>
                                    <p style="font-size: 15px;" class="fw-bold text-primary me-5" v-if="data.difference > 0" >{{ data.difference }} FCFA</p>
                                    <p style="font-size: 15px;" class="fw-bold text-primary me-5" v-else>0 FCFA</p>
                                </div>
                                <div>
                                    <span>Total Reçus</span>
                                    <p style="font-size: 15px;" class="fw-bold text-success me-5">{{ data.totalRecu }} FCFA</p>
                                </div>
                                <div>
                                    <span>Total à Venir</span>
                                    <p style="font-size: 15px;" class="fw-bold text-danger me-5">{{ data.totalAttente }} FCFA</p>
                                </div>
                                <div>
                                    <span>Total Valider</span>
                                    <p style="font-size: 15px;" class="fw-bold text-dark me-5">{{ data.totalValider }} FCFA</p>
                                </div>
                            </div>
                        </div>

                        <apexchart type="bar" height="350" :options="chartOptions" :series="series"></apexchart>
                    </div>
                </div>
            </div>
            <!-- <div class="col-xl-5 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Invoice Analytics</h5>

                            <div class="dropdown main">
                                <button class="btn btn-white btn-sm dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    Monthly
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Yearly</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="invoice_chart"></div>
                        <apexchart type="donut" height="400" :options="donutAreaCharts.donutchart" :series="donutAreaCharts.series"></apexchart>
                        <div class="text-center text-muted">
                            <div class="row">
                                <div class="col-4">
                                    <div class="mt-4">
                                        <p class="mb-2 text-truncate"><i class="fas fa-circle text-primary me-1"></i> Invoiced</p>
                                        <h5>$2,132</h5>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mt-4">
                                        <p class="mb-2 text-truncate"><i class="fas fa-circle text-success me-1"></i> Received</p>
                                        <h5>$1,763</h5>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mt-4">
                                        <p class="mb-2 text-truncate"><i class="fas fa-circle text-danger me-1"></i> Pending</p>
                                        <h5>$973</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card mb-0">
                    <div class="card-header">
                        <div class="row align-center">
                            <div class="col">
                                <h5 class="card-title">Paiement Récents</h5>
                            </div>
                            <div class="col-auto">
                                <router-link to="/paiement" class="btn-right btn btn-sm btn-outline-primary">
                                    Tous voir
                                </router-link>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">


                        <div class="table-responsive">

                            <table class="table table-stripped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Client</th>
                                        <th>Montant payé</th>
                                        <th>Date paiement</th>
                                        <th>Méthode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(paie,index) in allPaiement" :key="index">
                                        <td>
                                            <h2 class="table-avatar">
                                                <a>{{ paie.assurance.client.nom }} {{ paie.assurance.client.prenom }}</a>
                                            </h2>
                                        </td>
                                        <td>{{ paie.montant }} FCFA</td>
                                        <td>{{ formatDate(paie.created_at) }}</td>
                                        <td><span class="badge bg-success-light">{{ paie.method_paiement }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { computed, onMounted, ref, watchEffect } from 'vue';
    import { scolAreaChart, donutAreaCharts } from '../constants/data.js'
    import axiosInstance from '../../plugin';
    import { isAuthenticated } from '../../router.js';
    import dayjs from "dayjs";
    import "dayjs/locale/fr";
import { colors } from 'timeline/build/constants.js';

    dayjs.locale("fr");
    const anneeEnCours = dayjs().year();

    const allEpargne = ref(0)
    const currentUser = ref([])
    const allClient = ref([])
    const allassurance = ref([])
    const allPaiement = ref([])
    const allusers = ref([])
    const allcomm = ref([])
    const userId = ref("")
    const allPaiements = ref([])

    const data = ref({
        difference:"",
        totalRecu:"",
        totalValider:"",
        totalAttente:"",
        moisData: []
    })

    const moisLabels = ref([]);
    const montantValues = ref([]);
    const montantValideValues = ref([]);

    const chartOptions = ref({
        chart: {
            type: "bar",
            height: 350
        },
        title: {
            text: "Total reçus et Validé par mois",
            align: "center"
        },
        xaxis: {
            categories: moisLabels.value, // Les mois
        },
        colors:['#22cc62',"#212529"]
    });
    const series = ref([
        {
            name: "Total reçu",
            type: "column",
            data: montantValues.value // Les montants
        },
        {
            name: "Total validé",
            data: montantValideValues.value
        }
    ]);

    watchEffect(() => {
        chartOptions.value = {
            ...chartOptions.value, // Copie l'ancien objet pour déclencher la réactivité
            xaxis: {
                categories: [...moisLabels.value]
            }
        };

        series.value = [
            {
                name: "Total reçu",
                data: [...montantValues.value]
            },
            {
                name: "Total valider",
                data: [...montantValideValues.value]
            }
        ];
    });

    const CurrentUserFunction = async ()=>{
        currentUser.value = await isAuthenticated()
    }


    //Liste des assurance
    const AllAssurrance = async()=>{
        const resassur = await axiosInstance.get('/allassurance',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })

        const respaie = await axiosInstance.get('/allpaiement',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })

        if (resassur.status === 200 && respaie.status === 200) {

            currentUser.value = await isAuthenticated()

            if (currentUser.value && currentUser.value.role === "administrateur") {
                allassurance.value = resassur.data.Assurance
                allPaiement.value = respaie.data.Paiement
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                const assurances = resassur.data.Assurance
                allassurance.value = assurances.filter(item=> item.user.id === currentUser.value.id)

                const paiement = respaie.data.Paiement
                allPaiement.value = paiement.filter(item=> item.user.id === currentUser.value.id)
            }



            if (userId.value === "") {

                data.value.moisData = []; // Réinitialiser

                const totalRecu = allPaiement.value.reduce((sum,paiement)=> sum + parseFloat(paiement.montant),0)
                const totalValider = allassurance.value.filter(valid => valid.status === "valider").reduce((sum, assurance) => sum + parseFloat(assurance.montant), 0);
                data.value.difference = totalRecu - totalValider

                data.value.totalAttente = allassurance.value.reduce((total,assurance)=>{
                    const attente = assurance.epargnes.filter(epg => epg.statuts === "en Attente").reduce((sum,epg)=> sum + parseFloat(epg.montant),0)
                   return total + attente
                },0)

                const moisActuelle = new Date().getMonth()
                const anneeActuell = new Date().getFullYear()

                data.value.totalRecu = allPaiement.value.filter(item => new Date(item.created_at).getFullYear() === anneeActuell && new Date(item.created_at).getMonth() === moisActuelle ).reduce((sum,paiement)=> sum + parseFloat(paiement.montant),0)

                data.value.totalValider = allassurance.value.filter(valid => valid.status === "valider" && (new Date(valid.created_at).getFullYear() === anneeActuell && new Date(valid.created_at).getMonth() === moisActuelle)).reduce((sum, assurance) => sum + parseFloat(assurance.montant), 0);



                allPaiement.value.filter(item => dayjs(item.created_at).year() === anneeEnCours).forEach((item) => {
                    const mois = dayjs(item.created_at).format("MMM");
                    const montant = parseFloat(item.montant);

                    // Vérifier si le mois est déjà présent dans le tableau
                    const index = data.value.moisData.findIndex(entry => entry.mois === mois);

                    if (index === -1) {
                        // Ajouter un nouvel objet avec 0 pour les assurances
                        data.value.moisData.push({ mois, montantRecu: montant, montantValide: 0 });
                    } else {
                        // Ajouter au montant reçu existant
                        data.value.moisData[index].montantRecu += montant;
                    }
                });

                // Traiter les assurances validées de l'année en cours
                allassurance.value.filter(valid => valid.status === "valider" && dayjs(valid.created_at).year() === anneeEnCours).forEach((item) => {
                    const mois = dayjs(item.created_at).format("MMM");
                    const montant = parseFloat(item.montant);

                    // Vérifier si le mois est déjà présent dans le tableau
                    const index = data.value.moisData.findIndex(entry => entry.mois === mois);

                    if (index === -1) {
                        // Ajouter un nouvel objet avec 0 pour les paiements
                        data.value.moisData.push({ mois, montantRecu: 0, montantValide: montant });
                    } else {
                        // Ajouter au montant validé existant
                        data.value.moisData[index].montantValide += montant;
                    }
                });

                // Trier les mois dans l'ordre chronologique
                const moisOrdre = ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin", "Juil", "Aoû", "Sep", "Oct", "Nov", "Déc"];
                data.value.moisData.sort((a, b) => moisOrdre.indexOf(a.mois) - moisOrdre.indexOf(b.mois));


                // Mettre à jour les labels et les valeurs du graphique
                moisLabels.value = data.value.moisData.map(entry => entry.mois);
                montantValues.value = data.value.moisData.map(entry => entry.montantRecu);
                montantValideValues.value = data.value.moisData.map(entry => entry.montantValide);



            }else{

                data.value.moisData = []; // Réinitialiser

                const totalRecu = allPaiement.value.filter(paie => paie.user_id === userId.value).reduce((sum,paiement)=> sum + parseFloat(paiement.montant),0)
                const totalValider = allassurance.value.filter(valid => valid.status === "valider" && valid.user_id === userId.value).reduce((sum, assurance) => sum + parseFloat(assurance.montant), 0);
                data.value.difference = totalRecu - totalValider

                data.value.totalAttente = allassurance.value.filter(item => item.user_id === userId.value).reduce((total,assurance)=>{
                    const attente = assurance.epargnes.filter(epg => epg.statuts === "en Attente").reduce((sum,epg)=> sum + parseFloat(epg.montant),0)
                   return total + attente
                },0)

                const moisActuelle = new Date().getMonth()
                const anneeActuell = new Date().getFullYear()

                data.value.totalRecu = allPaiement.value.filter(item => new Date(item.created_at).getFullYear() === anneeActuell && new Date(item.created_at).getMonth() === moisActuelle && item.user_id === userId.value ).reduce((sum,paiement)=> sum + parseFloat(paiement.montant),0)

                data.value.totalValider = allassurance.value.filter(valid => valid.status === "valider" && (new Date(valid.created_at).getFullYear() === anneeActuell && new Date(valid.created_at).getMonth() === moisActuelle) && valid.user_id === userId.value ).reduce((sum, assurance) => sum + parseFloat(assurance.montant), 0);

                allPaiement.value.filter(item => dayjs(item.created_at).year() === anneeEnCours && item.user_id === userId.value).forEach((item) => {
                    const mois = dayjs(item.created_at).format("MMM");
                    const montant = parseFloat(item.montant);

                    // Vérifier si le mois est déjà présent dans le tableau
                    const index = data.value.moisData.findIndex(entry => entry.mois === mois);

                    if (index === -1) {
                        // Ajouter un nouvel objet avec 0 pour les assurances
                        data.value.moisData.push({ mois, montantRecu: montant, montantValide: 0 });
                    } else {
                        // Ajouter au montant reçu existant
                        data.value.moisData[index].montantRecu += montant;
                    }
                });

                // Traiter les assurances validées de l'année en cours
                allassurance.value.filter(valid => valid.status === "valider" && dayjs(valid.created_at).year() === anneeEnCours && valid.user_id === userId.value ).forEach((item) => {
                    const mois = dayjs(item.created_at).format("MMM");
                    const montant = parseFloat(item.montant);

                    // Vérifier si le mois est déjà présent dans le tableau
                    const index = data.value.moisData.findIndex(entry => entry.mois === mois);

                    if (index === -1) {
                        // Ajouter un nouvel objet avec 0 pour les paiements
                        data.value.moisData.push({ mois, montantRecu: 0, montantValide: montant });
                    } else {
                        // Ajouter au montant validé existant
                        data.value.moisData[index].montantValide += montant;
                    }
                });

                // Trier les mois dans l'ordre chronologique
                const moisOrdre = ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin", "Juil", "Aoû", "Sep", "Oct", "Nov", "Déc"];
                data.value.moisData.sort((a, b) => moisOrdre.indexOf(a.mois) - moisOrdre.indexOf(b.mois));


                // Mettre à jour les labels et les valeurs du graphique
                moisLabels.value = data.value.moisData.map(entry => entry.mois);
                montantValues.value = data.value.moisData.map(entry => entry.montantRecu);
                montantValideValues.value = data.value.moisData.map(entry => entry.montantValide);

            }

        }
    }




    const MontantRecus = computed(()=>{

        // Calcul totalReçu (Somme des montants des épargnes avec statut "Payé")
        const totalRecu = allPaiement.value.reduce((sum,paiement)=> sum + parseFloat(paiement.montant),0)

        // Calcul totalValider (Montants des assurances validées)
        const totalValider = allassurance.value.filter(valid => valid.status === "valider").reduce((sum, assurance) => sum + parseFloat(assurance.montant), 0);


        const difference = totalRecu - totalValider

        return difference

    })

    const AssuranceValider = computed(()=>{
        const TotalValider = allassurance.value.filter(valid => valid.status === "valider" && new Date(valid.created_at).getFullYear() === new Date().getFullYear())
        return TotalValider.length
    })



    //Liste des client dans le select
    const AllClientFunction = async ()=>{
        const res = await axiosInstance.get('/allclient',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            currentUser.value = await isAuthenticated()

            if (currentUser.value && currentUser.value.role === "administrateur"){
                allClient.value = res.data.Client
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                const clients = res.data.Client
                allClient.value = clients.filter(item => item.user.id === currentUser.value.id)
            }

        }
    }

    const AllUsersFunction = async ()=>{
        const res = await axiosInstance.get('/alluser',{
            headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
        })
        if (res.status === 200) {
            allusers.value = res.data.user
            const comm = res.data.user
            allcomm.value = comm.filter(item => item.role === "commerciale")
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






    onMounted(()=>{
        CurrentUserFunction()
        AllAssurrance()
        AllClientFunction()
        AllUsersFunction()
    })

</script>

<style>

</style>
