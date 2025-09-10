<template>
  <div class="container py-5" style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div class="text-center">
      <div class="mb-3">
        <i class="fas fa-check-circle" style="font-size:64px; color:#28a745;"></i>
      </div>
      <h2 class="mb-2">Paiement en cours de confirmation</h2>
      <p class="text-muted mb-4">
        Merci. Votre paiement Mobile Money a été initié. La confirmation sera appliquée dès réception du webhook.
      </p>
      <button class="btn btn-primary" @click="goToAssurance">Voir mon assurance</button>
      <div class="mt-3 text-muted" v-if="countdown > 0">
        Redirection automatique dans {{ countdown }}s...
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onBeforeUnmount, ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const countdown = ref(5)
let timer = null

const goToAssurance = () => {
  router.push('/assurance')
}

onMounted(() => {
  timer = setInterval(() => {
    if (countdown.value <= 1) {
      clearInterval(timer)
      router.push('/assurance')
    } else {
      countdown.value -= 1
    }
  }, 1000)
})

onBeforeUnmount(() => {
  if (timer) clearInterval(timer)
})
</script>

<style scoped>
</style>
