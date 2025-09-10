<template>
    <div class="main-wrapper" style="width: 100%; height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">

        <div class="error-box">
            <h1>403</h1>
            <h3 class="h2 mb-3"><i class="fas fa-exclamation-circle"></i> Oops! Accès non autorisé</h3>
            <p style="font-size: 18px;" class="font-weight-normal">Vous n'avez pas les permissions nécessaires pour accéder à cette page. Si vous pensez que c'est une erreur, veuillez contacter l'administateur.</p>
            <RouterLink to="/" class="btn btn-primary">Revenir au tableau de bord</RouterLink>
        </div>

    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';


</script>

<style>

</style>
