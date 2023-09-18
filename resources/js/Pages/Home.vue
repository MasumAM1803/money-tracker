<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import HomePartial from "@/Pages/Partials/HomePartial.vue"
import { Head } from "@inertiajs/vue3";

</script>

<template>
  <Head title="Welcome" />

  <GuestLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Dashboard
      </h2>
    </template>

    <HomePartial />

  </GuestLayout>
</template>
