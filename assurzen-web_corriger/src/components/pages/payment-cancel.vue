<template>
  <div class="container py-5" style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div class="text-center">
      <div class="mb-3">
        <i class="fas fa-times-circle" style="font-size:64px; color:#dc3545;"></i>
      </div>
      <h2 class="mb-2">Paiement Annulé</h2>
      <p class="text-muted mb-3">
        Votre transaction a été annulée avec succès.
      </p>
      
      <!-- Alerte avec détails -->
      <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <div>
          <strong>Transaction {{ transactionId }}</strong><br>
          <small>Aucun montant n'a été débité de votre compte.</small>
        </div>
      </div>
      
      <!-- Compteur de redirection -->
      <div class="mb-4">
        <p class="text-muted mb-2">
          <i class="fas fa-clock me-1"></i>
          Redirection automatique dans <span class="fw-bold text-danger">{{ countdown }}</span> secondes...
        </p>
        <div class="progress mb-3" style="height: 6px;">
          <div class="progress-bar bg-danger" :style="{width: progressWidth + '%'}"></div>
        </div>
      </div>
      
      <div class="d-flex gap-2 justify-content-center">
        <button class="btn btn-primary" @click="redirectNow">
          <i class="fas fa-arrow-left me-1"></i>Retourner maintenant
        </button>
        <button class="btn btn-outline-secondary" @click="goHome">
          <i class="fas fa-home me-1"></i>Accueil
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axiosInstance from '../plugins'

const route = useRoute()
const router = useRouter()

const transactionId = ref(route.query.transaction_id || 'N/A')
const countdown = ref(5)
let countdownInterval = null

const progressWidth = computed(() => {
  return ((5 - countdown.value) / 5) * 100
})

const redirectNow = () => {
  router.push('/assurance')
}

const goHome = () => {
  router.push('/')
}

const startCountdown = () => {
  countdownInterval = setInterval(() => {
    countdown.value--
    if (countdown.value <= 0) {
      redirectNow()
    }
  }, 1000)
}

const cancelPayment = async () => {
  if (transactionId.value && transactionId.value !== 'N/A') {
    try {
      await axiosInstance.patch('/paiement', {
        fedapay_transaction_id: transactionId.value,
        status: 'canceled'
      })
    } catch (error) {
      console.error('Erreur lors de l\'annulation du paiement:', error)
    }
  }
}

onMounted(() => {
  cancelPayment()
  startCountdown()
})

onUnmounted(() => {
  if (countdownInterval) {
    clearInterval(countdownInterval)
  }
})
</script>

<style scoped>
</style>
