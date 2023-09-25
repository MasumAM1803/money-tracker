<script setup>
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import Modal from "@/Components/Modal/Modal.vue";

const form = useForm({});

let props = defineProps([
  "headers",
  "datas",
  "rowsPerPage",
  "sortBy",
  "sortType",
  "searchField",
  "dateFilter",
  "routeName",
  "categories",
  "filterField",
  "collapseButton",
]);

// define date filter
const dateFilter = ref("all");
const yearFilter = ref("all");
const monthFilter = ref("all");
const dayFilter = ref("all");
const categoryFilter = ref("all");
const showDateFilter = ref(false);
const searchValue = ref("");

const filterOptions = computed(() => {
  const filterOptionsArray = [];
  if (yearFilter.value !== "all") {
    filterOptionsArray.push({
      field: props.filterField.date,
      criteria: yearFilter.value,
      comparison: (value, criteria) =>
        value != null &&
        criteria != null &&
        typeof value === "string" &&
        value.includes(`${criteria}`),
    });
  }
  if (monthFilter.value !== "all") {
    filterOptionsArray.push({
      field: props.filterField.date,
      criteria: monthFilter.value,
      comparison: (value, criteria) =>
        value != null &&
        criteria != null &&
        typeof value === "string" &&
        value.includes(`${criteria}`),
    });
  }
  if (dayFilter.value !== "all") {
    filterOptionsArray.push({
      field: props.filterField.date,
      criteria: dayFilter.value,
      comparison: (value, criteria) =>
        value != null &&
        criteria != null &&
        typeof value === "string" &&
        value.includes(`${criteria}`),
    });
  }
  if (categoryFilter.value !== "all") {
    filterOptionsArray.push({
      field: "category_name",
      criteria: categoryFilter.value,
      comparison: (value, criteria) =>
        value != null &&
        criteria != null &&
        typeof value === "string" &&
        value.includes(`${criteria}`),
    });
  }
  return filterOptionsArray;
});

// FUNCTION
function deleteData(id) {
  // console.log(props.routeName.destroy)
  if (confirm("Are you sure you want to Delete?")) {
    form.delete(route(props.routeName.destroy, id));
  }
}

function clearFilter() {
  this.categoryFilter = "all";
  this.yearFilter = "all";
  this.monthFilter = "all";
  this.dayFilter = "all";
}

</script>

