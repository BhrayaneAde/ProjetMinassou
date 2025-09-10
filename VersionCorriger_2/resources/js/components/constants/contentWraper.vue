<template>
    <div class="main-wrapper">
        <headers/>
        <sidebars/>
        <div class="page-wrapper">
            <RouterView/>
        </div>


    </div>
</template>

<script setup>
    import { RouterView } from 'vue-router';
    import headers from './headers.vue';
    import sidebars from './sidebars.vue';

</script>

<style>

</style>
