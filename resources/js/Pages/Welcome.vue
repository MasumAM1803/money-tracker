<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Container from '@/Components/Container/Container.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome" />

    <GuestLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <Container>
            <div class="p-6 text-gray-900">Welcome in [Name Of Web]</div>
        </Container>
    </GuestLayout>
</template>
