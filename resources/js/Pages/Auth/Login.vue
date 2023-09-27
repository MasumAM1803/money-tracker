<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import Container from "@/Components/Container/Container.vue";
import BasicCard from "@/Components/Card/BasicCard.vue";
import Checkbox from "@/Components/Form/Checkbox/Checkbox.vue";
import InputError from "@/Components/Form/Input/InputError.vue";
import InputLabel from "@/Components/Form/Input/InputLabel.vue";
import PrimaryButton from "@/Components/Button/PrimaryButton.vue";
import TextInput from "@/Components/Form/Input/TextInput.vue";
import InputPassword from "@/Components/Form/Input/InputPassword.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { onMounted, ref, watch } from "vue";

defineProps({
  canResetPassword: Boolean,
  status: String,
});

const form = useForm({
  email: "",
  password: "",
  remember: false,
});

let isShow = ref([]);

onMounted(() => {
  isShow.value = 1;
});

const submit = () => {
  form.post(route("login"), {
    onFinish: () => form.reset("password"),
  });
};

function hidePassword(isShow) {
  this.isShow = isShow;
}
</script>

<template>
  <GuestLayout>
    <Container>
      <Head title="Log in" />

      <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
        {{ status }}
      </div>

      <BasicCard class="mx-auto">
        <h1
          class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white"
        >
          Sign in to your account
        </h1>

        <div class="block mt-4">
          <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Don't have an account yet?
            <Link
              v-if="canResetPassword"
              :href="route('register')"
              class="ml-1 text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Sign up here
            </Link>
          </p>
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

          <div class="mt-4">
            <div class="flex justify-between items-center mb-1">
              <InputLabel for="password" value="Password" />
              <Link
                v-if="canResetPassword"
                :href="route('password.request')"
                class="text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                Forgot your password?
              </Link>
            </div>
            <!-- <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full"
              v-model="form.password"
              required
              autocomplete="current-password"
            /> -->
            <InputPassword :isShow="isShow" @isShow="hidePassword($event)">
              <input
                :type="isShow == 1 ? 'password' : 'text'"
                class="z-20 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                v-model="form.password"
                required
                autocomplete="current-password"
              />
            </InputPassword>

            <InputError class="mt-2" :message="form.errors.password" />
          </div>

          <div class="block mt-4">
            <label class="flex items-center">
              <Checkbox name="remember" v-model:checked="form.remember" />
              <span class="ml-2 text-sm text-gray-600">Remember me</span>
            </label>
          </div>

          <div class="flex items-center justify-end mt-4">
            <!-- <Link
              v-if="canResetPassword"
              :href="route('password.request')"
              class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Forgot your password?
            </Link> -->

            <PrimaryButton
              class="w-full text-center"
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              Log in
            </PrimaryButton>
          </div>
        </form>
      </BasicCard>
    </Container>
  </GuestLayout>
</template>
