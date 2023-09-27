<script setup>
function goBack() {
  window.history.back();
}
</script>

<template>
  <button
    @click="goBack()"
    class="text-black border-2 border-gray-300 hover:text-white hover:bg-gray-600 hover:border-gray-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
  >Cancel</button>
</template>