<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import Container from "@/Components/Container/Container.vue";
import { Head } from "@inertiajs/vue3";
import { ref, onMounted } from "vue";
import axios from "axios";

const apiURL = "http://127.0.0.1:8000/api/expenses"
const expenses = ref([])

onMounted(() => {
  axios.get(apiURL)
  .then((res) => {
    expenses.value = res.data.data
  })
  .catch((error) => {
    console.log(error.res.data)
  })
});
</script>

<template>
  <Head title="Welcome" />

  <GuestLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Dashboard
      </h2>
    </template>

    <Container>
      <div class="p-6 text-gray-900">Welcome in [Name Of Web]</div>
      <p v-for="(expense, index) in expenses" :key="index">
        {{ expense.id }} | {{ expense.expense_id }}
      </p>
      <!-- <p>{{ expenses }}</p> -->
    </Container>
  </GuestLayout>
</template>
