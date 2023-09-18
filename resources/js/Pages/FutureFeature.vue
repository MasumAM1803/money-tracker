<script setup>
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import { Head } from "@inertiajs/vue3";
</script>

<template>
  <Head title="Blog" />
  <section class="bg-white dark:bg-gray-900 h-screen flex">
    <div
      class="my-auto py-8 px-4 mx-auto max-w-screen-md text-center lg:py-16 lg:px-12"
    >
      <ApplicationLogo class="mx-auto mb-4 h-20 text-gray-400" />
      <h1
        class="mb-4 text-4xl font-bold tracking-tight leading-none text-gray-900 lg:mb-6 md:text-5xl xl:text-6xl dark:text-white"
      >
        This Feature in development
      </h1>
      <p
        class="font-light text-gray-500 md:text-lg xl:text-xl dark:text-gray-400"
      >
        Our Enterprise administrators are performing development.
      </p>
    </div>
  </section>
</template>