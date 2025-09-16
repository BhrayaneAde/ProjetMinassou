<template>
    <div class="content container-fluid">
        <!-- Statistiques principales -->
        <div class="row mb-4">
            <div class="col-xl-3 col-sm-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-primary bg-gradient rounded-3">
                                    <i class="fas fa-wallet text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Total Encaissé</h6>
                                <h4 class="mb-0 text-primary fw-bold">{{ formatCurrency(dashboardStats.total_paiements || 0) }}</h4>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> Paiements confirmés</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-info bg-gradient rounded-3">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Clients Actifs</h6>
                                <h4 class="mb-0 text-info fw-bold">{{allClient.length}}</h4>
                                <small class="text-muted">Clients enregistrés</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-success bg-gradient rounded-3">
                                    <i class="fas fa-shield-alt text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Assurances Validées</h6>
                                <h4 class="mb-0 text-success fw-bold">{{AssuranceValider}}</h4>
                                <small class="text-muted">Cette année</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-lg bg-warning bg-gradient rounded-3">
                                    <i class="fas fa-user-tie text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Utilisateurs</h6>
                                <h4 class="mb-0 text-warning fw-bold">{{ allusers.length }}</h4>
                                <small class="text-muted">Agents actifs</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistiques des paiements par méthode -->
        <div class="row mb-4">
            <div class="col-xl-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title mb-0"><i class="fas fa-mobile-alt text-primary me-2"></i>Paiements Mobile Money</h5>
                            <span class="badge bg-primary-light text-primary px-3 py-2">{{ dashboardStats.paiements_momo?.count || 0 }} transactions</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h3 class="text-primary mb-1 fw-bold">{{ formatCurrency(dashboardStats.paiements_momo?.total || 0) }}</h3>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" :style="{width: momoPercentage + '%'}"></div>
                                </div>
                                <small class="text-muted mt-1">{{ momoPercentage }}% du total</small>
                            </div>
                            <div class="ms-3">
                                <div class="avatar avatar-md bg-primary bg-gradient rounded-circle">
                                    <i class="fas fa-mobile-alt text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title mb-0"><i class="fas fa-money-bill-wave text-success me-2"></i>Paiements Cash</h5>
                            <span class="badge bg-success-light text-success px-3 py-2">{{ dashboardStats.paiements_cash?.count || 0 }} transactions</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h3 class="text-success mb-1 fw-bold">{{ formatCurrency(dashboardStats.paiements_cash?.total || 0) }}</h3>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" :style="{width: cashPercentage + '%'}"></div>
                                </div>
                                <small class="text-muted mt-1">{{ cashPercentage }}% du total</small>
                            </div>
                            <div class="ms-3">
                                <div class="avatar avatar-md bg-success bg-gradient rounded-circle">
                                    <i class="fas fa-money-bill-wave text-white"></i>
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
                        <!-- Indicateurs financiers -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <i class="fas fa-chart-line text-primary fs-4 mb-2"></i>
                                    <h6 class="text-muted mb-1">Chiffre d'Affaires</h6>
                                    <h5 class="text-primary mb-0 fw-bold">{{ formatCurrency(dashboardStats.montant_total_assurances || data.difference || MontantRecus || 0) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <i class="fas fa-coins text-success fs-4 mb-2"></i>
                                    <h6 class="text-muted mb-1">Encaissé</h6>
                                    <h5 class="text-success mb-0 fw-bold">{{ formatCurrency(dashboardStats.total_paiements || data.totalRecu || 0) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <i class="fas fa-hourglass-half text-warning fs-4 mb-2"></i>
                                    <h6 class="text-muted mb-1">En Attente</h6>
                                    <h5 class="text-warning mb-0 fw-bold">{{ formatCurrency(dashboardStats.montant_restant_total || data.totalAttente || 0) }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <i class="fas fa-percentage text-info fs-4 mb-2"></i>
                                    <h6 class="text-muted mb-1">Taux de Recouvrement</h6>
                                    <h5 class="text-info mb-0 fw-bold">{{ recoveryRate || calculateRecoveryRate() }}%</h5>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recherche avancée -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="card-title"><i class="fas fa-search me-2"></i>Recherche Avancée</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            <input type="number" v-model="searchMontant" class="form-control" placeholder="Montant exact">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <button @click="searchByMontant" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-2"></i>Rechercher
                                        </button>
                                    </div>
                                    <div class="col-md-3">
                                        <button @click="clearSearch" class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-times me-2"></i>Effacer
                                        </button>
                                    </div>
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
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="border-0"><i class="fas fa-user me-2"></i>Client</th>
                                        <th class="border-0"><i class="fas fa-money-bill me-2"></i>Montant</th>
                                        <th class="border-0"><i class="fas fa-calendar me-2"></i>Date</th>
                                        <th class="border-0"><i class="fas fa-credit-card me-2"></i>Méthode</th>
                                        <th class="border-0"><i class="fas fa-phone me-2"></i>Téléphone</th>
                                        <th class="border-0"><i class="fas fa-user-tie me-2"></i>Agent</th>
                                        <th class="border-0 text-center"><i class="fas fa-cogs me-2"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(paie,index) in displayedPaiements" :key="index" class="border-bottom">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-light rounded-circle me-3">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ paie.assurance?.client?.nom }} {{ paie.assurance?.client?.prenom }}</h6>
                                                    <small class="text-muted">{{ paie.assurance?.code || 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">{{ formatCurrency(paie.montant) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ formatDate(paie.created_at) }}</span>
                                        </td>
                                        <td>
                                            <span v-if="paie.method_paiement === 'momo'" class="badge bg-primary-light text-primary px-3 py-2">
                                                <i class="fas fa-mobile-alt me-1"></i>MoMo
                                            </span>
                                            <span v-else class="badge bg-success-light text-success px-3 py-2">
                                                <i class="fas fa-money-bill me-1"></i>Cash
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ paie.phone || paie.assurance?.client?.telephone || 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ paie.user?.name || 'N/A' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button @click="viewPaiementDetails(paie.id)" class="btn btn-sm btn-outline-primary rounded-pill">
                                                <i class="fas fa-eye me-1"></i>Détails
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Résultats de recherche -->
                        <div v-if="searchResults.length > 0" class="mt-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-search-dollar me-2"></i>
                                        Résultats pour {{ formatCurrency(searchedMontant) }} 
                                        <span class="badge bg-white text-primary ms-2">{{ searchResults.length }} résultat(s)</span>
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Client</th>
                                                    <th>Montant</th>
                                                    <th>Méthode</th>
                                                    <th>Date</th>
                                                    <th>Agent</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="result in searchResults" :key="result.id">
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                                                <i class="fas fa-user text-muted"></i>
                                                            </div>
                                                            <span class="fw-medium">{{ result.client }}</span>
                                                        </div>
                                                    </td>
                                                    <td><span class="fw-bold text-success">{{ formatCurrency(result.montant) }}</span></td>
                                                    <td>
                                                        <span v-if="result.method_paiement === 'momo'" class="badge bg-primary-light text-primary">
                                                            <i class="fas fa-mobile-alt me-1"></i>MoMo
                                                        </span>
                                                        <span v-else class="badge bg-success-light text-success">
                                                            <i class="fas fa-money-bill me-1"></i>Cash
                                                        </span>
                                                    </td>
                                                    <td><span class="text-muted">{{ formatDate(result.date) }}</span></td>
                                                    <td><span class="text-muted">{{ result.agent }}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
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
    const dashboardStats = ref({})
    const searchMontant = ref('')
    const searchedMontant = ref('')
    const searchResults = ref([])
    const displayedPaiements = computed(() => 
        allPaiement.value
            .filter(p => p.status === 'completed')
            .slice(0, 10)
    )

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
    
    const loadDashboardStats = async () => {
        try {
            const res = await axiosInstance.get('/dashboard/stats', {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {
                dashboardStats.value = res.data
                console.log('Dashboard stats loaded:', res.data)
            }
        } catch (error) {
            console.error('Erreur lors du chargement des stats:', error)
            // Fallback: utiliser les données locales si l'API échoue
            dashboardStats.value = {
                total_paiements: allPaiement.value.reduce((sum, p) => sum + parseFloat(p.montant || 0), 0),
                montant_total_assurances: allassurance.value.reduce((sum, a) => sum + parseFloat(a.montant || 0), 0),
                montant_restant_total: data.value.totalAttente || 0
            }
        }
    }
    
    const searchByMontant = async () => {
        if (!searchMontant.value) return
        
        try {
            const res = await axiosInstance.get(`/dashboard/search-paiements?montant=${searchMontant.value}`, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {
                searchResults.value = res.data.paiements
                searchedMontant.value = res.data.montant_recherche
            }
        } catch (error) {
            console.error('Erreur lors de la recherche:', error)
            searchResults.value = []
        }
    }
    
    const viewPaiementDetails = async (paiementId) => {
        try {
            const res = await axiosInstance.get(`/dashboard/paiement/${paiementId}`, {
                headers: {
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            })
            if (res.status === 200) {
                const details = res.data.paiement
                alert(`Détails du paiement:\n\nClient: ${details.client.nom} ${details.client.prenom}\nMontant: ${details.montant} FCFA\nMéthode: ${details.method_paiement}\nTéléphone: ${details.phone || 'N/A'}\nAgent: ${details.agent}\nDate: ${formatDate(details.date_paiement)}`)
            }
        } catch (error) {
            console.error('Erreur lors du chargement des détails:', error)
        }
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
                // Filtrer pour ne garder que les paiements completed
                allPaiement.value = respaie.data.Paiement.filter(p => p.status === 'completed')
            }else if(currentUser.value && currentUser.value.role === "commerciale"){
                const assurances = resassur.data.Assurance
                allassurance.value = assurances.filter(item=> item.user.id === currentUser.value.id)

                const paiement = respaie.data.Paiement
                // Filtrer pour ne garder que les paiements completed du commercial
                allPaiement.value = paiement.filter(item=> item.user.id === currentUser.value.id && item.status === 'completed')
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
    
    const formatCurrency = (amount) => {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount) + ' FCFA';
    };
    
    const momoPercentage = computed(() => {
        const total = dashboardStats.value.total_paiements || 0;
        const momo = dashboardStats.value.paiements_momo?.total || 0;
        return total > 0 ? Math.round((momo / total) * 100) : 0;
    });
    
    const cashPercentage = computed(() => {
        const total = dashboardStats.value.total_paiements || 0;
        const cash = dashboardStats.value.paiements_cash?.total || 0;
        return total > 0 ? Math.round((cash / total) * 100) : 0;
    });
    
    const recoveryRate = computed(() => {
        const total = dashboardStats.value.montant_total_assurances || 0;
        const paid = dashboardStats.value.total_paiements || 0;
        return total > 0 ? Math.round((paid / total) * 100) : 0;
    });
    
    const clearSearch = () => {
        searchMontant.value = '';
        searchResults.value = [];
        searchedMontant.value = '';
    };
    
    const calculateRecoveryRate = () => {
        const totalAssurances = allassurance.value.reduce((sum, assurance) => sum + parseFloat(assurance.montant || 0), 0);
        const totalPaid = allPaiement.value.reduce((sum, paiement) => sum + parseFloat(paiement.montant || 0), 0);
        return totalAssurances > 0 ? Math.round((totalPaid / totalAssurances) * 100) : 0;
    };






    onMounted(async ()=>{
        await CurrentUserFunction()
        await AllAssurrance()
        await AllClientFunction()
        await AllUsersFunction()
        // Charger les stats après que toutes les données soient disponibles
        setTimeout(() => {
            loadDashboardStats()
        }, 1000)
    })

</script>

<style>

</style>
