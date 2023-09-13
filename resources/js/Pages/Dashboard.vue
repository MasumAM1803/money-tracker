<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Container from "@/Components/Container/Container.vue";
import { Head } from "@inertiajs/vue3";
import { ref } from "vue";
import ComplexDataTable from "@/Components/DataTable/ComplexDataTable.vue";

let props = defineProps([
  "expenses",
  "categories",
  "date_expense",
  "date_expense_filtered",
]);
const itemsSelected = ref([]);

let headers = [
  { text: "DATE", value: "date_expense" },
  { text: "NAME", value: "name_expenses" },
  { text: "DESCRIPTION", value: "description" },
  { text: "SUB TOTAL", value: "sub_total", sortable: true },
  { text: "CATEGORY", value: "category_name" },
  { text: "Operation", value: "operation", width: 40 },
];
let rowsPerPage = 10;
const searchField = ["title", "content", "categories.name"];
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Dashboard
      </h2>
    </template>

    <Container>
      <div class="p-6 text-gray-900">You're logged in!</div>
      <!-- <p v-for="(expense, index) in props.expenses" :key="index">
        {{ expenses }}
      </p> -->
      <!-- {{  props.date_expense_filtered }} -->
      <ComplexDataTable
        :headers="headers"
        :datas="props.expenses"
        :dateFilter="date_expense_filtered"
        :rowsPerPage="rowsPerPage"
        :sortBy="sortBy"
        :sortType="sortType"
      />
    </Container>
  </AuthenticatedLayout>
</template>
