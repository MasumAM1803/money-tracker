<script setup>
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';

let apiURL = "http://127.0.0.1:8000/api/expenses/"
let props = defineProps(['id', 'categories']);
let expense = ref([]);

onMounted(() => {
    axios.get(apiURL + props.id)
    .then((res) => {
        expense.value = res.data.data[0];
        console.log(expense)
    })
    .catch((error) => {
        console.log(error.res.data)
    })
})
</script>

<template>
    <Head title="Edit Expense" />

    <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Edit Expense
      </h2>
    </template>

    <Container class="">
        <p>{{ expense }}</p>
    </Container>
    </AuthenticatedLayout>
</template>