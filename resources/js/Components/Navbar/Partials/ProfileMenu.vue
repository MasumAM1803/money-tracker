<script setup>
import DropdownLink from "@/Components/Dropdown/DropdownLink.vue";
</script>

<template>
  <div
    class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 z-10 bg-white sm:shadow-md rounded-lg p-2 dark:bg-gray-800 sm:dark:border dark:border-gray-700 dark:divide-gray-700 before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5 hidden"
  >
    <DropdownLink
      class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300"
      :href="route('profile.edit')"
    >
      Profile
    </DropdownLink>

    <DropdownLink :href="route('logout')" method="post" as="button">
      Log Out
    </DropdownLink>
  </div>
</template>