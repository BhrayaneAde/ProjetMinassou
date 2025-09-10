<template>
  <div class="container py-5" style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div class="text-center">
      <div class="mb-3">
        <i class="fas fa-times-circle" style="font-size:64px; color:#dc3545;"></i>
      </div>
      <h2 class="mb-2">Paiement annulé</h2>
      <p class="text-muted mb-4">
        Votre tentative de paiement a été annulée. Vous pouvez réessayer quand vous le souhaitez.
      </p>
      <div class="d-flex gap-2 justify-content-center">
        <button class="btn btn-outline-secondary" @click="goHome">Accueil</button>
        <button class="btn btn-primary" @click="goToAssurance">Voir mon assurance</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()
const goHome = () => router.push('/')
const goToAssurance = () => router.push('/assurance')
</script>

<style scoped>
</style>
