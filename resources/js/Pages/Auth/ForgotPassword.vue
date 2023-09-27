<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import Container from "@/Components/Container/Container.vue";
import BasicCard from "@/Components/Card/BasicCard.vue";
import InputError from "@/Components/Form/Input/InputError.vue";
import InputLabel from "@/Components/Form/Input/InputLabel.vue";
import PrimaryButton from "@/Components/Button/PrimaryButton.vue";
import TextInput from "@/Components/Form/Input/TextInput.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

defineProps({
  status: String,
});

const form = useForm({
  email: "",
});

const submit = () => {
  form.post(route("password.email"));
};
</script>

<template>
  <GuestLayout>
    <Container>
      <Head title="Forgot Password" />

      <BasicCard class="mx-auto">
        <h1
          class="mb-1 text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white"
        >
          Forgot your password?
        </h1>
        <p class="font-light text-gray-500 dark:text-gray-400">
          Don't fret! Just type in your email and we will send you a code to
          reset your password!
        </p>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
          Remember your password?
          <Link
            :href="route('login')"
            class="ml-1 underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Sign in here
          </Link>
        </p>
        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
          {{ status }}
        </div>

        <form @submit.prevent="submit">
          <div>
            <InputLabel for="email" value="Email" />

            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full"
              v-model="form.email"
              required
              autofocus
              autocomplete="username"
            />

            <InputError class="mt-2" :message="form.errors.email" />
          </div>

          <div class="flex items-center justify-end mt-4">
            <PrimaryButton
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              Email Password Reset Link
            </PrimaryButton>
          </div>
        </form>
      </BasicCard>
    </Container>
  </GuestLayout>
</template>
