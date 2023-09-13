<script setup>
import { ref, computed } from "vue";
let props = defineProps([
  "headers",
  "datas",
  "rowsPerPage",
  "sortBy",
  "sortType",
  "searchField",
  "dateFilter",
]);

// define date filter
const dateFilter = ref("all");
const showDateFilter = ref(false);

const filterOptions = computed(() => {
  const filterOptionsArray = [];
  if (dateFilter.value !== "all") {
    filterOptionsArray.push({
      field: "date_expense",
      criteria: dateFilter.value,
      comparison: (value, criteria) =>
        value != null &&
        criteria != null &&
        typeof value === "string" &&
        value.includes(`${criteria}`),
    });
  }
  return filterOptionsArray;
});
</script>

<template>
  <easy-data-table
    border-cell
    buttons-pagination
    show-index
    v-model:items-selected="itemsSelected"
    :headers="props.headers"
    :items="props.datas"
    :rows-per-page="props.rowsPerPage"
    :sort-by="sortBy"
    :sort-type="sortType"
    :search-field="searchField"
    :filter-options="filterOptions"
    header-text-direction="center"
    multi-sort
  >
    <template #header-date_expense="header">
      <div>
        <button
          class="flex gap-2"
          @click.stop="showDateFilter = !showDateFilter"
        >
          <svg
            class="w-4 h-4 text-gray-800 dark:text-white"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 20 18"
          >
            <path
              stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="m2.133 2.6 5.856 6.9L8 14l4 3 .011-7.5 5.856-6.9a1 1 0 0 0-.804-1.6H2.937a1 1 0 0 0-.804 1.6Z"
            />
          </svg>
          {{ header.text }}
        </button>
        <div class="w-fit absolute top-10" v-if="showDateFilter">
          <select
            class="bg-gray-50 border text-gray-900 text-sm focus:ring-blue-500 focus:border-blue-500 block w-fit p-1.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="dateFilter"
            name="criteriaDate"
          >
            <option value="all">All</option>
            <option
              v-for="(date, index) in props.dateFilter"
              :key="index"
              :value="date.year"
            >
              {{ date.year }}
            </option>
          </select>
        </div>
      </div>
    </template>
    <template #item-operation="{ id }">
      <form
        method="GET"
        class="flex items-center justify-center px-6 py-4 space-x-3"
      >
        <a
          href="#"
          class="font-medium text-blue-600 dark:text-blue-500 hover:underline"
          >Edit</a
        >
        <button
          @click="deleteExpense(id)"
          class="font-medium text-red-600 dark:text-red-500 hover:underline"
        >
          Remove
        </button>
      </form>
    </template>
  </easy-data-table>
</template>