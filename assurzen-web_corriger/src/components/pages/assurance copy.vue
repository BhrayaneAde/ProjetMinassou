<template>
  <!-- Breadcrumb Area Start -->
  <div
    class="breadcrumb__area"
    style="background-image: url(assets/img/banner/breadcrumb.jpg)"
  >
    <div class="container">
      <div class="breadcrumb__area-content">
        <h2>Mon compte</h2>
        <span>
          <RouterLink to="/">
            <i class="fas fa-home"></i>
            Accueil
          </RouterLink>
          <i class="fas fa-chevron-right"></i>
          Assurance
        </span>
      </div>
    </div>
  </div>
  <!-- Breadcrumb Area End -->

  <div class="container py-5">
    <h2 class="mb-4">Mes Assurance</h2>

    <FedaPayButton
      :public-key="'pk_live_OuCzA5Fsrv1DXapjURtkLiex'"
      :transaction="transactionDetails"
      :on-close="handleClose"
      :on-callback="handleCallback"
    />

    <div class="heads mb-4">
      <div
        class="search"
        style="
          width: 100%;
          display: flex;
          align-items: center;
          justify-content: space-between;
        "
      >
        <div class="input-group" style="width: 30%">
          <input
            type="text"
            placeholder="Rechercher votre Matricule"
            v-model="searchImmatriculation"
            class="form-control"
          />
          <span class="input-group-text"><i class="fas fa-search"></i></span>
        </div>
        <button class="btn-one" @click="showModal">Créer une assurance</button>
      </div>
    </div>

    <div
      class="list"
      style="
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 15px;
      "
    >
      <div
        v-for="(assur, index) in filteredAssurance"
        :key="index"
        class="body p-3 bg-light"
        style="
          display: flex;
          align-items: center;
          justify-content: space-between;
          width: 100%;
          border-radius: 20px;
        "
      >
        <div class="info">
          <h4>{{ assur.immatricule }}</h4>
          <div class="sub">
            <span class="me-3"
              >Echéance : {{ formatDate(assur.echeance) }}</span
            >
            <span v-if="assur.status === 'enCours'" class="badge bg-warning"
              >En cours</span
            >
            <span v-if="assur.status === 'solder'" class="badge bg-success"
              >Solder</span
            >
            <span v-if="assur.status === 'valider'" class="badge bg-primary"
              >Valider</span
            >
          </div>
        </div>
        <i
          style="font-size: 20px; cursor: pointer"
          class="fas fa-eye"
          @click="HistoryFunction(assur.id)"
        ></i>
      </div>
    </div>
  </div>

  <!--  Modal content for the Large example -->
  <div
    class="modal fade"
    id="add_assurance"
    tabindex="-1"
    role="dialog"
    aria-labelledby="myLargeModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">
            Créer une Assurance
          </h4>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Catégorie</label>
                <select
                  :class="isEmpty.categorie_id ? 'is-invalid' : ''"
                  v-model="data.categorie_id"
                  class="form-select rounded-0"
                  style="height: 60px"
                >
                  <option value="">Selectionnez une catégorie</option>
                  <option
                    v-for="(cat, index) in allcategorie"
                    :key="index"
                    :value="cat.id"
                  >
                    {{ cat.name }}
                  </option>
                </select>
                <div v-if="isEmpty.categorie_id" class="invalid-feedback">
                  {{ msgInput.categorie_id }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Type de Client</label>
                <select
                  :class="isEmpty.type ? 'is-invalid' : ''"
                  v-model="data.type"
                  class="form-select rounded-0"
                  style="height: 60px"
                >
                  <option value="">Selectionnez un type</option>
                  <option value="administratif">Administratif</option>
                  <option value="commerçant">Commerçant</option>
                </select>
                <div v-if="isEmpty.type" class="invalid-feedback">
                  {{ msgInput.type }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Carburant</label>
                <select
                  :class="isEmpty.caburant ? 'is-invalid' : ''"
                  v-model="data.caburant"
                  class="form-select rounded-0"
                  style="height: 60px"
                >
                  <option value="">Selectionnez un carburant</option>
                  <option value="essence">Essence</option>
                  <option value="diesele">Diesel</option>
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
                  <input
                    type="text"
                    :class="isEmpty.puissance ? 'is-invalid' : ''"
                    v-model="data.puissance"
                    @input="fetchMontant"
                    class="form-control rounded-0"
                  />
                  <span class="input-group-text">CV</span>
                </div>
                <div v-if="isEmpty.puissance" class="invalid-feedback">
                  {{ msgInput.puissance }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Durée Assurance</label>
                <select
                  :class="isEmpty.duree ? 'is-invalid' : ''"
                  v-model="data.duree"
                  class="form-select rounded-0"
                  style="height: 60px"
                >
                  <option value="">Selectionnez une durée</option>
                  <option value="5JOURS">5JOURS</option>
                  <option value="10JOURS">10JOURS</option>
                  <option value="20JOURS">20JOURS</option>
                  <option value="1MOIS">1MOIS</option>
                  <option value="2MOIS">2MOIS</option>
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
                <label for=""
                  >Nombre de place (Uniquement pour la catégorie TPC)</label
                >
                <div class="input-group">
                  <input
                    type="text"
                    v-model="data.place"
                    @input="fetchMontant"
                    class="form-control rounded-0"
                  />
                  <span class="input-group-text">Place</span>
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for=""
                  >Poids lourd (Uniquement pour la catégorie TPM)</label
                >
                <div class="input-group">
                  <input
                    type="text"
                    v-model="data.poids"
                    @input="fetchMontant"
                    class="form-control rounded-0"
                  />
                  <span class="input-group-text">T</span>
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Plaque d'immatriculation</label>
                <input
                  type="text"
                  :class="isEmpty.immatricule ? 'is-invalid' : ''"
                  v-model="data.immatricule"
                  class="form-control rounded-0"
                  placeholder="AA 123456 RB"
                />
                <div v-if="isEmpty.immatricule" class="invalid-feedback">
                  {{ msgInput.immatricule }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Année fiscale</label>
                <input
                  type="number"
                  :class="isEmpty.annerFiscal ? 'is-invalid' : ''"
                  v-model="data.annerFiscal"
                  min="0"
                  class="form-control rounded-0"
                />
                <div v-if="isEmpty.annerFiscal" class="invalid-feedback">
                  {{ msgInput.annerFiscal }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Echeance Assurance</label>
                <input
                  type="date"
                  :class="isEmpty.echeance ? 'is-invalid' : ''"
                  v-model="data.echeance"
                  class="form-control rounded-0"
                />
                <div v-if="isEmpty.echeance" class="invalid-feedback">
                  {{ msgInput.echeance }}
                </div>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="form-group">
                <label for="">Methode d'épargne</label>
                <select
                  :class="isEmpty.method_epargne ? 'is-invalid' : ''"
                  v-model="data.method_epargne"
                  class="form-select rounded-0"
                  style="height: 60px"
                >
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
                  <input
                    type="number"
                    disabled
                    :class="isEmpty.montant ? 'is-invalid' : ''"
                    v-model="data.montant"
                    min="0"
                    class="form-control rounded-0"
                  />
                  <span class="input-group-text">FCFA</span>
                </div>
                <div v-if="isEmpty.montant" class="invalid-feedback">
                  {{ msgInput.montant }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-outline-danger me-3"
            data-bs-dismiss="modal"
          >
            Fermer
          </button>
          <button disabled v-if="isLoader" class="btn btn-primary">
            <div class="spinner-border text-light" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </button>
          <button
            v-else
            type="button"
            class="btn btn-primary"
            @click="AddAssurance"
          >
            Enrégistrer
          </button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

  <!--  Modal content for the Large example -->
  <div
    class="modal fade"
    id="history_customer"
    tabindex="-1"
    role="dialog"
    aria-labelledby="myLargeModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">
            Historique de paiement
          </h4>
          <button
            type="button"
            class="btn-close"
            @click="HideHistoryModal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-6 px-5 profils">
              <div class="imgs">
                <img
                  v-if="getassurance.client?.photo"
                  class="avatar-img rounded-circle"
                  :src="getassurance.client?.photo"
                  alt="User Image"
                />
                <div
                  v-else
                  class="avatar-placeholder"
                  :style="{ backgroundColor: getassurance.client?.bgcolor }"
                >
                  {{ getassurance.client?.nom.charAt(0).toUpperCase() }}
                  {{ getassurance.client?.prenom.charAt(0).toUpperCase() }}
                </div>
              </div>
              <div class="info">
                <h4>
                  {{ getassurance.client?.nom }}
                  {{ getassurance.client?.prenom }}
                </h4>
                <a
                  :href="'mailto:' + getassurance.client?.email"
                  style="text-decoration: none; color: #808080"
                  >{{ getassurance.client?.email }}</a
                >
              </div>
            </div>
            <div class="col-lg-6 px-5 code">
              <h3>{{ getassurance.code }}</h3>
              <span
                v-if="getassurance.status === 'enCours'"
                class="badge bg-warning mt-2"
                style="font-size: 13px"
                >En Cours</span
              >
              <span
                v-if="getassurance.status === 'solder'"
                class="badge bg-success mt-2"
                style="font-size: 13px"
                >Soldé</span
              >
              <span
                v-if="getassurance.status === 'valider'"
                class="badge bg-primary mt-2"
                style="font-size: 13px"
                >Valider</span
              >
              <span
                v-if="getassurance.status === 'bloquer'"
                class="badge bg-danger mt-2"
                style="font-size: 13px"
                >Bloqué</span
              >
              <span class="mt-3 h6"
                >Montant à Payer: {{ getassurance.montant }} FCFA</span
              >
              <span class="mt-1 h6"
                >Reste à Payer: {{ getassurance.restPayer }} FCFA</span
              >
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
                      <tr
                        v-for="(epg, index) in getassurance.epargnes"
                        :key="index"
                      >
                        <td>{{ formatDate(epg.date_paiement) }}</td>
                        <td>{{ epg.montant }} FCFA</td>
                        <td>
                          <span
                            v-if="epg.statuts === 'en Attente'"
                            class="badge bg-warning"
                            >En Attente</span
                          >
                          <span
                            v-else-if="epg.statuts === 'non Payé'"
                            class="badge bg-danger"
                            >non Payé</span
                          >
                          <span v-else class="badge bg-success">Payé</span>
                        </td>
                        <td>
                          <button
                            v-if="epg.statuts === 'en Attente'"
                            @click="GetEpargne(epg.id)"
                            class="btn btn-primary"
                          >
                            Payé
                          </button>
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
          <button
            type="button"
            class="btn btn-outline-danger me-3"
            @click="HideHistoryModal"
          >
            Fermer
          </button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from "vue";
import { isAuthenticated } from "../routes";
import axiosInstance from "../plugins";
import Swal from "sweetalert2";
import {
  openKkiapayWidget,
  addKkiapayListener,
  removeKkiapayListener,
} from "kkiapay";
import FedaPayButton from "../fedapay/FedaPayButton.vue";

// --- AJOUTEZ CE BLOC POUR LE TEST ---

// 1. Définir des données de transaction pour le test
const transactionDetails = ref({
  amount: 500, // Montant en FCFA pour le test
  description: "Transaction de test pour mon assurance",
  customer: {
    email: "test.client@example.com", // Email du client
    lastname: "Test",
    firstname: "Client",
  },
});

// 2. Créer la fonction de fermeture (handleClose)
const handleClose = () => {
  console.log("Widget FedaPay fermé par l'utilisateur.");
  alert("Le paiement a été annulé.");
};

// 3. Créer la fonction de retour (handleCallback)
const handleCallback = (transaction) => {
  console.log("Callback FedaPay reçu:", transaction);
  // La transaction est un objet contenant le statut et les détails du paiement
  if (transaction.status === "approved") {
    console.log("Paiement approuvé ! Transaction ID:", transaction.id);
    alert("Paiement de test réussi !");
  } else {
    console.log("Le paiement a échoué. Statut:", transaction.status);
    alert(`Le paiement a échoué avec le statut : ${transaction.status}`);
  }
};

// --- FIN DU BLOC POUR LE TEST ---

let historymodal;
let addmodal;

const currentUser = ref({});
const allassurance = ref([]);
const getassurance = ref({});
const allcategorie = ref([]);

const data = ref({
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
});
const isEmpty = ref({});
const msgInput = ref({});
const isLoader = ref(false);
const searchImmatriculation = ref("");
const getepargne = ref({});
const fedaPayTransactionDetails = ref(null); // fedapay ref

const GetAssuranceByClient = async () => {
  currentUser.value = await isAuthenticated();
  const res = await axiosInstance.get(
    "/getclientassurance/" + currentUser.value.id,
    {
      headers: {
        Authorization: `Bearer ${localStorage.getItem("token")}`,
      },
    }
  );

  if (res.status === 200) {
    allassurance.value = res.data.Assurance;
  }
};

const filteredAssurance = computed(() => {
  if (!searchImmatriculation.value.trim()) {
    return allassurance.value;
  }

  return allassurance.value.filter((item) =>
    item.immatricule
      ?.toLowerCase()
      .includes(searchImmatriculation.value.toLowerCase())
  );
});

const CurrentUserFunction = async () => {
  currentUser.value = await isAuthenticated();
  data.value.user_id = currentUser.value.user_id;
  data.value.client_id = currentUser.value.id;
};

const generateAccountNumber = () => {
  const prefix = "AZ-";
  const randomNumber = Math.floor(1000000 + Math.random() * 9999999);
  data.value.code = `${prefix}${randomNumber}`;
};

//Liste des categorie dans le select
const AllCategorie = async () => {
  const res = await axiosInstance.get("/allcategorie", {
    headers: {
      Authorization: `Bearer ${localStorage.getItem("token")}`,
    },
  });
  if (res.status === 200) {
    allcategorie.value = res.data.Categorie;
  }
};

const formatDate = (dateString) => {
  if (!dateString) return "";

  const date = new Date(dateString);
  return date.toLocaleDateString("fr-FR", {
    day: "2-digit",
    month: "long",
    year: "numeric",
  });
};

const HistoryFunction = async (id) => {
  historymodal.show();
  const res = await axiosInstance.get("/showassurance/" + id, {
    headers: {
      Authorization: `Bearer ${localStorage.getItem("token")}`,
    },
  });
  if (res.status === 200) {
    getassurance.value = res.data.Assurance;

    // Trier les épargnes par mois et année
    getassurance.value.epargnes.sort((a, b) => {
      const dateA = new Date(a.date_paiement);
      const dateB = new Date(b.date_paiement);
      // Trier d'abord par année, puis par mois, puis par jour
      return dateA - dateB;
    });

    const total = getassurance.value.epargnes.filter(
      (item) => item.statuts === "en Attente"
    ); //Liste les epargne ayant pour status en Attente
    getassurance.value.restPayer = total.reduce(
      (total, item) => total + parseFloat(item.montant),
      0
    ); //Clacule le reste à payer

    //Vérifie si le reste à payé est égale à 0
    if (
      getassurance.value.restPayer === 0 &&
      getassurance.value.status === "enCours"
    ) {
      getassurance.value.status = "solder";

      const update = await axiosInstance.put(
        "/updateassurance/" + getassurance.value.id,
        { status: getassurance.value.status },
        {
          headers: {
            Authorization: `Bearer ${localStorage.getItem("token")}`,
          },
        }
      );

      if (update.status === 200) {
        console.log("Modification effectuer");
        AllAssurrance();
      }

      //Création du nouveau trande de paiement
      const dataActuelle = new Date();

      const moisNonPayerPasser = getassurance.value.epargnes.filter((item) => {
        const datePaiement = new Date(item.date_paiement);
        return (
          item.statuts === "en Attente" &&
          (datePaiement.getFullYear() < dataActuelle.getFullYear() ||
            (datePaiement.getFullYear() === dataActuelle.getFullYear() &&
              datePaiement.getMonth() < dataActuelle.getMonth()))
        );
      });

      const moisNonPayerAvenir = getassurance.value.epargnes.filter((item) => {
        const datePaiement = new Date(item.date_paiement);
        return (
          item.statuts === "en Attente" &&
          (datePaiement.getFullYear() > dataActuelle.getFullYear() ||
            (datePaiement.getFullYear() === dataActuelle.getFullYear() &&
              datePaiement.getMonth() > dataActuelle.getMonth()))
        );
      });

      const totalImpayer = moisNonPayerPasser.reduce(
        (sum, p) => sum + parseFloat(p.montant),
        0
      ); // Calcul total des montant Impayer

      const aPayerParMois =
        getassurance.value.montant / getassurance.value.epargnes.length; //Montant a payer normalement par mois

      if (moisNonPayerPasser.length > 0 && totalImpayer > 0) {
        //Modification du status des mois précédent impayer
        moisNonPayerPasser.forEach(async (item) => {
          item.statuts = "non Payé";
          const res = await axiosInstance.put(
            "/updateepargne/" + item.id,
            {
              statuts: item.statuts,
            },
            {
              headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
              },
            }
          );

          if (res.status === 200) {
            return res.data;
          }
        });

        // Calule du nouveau solde
        const reste = totalImpayer / moisNonPayerAvenir.length;
        const newTranche = aPayerParMois + reste;

        //Loader des modification
        Swal.fire({
          toast: true,
          position: "top-end",
          text: "Répartition des tranches en cours...",
          allowOutsideClick: false,
          allowEscapeKey: false,
          showConfirmButton: false,
          didOpen: () => {
            Swal.showLoading(); // Active le loader
          },
        });

        //Enrégistrement du nouveau solde dans la base de donnée
        const promises = moisNonPayerAvenir.map(async (data) => {
          data.montant = Math.floor(newTranche);
          try {
            const res = await axiosInstance.put(
              "/updateepargne/" + data.id,
              { montant: data.montant },
              {
                headers: {
                  Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
              }
            );
            return res.status === 200; // Retourne true si succès
          } catch (error) {
            console.log(error);
            return false;
          }
        });

        Promise.all(promises)
          .then((result) => {
            if (result.every((success) => success)) {
              Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                text: "Nouvelle tranche répartie avec succès",
                showConfirmButton: false,
                timer: 1500,
              });
            } else {
              Swal.fire({
                toast: true,
                position: "top-end",
                icon: "error",
                text: "Certaines Tranches n'ont pas pu être modifié.",
                showConfirmButton: false,
                timer: 1500,
              });
            }
          })
          .catch((error) => {
            Swal.fire({
              toast: true,
              position: "top-end",
              icon: "error",
              text: "Une erreur s'est produite pendant l'enregistrement.",
              showConfirmButton: false,
              timer: 1500,
            });
            console.log(error);
          });

        console.log(moisNonPayerAvenir);
      }
    }
  }
};

const HideHistoryModal = () => {
  historymodal.hide();
  getassurance.value = {};
};

//Selectionnez l'épargne
const GetEpargne = async (id) => {
  const res = await axiosInstance("/showepargne/" + id, {
    headers: {
      Authorization: `Bearer ${localStorage.getItem("token")}`,
    },
  });
  if (res.status === 200) {
    getepargne.value = res.data.Epargne;
    if (getepargne.value) {
      KkiaPayFunction(
        getassurance.value.client.email,
        getepargne.value.montant,
        getassurance.value.client.nom,
        getassurance.value.client.prenom,
        getassurance.value.client.phone
      );
    }
  }
};

const KkiaPayFunction = async (email, amount, nom, prenom, phone) => {
  openKkiapayWidget({
    amount: amount,
    api_key: "d11be71cf6aed4e80b50fc737d29854552cfdb26",
    position: "right",
    email: email,
    fullname: `${prenom} ${nom}`,
    phone: phone,
  });
};

const successHandler = async (response) => {
  console.log("Paiement reussi ", response);
  if (response) {
    getepargne.value.statuts = "Payé";
    const res = await axiosInstance.put(
      "/updateepargne/" + getepargne.value.id,
      {
        statuts: getepargne.value.statuts,
      },
      {
        headers: {
          Authorization: `Bearer ${localStorage.getItem("token")}`,
        },
      }
    );
    if (res.status === 200) {
      currentUser.value = await isAuthenticated();
      //Historique du paiement
      const paie = await axiosInstance.post(
        "/createpaiement",
        {
          assurance_id: getassurance.value.id,
          method_paiement: "momo",
          select_phone: "myphone",
          phone: getassurance.value.client.phone,
          montant: getepargne.value.montant,
          user_id: currentUser.value.id,
        },
        {
          headers: {
            Authorization: `Bearer ${localStorage.getItem("token")}`,
          },
        }
      );

      if (paie.status === 200) {
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Modification éffectuer avec succès",
          showConfirmButton: false,
          timer: 1500,
        });

        const index = getassurance.value.epargnes.findIndex(
          (epg) => epg.id === getepargne.value.id
        );
        if (index !== -1) {
          getassurance.value.epargnes[index] = getepargne.value;
        }

        getepargne.value = {};
        const total = getassurance.value.epargnes.filter(
          (item) => item.statuts === "en Attente"
        ); //Liste les epargne ayant pour status en Attente
        getassurance.value.restPayer = total.reduce(
          (total, item) => total + parseFloat(item.montant),
          0
        ); //Clacule le reste à payer

        //Vérifie si le reste à payé est égale à 0
        if (getassurance.value.restPayer === 0) {
          getassurance.value.status = "solder";
          const update = await axiosInstance.put(
            "/updateassurance/" + getassurance.value.id,
            { status: getassurance.value.status },
            {
              headers: {
                Authorization: `Bearer ${localStorage.getItem("token")}`,
              },
            }
          );
          if (update.status === 200) {
            console.log("Modification effectuer");
            AllAssurrance();
          }
        }

        AllAssurrance();
      }
    }
  }
};

const showModal = () => {
  addmodal.show();
};

//Affichage du montant
const fetchMontant = async () => {
  if (
    data.value.puissance &&
    data.value.categorie_id &&
    data.value.duree &&
    data.value.caburant &&
    data.value.type
  ) {
    try {
      const res = await axiosInstance.post(
        "/getmontant",
        {
          categorie_id: data.value.categorie_id,
          duree: data.value.duree,
          caburant: data.value.caburant,
          type: data.value.type,
          place: data.value.place ?? null,
          poids: data.value.poids ?? null,
          puissance_moteur: data.value.puissance,
        },
        {
          headers: {
            Authorization: `Bearer ${localStorage.getItem("token")}`,
          },
        }
      );

      if (res.status === 200) {
        data.value.montant = res.data.montant;
        console.log(data.value.montant);
      }
    } catch (error) {
      console.log(error);
    }
  }
};

watch(
  () => [
    data.value.categorie_id,
    data.value.duree,
    data.value.caburant,
    data.value.type,
    data.value.puissance,
  ],
  fetchMontant
);

//Vérification des champs
const inputEmpty = () => {
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  const selectDate = new Date(data.value.echeance);

  if (data.value.code === "") {
    isEmpty.value.code = true;
    msgInput.value.code = "Ce champs est vide";
  } else {
    isEmpty.value.code = false;
    msgInput.value.code = "";
  }

  if (data.value.client_id === "") {
    isEmpty.value.client_id = true;
    msgInput.value.client_id = "Ce champs est vide";
  } else {
    isEmpty.value.client_id = false;
    msgInput.value.client_id = "";
  }

  if (data.value.categorie_id === "") {
    isEmpty.value.categorie_id = true;
    msgInput.value.categorie_id = "Ce champs est vide";
  } else {
    isEmpty.value.categorie_id = false;
    msgInput.value.categorie_id = "";
  }

  if (data.value.type === "") {
    isEmpty.value.type = true;
    msgInput.value.type = "Ce champs est vide";
  } else {
    isEmpty.value.type = false;
    msgInput.value.type = "";
  }

  if (data.value.caburant === "") {
    isEmpty.value.caburant = true;
    msgInput.value.caburant = "Ce champs est vide";
  } else {
    isEmpty.value.caburant = false;
    msgInput.value.caburant = "";
  }

  if (data.value.puissance === "") {
    isEmpty.value.puissance = true;
    msgInput.value.puissance = "Ce champs est vide";
  } else {
    isEmpty.value.puissance = false;
    msgInput.value.puissance = "";
  }

  if (data.value.duree === "") {
    isEmpty.value.duree = true;
    msgInput.value.duree = "Ce champs est vide";
  } else {
    isEmpty.value.duree = false;
    msgInput.value.duree = "";
  }

  if (data.value.immatricule === "") {
    isEmpty.value.immatricule = true;
    msgInput.value.immatricule = "Ce champs est vide";
  } else {
    isEmpty.value.immatricule = false;
    msgInput.value.immatricule = "";
  }

  if (data.value.annerFiscal === "") {
    isEmpty.value.annerFiscal = true;
    msgInput.value.annerFiscal = "Ce champs est vide";
  } else {
    isEmpty.value.annerFiscal = false;
    msgInput.value.annerFiscal = "";
  }

  if (data.value.echeance === "") {
    isEmpty.value.echeance = true;
    msgInput.value.echeance = "Ce champs est vide";
  } else if (data.value.echeance !== "" && selectDate <= today) {
    isEmpty.value.echeance = true;
    msgInput.value.echeance = "La date d'échéance doit être dans le futur.";
  } else {
    isEmpty.value.echeance = false;
    msgInput.value.echeance = "";
  }

  if (data.value.method_epargne === "") {
    isEmpty.value.method_epargne = true;
    msgInput.value.method_epargne = "Ce champs est vide";
  } else {
    isEmpty.value.method_epargne = false;
    msgInput.value.method_epargne = "";
  }

  if (data.value.montant === "") {
    isEmpty.value.montant = true;
    msgInput.value.montant = "Ce champs est vide";
  } else {
    isEmpty.value.montant = false;
    msgInput.value.montant = "";
  }
};

//Creation d'une assurance
const AddAssurance = async () => {
  generateAccountNumber();
  try {
    inputEmpty();
    const allEmpty = Object.values(isEmpty.value).every(
      (value) => value === false
    );

    if (allEmpty) {
      isLoader.value = true;
      data.value.user_id = currentUser.value.user_id;

      // 🔸 Étape 1 : Sauvegarder le montant initial (non majoré)
      const montantInitial = parseFloat(data.value.montant);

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
      const res = await axiosInstance.post("/createassurance", data.value, {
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
          timer: 1500,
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
          status: 1,
          user_id: "",
        };

        GetAssuranceByClient();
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
    if (error.response && error.response.status === 403) {
      isLoader.value = false;
      isEmpty.value.immatricule = true;
      msgInput.value.immatricule = error.response.data.message;
    }
  }
};

const calculerEpargne = async (
  echeance,
  method,
  montant_total,
  assurance_id
) => {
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
      paiementsRestants = Math.floor(
        (dateEcheance - dateActuelle) / (1000 * 60 * 60 * 24) / 7
      );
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
      montant:
        i === paiementsRestants - 1
          ? Math.round(dernierPaiement)
          : paiementBase,
      statuts: "en Attente",
    });
  }

  Swal.fire({
    toast: true,
    position: "top-end",
    text: "Création de l'épargne en cours. Veuillez patienter...",
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => Swal.showLoading(),
  });

  const promise = epargne.map(async (item) => {
    try {
      const res = await axiosInstance.post("/createepargne", item, {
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

  Promise.all(promise)
    .then((result) => {
      if (result.every((success) => success)) {
        Swal.fire({
          toast: true,
          position: "top-end",
          icon: "success",
          text: "Epargne créée avec succès",
          showConfirmButton: false,
          timer: 1500,
        });
      } else {
        Swal.fire({
          toast: true,
          position: "top-end",
          icon: "error",
          text: "Certaines épargnes n'ont pas pu être enregistrées.",
          showConfirmButton: false,
          timer: 1500,
        });
      }
    })
    .catch(() => {
      Swal.fire({
        toast: true,
        position: "top-end",
        icon: "error",
        text: "Une erreur s'est produite pendant l'enregistrement.",
        showConfirmButton: false,
        timer: 1500,
      });
    });

  console.log(epargne);
  return epargne;
};

onMounted(() => {
  const modalElement = document.getElementById("add_assurance");
  addmodal = new bootstrap.Modal(modalElement);

  historymodal = new bootstrap.Modal(
    document.getElementById("history_customer")
  );

  CurrentUserFunction();
  GetAssuranceByClient();
  AllCategorie();

  addKkiapayListener("success", successHandler);
});

onBeforeUnmount(() => {
  removeKkiapayListener("success", successHandler);
});
</script>

<style scoped>
.ts-control {
  height: 38px !important;
}

.profils {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 13px;
}
.code {
  display: flex;
  align-items: flex-end;
  justify-content: center;
  flex-direction: column;
}
.imgs {
  width: 100px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #e1e1e1;
  border-radius: 50%;
}
.avatar-placeholder {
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
