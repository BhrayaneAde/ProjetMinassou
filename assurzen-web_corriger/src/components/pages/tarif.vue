<template>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="m-0">Tarifs</h3>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div v-if="loading" class="p-3">Chargement...</div>
        <div v-else>
          <div v-if="tarifs.length === 0" class="p-3 text-muted">Aucun tarif pour le moment.</div>
          <div v-else class="table-responsive">
            <table class="table table-striped align-middle m-0">
              <thead>
                <tr>
                  <th>Catégorie</th>
                  <th>Durée</th>
                  <th>Type</th>
                  <th>Carburant</th>
                  <th>Interval puissance</th>
                  <th>Place</th>
                  <th>Poids</th>
                  <th class="text-end">Montant</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="t in tarifs" :key="t.id">
                  <td>{{ t.categorie?.name || t.categorie_id }}</td>
                  <td>{{ t.duree }}</td>
                  <td>{{ t.type }}</td>
                  <td>{{ t.caburant }}</td>
                  <td>{{ t.interval_puissance }}</td>
                  <td>{{ t.place ?? '-' }}</td>
                  <td>{{ t.poids ?? '-' }}</td>
                  <td class="text-end">{{ Number(t.montant).toLocaleString() }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axiosInstance from '../plugins'

const tarifs = ref([])
const loading = ref(false)

const fetchTarifs = async () => {
  loading.value = true
  try {
    const res = await axiosInstance.get('/alltarif')
    if (res.status === 200) {
      tarifs.value = res.data.Tarif || []
    }
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await fetchTarifs()
})
</script>

<style scoped>
.table th, .table td { white-space: nowrap; }
</style>
