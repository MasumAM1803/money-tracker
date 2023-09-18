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
};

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
      <div class="border-b border-gray-200 dark:border-gray-700">
        <nav
          class="flex justify-center space-x-2"
          aria-label="Tabs"
          role="tablist"
        >
          <button
            type="button"
            class="hs-tab-active:font-semibold hs-tab-active:border-blue-600 hs-tab-active:text-blue-600 py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 hover:text-blue-600 active"
            id="tabs-with-icons-item-1"
            data-hs-tab="#tabs-with-icons-1"
            aria-controls="tabs-with-icons-1"
            role="tab"
          >
            <svg
              class="hs-tab-active:text-blue-600 dark:hs-tab-active:text-blue-600 w-3.5 h-3.5 text-gray-400 dark:text-gray-600"
              aria-hidden="true"
              xmlns="http://www.w3.org/2000/svg"
              fill="currentColor"
              viewBox="0 0 14 20"
            >
              <path
                d="M13.383.076a1 1 0 0 0-1.09.217L11 1.586 9.707.293a1 1 0 0 0-1.414 0L7 1.586 5.707.293a1 1 0 0 0-1.414 0L3 1.586 1.707.293A1 1 0 0 0 0 1v18a1 1 0 0 0 1.707.707L3 18.414l1.293 1.293a1 1 0 0 0 1.414 0L7 18.414l1.293 1.293a1 1 0 0 0 1.414 0L11 18.414l1.293 1.293A1 1 0 0 0 14 19V1a1 1 0 0 0-.617-.924ZM10 15H4a1 1 0 1 1 0-2h6a1 1 0 0 1 0 2Zm0-4H4a1 1 0 1 1 0-2h6a1 1 0 1 1 0 2Zm0-4H4a1 1 0 0 1 0-2h6a1 1 0 1 1 0 2Z"
              />
            </svg>
            Expenses
          </button>
          <button
            type="button"
            class="hs-tab-active:font-semibold hs-tab-active:border-blue-600 hs-tab-active:text-blue-600 py-4 px-1 inline-flex items-center gap-2 border-b-[3px] border-transparent text-sm whitespace-nowrap text-gray-500 hover:text-blue-600"
            id="tabs-with-icons-item-2"
            data-hs-tab="#tabs-with-icons-2"
            aria-controls="tabs-with-icons-2"
            role="tab"
          >
            <svg
              class="hs-tab-active:text-blue-600 dark:hs-tab-active:text-blue-600 w-3.5 h-3.5 text-gray-400 dark:text-gray-600"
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
                d="M11.905 1.316 15.633 6M18 10h-5a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h5m0-5a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1m0-5V7a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h15a1 1 0 0 0 1-1v-3m-6.367-9L7.905 1.316 2.352 6h9.281Z"
              />
            </svg>
            Incomes
          </button>
        </nav>
      </div>

      <!-- TABS CONTENT -->
      <div class="mt-3">
        <div
          id="tabs-with-icons-1"
          role="tabpanel"
          aria-labelledby="tabs-with-icons-item-1"
        >
          <ComplexDataTable
            :headers="headers"
            :datas="props.expenses"
            :rowsPerPage="rowsPerPage"
            :dateFilter="date_expense_filtered"
            :categories="categories"
            :searchField="searchField"
            :routeName="routeName"
          />
        </div>
        <div
          id="tabs-with-icons-2"
          class="hidden"
          role="tabpanel"
          aria-labelledby="tabs-with-icons-item-2"
        >
          <p class="text-gray-500 dark:text-gray-400">
            This is the
            <em class="font-semibold text-gray-800 dark:text-gray-200"
              >second</em
            >
            item's tab body.
          </p>
        </div>
      </div>
    </Container>
  </AuthenticatedLayout>
</template>
