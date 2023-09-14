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

let routeName = {
    create: "expenses.create",
    detail: "expenses.show",
    edit: "expenses.edit",
    destroy: "expenses.destroy",
}

const itemsSelected = ref([]);

let headers = [
  { text: "DATE", value: "date_expense", sortable: true },
  { text: "NAME", value: "name_expenses" },
  { text: "DESCRIPTION", value: "description" },
  { text: "SUB TOTAL", value: "sub_total", sortable: true },
  { text: "CATEGORY", value: "category_name" },
  { text: "Operation", value: "operation", width: 40 },
];
let rowsPerPage = 10;
const searchField = ["name_expenses", "category_name"];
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
      <ComplexDataTable
        :headers="headers"
        :datas="props.expenses"
        :rowsPerPage="rowsPerPage"
        :dateFilter="date_expense_filtered"
        :categories="categories"
        :searchField="searchField"
        :sortBy="sortBy"
        :sortType="sortType"
        :routeName="routeName"
      />
    </Container>
  </AuthenticatedLayout>
</template>
