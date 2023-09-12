<script setup>
import NavBar from "@/Components/Navbar/Navbar.vue"
import Footer from "@/Components/Footer/FooterComponents.vue";
import { onMounted } from "vue";
import { initFlowbite } from "flowbite";
onMounted(() => {
  initFlowbite();
});
</script>

<template>
  <div class="absolute w-full min-h-screen">
    <div class="relative mb-20">
      <!-- Navigation Menu -->
      <NavBar />

      <!-- Page Content -->
      <main class="mt-16">
        <slot />
      </main>
    </div>
    <!-- Footer -->
    <Footer />
  </div>
</template>