<template>
  <!-- Preloader Start -->
	<div class="loader" v-if="showPreloader" > <span class="loader-container"></span> </div>
	<!-- Preloader End -->
  
  <headers/>
  <RouterView/>
  <footers/>

</template>

<script setup>
  
  import headers from './constant/header.vue'
  import footers from './constant/footer.vue'
  import { ref, onMounted } from 'vue';
  import { RouterView } from 'vue-router';

  const showPreloader = ref(true);

    onMounted(()=>{
        // Masquer le préchargeur après 600 ms
        setTimeout(() => {
            showPreloader.value = false;
        }, 1500);
    })

</script>

<style>

</style>