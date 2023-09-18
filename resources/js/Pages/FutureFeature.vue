<script setup>
import { Head } from "@inertiajs/vue3";
</script>

<template>
  <Head title="Blog" />
  <section class="bg-white dark:bg-gray-900 h-screen flex">
    <div
      class="my-auto py-8 px-4 mx-auto max-w-screen-md text-center lg:py-16 lg:px-12"
    >
      <svg
        class="mx-auto mb-4 w-12 h-12 text-gray-400"
        aria-hidden="true"
        xmlns="http://www.w3.org/2000/svg"
        fill="currentColor"
        viewBox="0 0 20 18"
      >
        <path
          d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM5 14a1 1 0 0 1-.707-1.707L7.586 9 4.293 5.707a1 1 0 1 1 1.414-1.414l4 4a1 1 0 0 1 0 1.414l-4 4A1 1 0 0 1 5 14Zm10 0h-5a1 1 0 0 1 0-2h5a1 1 0 0 1 0 2Z"
        />
      </svg>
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