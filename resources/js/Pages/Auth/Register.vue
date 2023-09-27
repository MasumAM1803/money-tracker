<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import Container from "@/Components/Container/Container.vue";
import BasicCard from "@/Components/Card/BasicCard.vue";
import InputError from "@/Components/Form/Input/InputError.vue";
import InputLabel from "@/Components/Form/Input/InputLabel.vue";
import PrimaryButton from "@/Components/Button/PrimaryButton.vue";
import TextInput from "@/Components/Form/Input/TextInput.vue";
import InputPassword from "@/Components/Form/Input/InputPassword.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { onMounted, ref, watch } from "vue";

const form = useForm({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
  terms: false,
});

let isShow = ref([]);

onMounted(() => {
  isShow.value = 1;
});

const submit = () => {
  form.post(route("register"), {
    onFinish: () => form.reset("password", "password_confirmation"),
  });
};

function hidePassword(isShow) {
  this.isShow = isShow;
}

</script>

<template>
  <GuestLayout>
    <Container>
      <Head title="Register" />

      <BasicCard class="mx-auto">
        <h1
          class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white"
        >
          Create your Account
        </h1>
        <form @submit.prevent="submit">
          <div>
            <InputLabel for="name" value="Name" />

            <TextInput
              id="name"
              type="text"
              class="mt-1 block w-full"
              v-model="form.name"
              required
              autofocus
              autocomplete="name"
            />

            <InputError class="mt-2" :message="form.errors.name" />
          </div>

          <div class="mt-4">
            <InputLabel for="email" value="Email" />

            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full"
              v-model="form.email"
              required
              autocomplete="username"
            />

            <InputError class="mt-2" :message="form.errors.email" />
          </div>

          <div class="mt-4">
            <InputLabel for="password" value="Password" />

            <!-- <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full"
              v-model="form.password"
              required
              autocomplete="new-password"
            /> -->
            <InputPassword :isShow="isShow" @isShow="hidePassword($event)">
              <input
                :type="isShow == 1 ? 'password' : 'text'"
                class="z-20 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                v-model="form.password"
                required
                autocomplete="new-password"
              />
            </InputPassword>
            <InputError class="mt-2" :message="form.errors.password" />
          </div>

          <div class="mt-4">
            <InputLabel for="password_confirmation" value="Confirm Password" />

            <!-- <TextInput
              id="password_confirmation"
              type="password"
              class="mt-1 block w-full"
              v-model="form.password_confirmation"
              required
              autocomplete="new-password"
            /> -->
            <InputPassword :isShow="isShow" @isShow="hidePassword($event)">
              <input
                :type="isShow == 1 ? 'password' : 'text'"
                class="z-20 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                v-model="form.password_confirmation"
                required
                autocomplete="new-password"
              />
            </InputPassword>
            <InputError
              class="mt-2"
              :message="form.errors.password_confirmation"
            />
          </div>

          <div class="flex items-center justify-end mt-4">
            <Link
              :href="route('login')"
              class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Already registered?
            </Link>

            <PrimaryButton
              class="ml-4"
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              Register
            </PrimaryButton>
          </div>
        </form>
      </BasicCard>
    </Container>
  </GuestLayout>
</template>