<template>
  <div class="grid md:grid-cols-4 md:gap-6 content-end md:mb-6">
    <div
      class="col-span-3 md:mb-0 mb-4 flex md:flex-row flex-col md:items-end gap-6"
    >
      <a
        :href="route(props.routeName.create)"
        type="button"
        class="md:w-fit w-1/4 md:px-5 px-3 py-2.5 text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
      >
        Add
      </a>
      <div class="grow flex flex-row gap-4">
        <div class="grow">
          <label
            for="search"
            class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white"
            >Search</label
          >
          <div class="relative">
            <div
              class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"
            >
              <svg
                class="w-4 h-4 text-gray-500 dark:text-gray-400"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 20 20"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"
                />
              </svg>
            </div>
            <input
              type="search"
              id="search"
              class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              placeholder="Search Name, Description and Category"
              v-model="searchValue"
            />
          </div>
        </div>
        <button
          type="button"
          class="hs-collapse-toggle md:hidden block inline-flex justify-center items-center gap-2 md:px-2 py-2.5 text-sm font-medium rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
          id="hs-basic-collapse"
          :data-hs-collapse="'#' + props.collapseButton"
        >
          <svg
            class="w-5 h-5 text-blue-700"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="currentColor"
            viewBox="0 0 20 18"
          >
            <path
              d="M18.85 1.1A1.99 1.99 0 0 0 17.063 0H2.937a2 2 0 0 0-1.566 3.242L6.99 9.868 7 14a1 1 0 0 0 .4.8l4 3A1 1 0 0 0 13 17l.01-7.134 5.66-6.676a1.99 1.99 0 0 0 .18-2.09Z"
            />
          </svg>
        </button>
      </div>
    </div>
    <div class="md:justify-self-end flex items-center gap-6 md:block hidden">
      <button
        type="button"
        class="hs-collapse-toggle inline-flex justify-center items-center gap-2 md:px-3 px-2 py-2.5 text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
        id="hs-basic-collapse"
        :data-hs-collapse="'#' + props.collapseButton"
      >
        Filter
        <svg
          class="w-3.5 h-3.5 text-white"
          aria-hidden="true"
          xmlns="http://www.w3.org/2000/svg"
          fill="currentColor"
          viewBox="0 0 20 18"
        >
          <path
            d="M18.85 1.1A1.99 1.99 0 0 0 17.063 0H2.937a2 2 0 0 0-1.566 3.242L6.99 9.868 7 14a1 1 0 0 0 .4.8l4 3A1 1 0 0 0 13 17l.01-7.134 5.66-6.676a1.99 1.99 0 0 0 .18-2.09Z"
          />
        </svg>
      </button>
    </div>
  </div>
  <div class="grid gap-6 content-end mb-6">
    <div
      :id="props.collapseButton"
      class="hs-collapse hidden w-full overflow-hidden transition-[height] duration-300 grid lg:grid-cols-2 items-end gap-6"
      aria-labelledby="hs-basic-collapse"
    >
      <div
        class="md:flex items-end grid 3xs:grid-cols-2 justify-items-stretch gap-6"
      >
        <div class="md:w-fit w-full">
          <label
            for="date_year"
            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
            >Filter by Category</label
          >
          <select
            id="date_month"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="categoryFilter"
            name="criteriaCategory"
          >
            <option value="all">Choose a Category</option>
            <option
              v-for="(date, index) in props.categories"
              :key="index"
              :value="date.name"
            >
              {{ date.name }}
            </option>
          </select>
        </div>
        <div class="md:w-fit w-full">
          <label
            for="date_year"
            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
            >Filter by Year</label
          >
          <select
            id="date_year"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="yearFilter"
            name="criteriaDate"
          >
            <option value="all">Choose a Year</option>
            <option
              v-for="(year, index) in props.dateFilter.year"
              :key="index"
              :value="year"
            >
              {{ year }}
            </option>
          </select>
        </div>
        <div class="md:w-fit w-full">
          <label
            for="date_month"
            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
            >Filter by Month</label
          >
          <select
            id="date_month"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="monthFilter"
            name="criteriaDate"
          >
            <option value="all">Choose a Month</option>
            <option
              v-for="(month, index) in props.dateFilter.month"
              :key="index"
              :value="month"
            >
              {{ month }}
            </option>
          </select>
        </div>
        <div class="md:w-fit w-full">
          <label
            for="date_month"
            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
            >Filter by Day</label
          >
          <select
            id="date_month"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="dayFilter"
            name="criteriaDate"
          >
            <option value="all">Choose a Day</option>
            <option
              v-for="(day, index) in props.dateFilter.day"
              :key="index"
              :value="day"
            >
              {{ day }}
            </option>
          </select>
        </div>
      </div>
      <div class="lg:pl-6">
        <button
          type="button"
          @click="clearFilter()"
          class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
          id="hs-basic-collapse"
        >
          Clear Filter
        </button>
      </div>
    </div>
  </div>
  <easy-data-table
    border-cell
    buttons-pagination
    show-index
    header-text-direction="center"
    :headers="props.headers"
    :items="props.datas"
    :rows-per-page="props.rowsPerPage"
    :search-field="props.searchField"
    :search-value="searchValue"
    :filter-options="filterOptions"
    :sort-by="sortBy"
    :sort-type="sortType"
    multi-sort
  >
    <template #item-description="{ detail_id, description }">
      <td class="lg:flex items-center px-6 py-4 space-x-3">
        <!-- <p class="line-clamp-2">{{ description }}</p> -->
        <p class="line-clamp-2">
          <a
            :data-modal-target="'modal-' + detail_id"
            :data-modal-toggle="'modal-' + detail_id"
            class="cursor-pointer"
          >
            {{ description }}
          </a>
        </p>
      </td>
      <Modal :modalName="'modal-' + detail_id" :description="description" />
    </template>
    <template #item-operation="{ detail_id }">
      <form
        method="GET"
        class="flex items-center justify-center px-6 py-4 space-x-3"
      >
        <a
          :href="route(props.routeName.edit, detail_id)"
          class="font-medium text-blue-600 dark:text-blue-500 hover:underline"
          >Edit</a
        >
        <button
          @click="deleteData(detail_id)"
          class="font-medium text-red-600 dark:text-red-500 hover:underline"
        >
          Remove
        </button>
      </form>
    </template>
  </easy-data-table>
</template>