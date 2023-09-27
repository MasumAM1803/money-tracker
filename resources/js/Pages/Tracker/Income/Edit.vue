<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Container from "@/Components/Container/Container.vue";
import CancelButton from "@/Components/Button/CancelButton.vue";
import axios from "axios";
import { Head, useForm } from "@inertiajs/vue3";
import { onMounted, ref } from "vue";

let apiURL = "http://127.0.0.1:8000/api/incomes/";
let props = defineProps(["user_id", "id", "categories"]);
let income = ref([]);
const form = useForm({
  name: "",
  sub_total: 0,
  category_id: "",
  date: "",
  description: "",
  user_id: props.user_id,
});

onMounted(() => {
  axios
    .get(apiURL + props.id)
    .then((res) => {
      income.value = res.data.data[0];
      form.name = income.value.name;
      form.sub_total = income.value.sub_total;
      form.category_id = income.value.category_id;
      form.date = income.value.date;
      form.description = income.value.description;
      //   console.log(income);
    })
    .catch((error) => {
      console.log(error.res.data);
    });
});

const submit = () => {
  form.post(route("incomes.update", props.id), {
    onFinish: () => form.reset(),
  });
};

function clearInput() {
  form.date = "";
}
</script>

<template>
  <Head title="Edit Income" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Edit Income
      </h2>
    </template>

    <Container class="">
      <div class="pb-32">
        <h2 class="mb-14 text-xl font-bold text-gray-900 dark:text-white">
          Add a new Income
        </h2>
        <form @submit.prevent="submit">
          <input
            type="text"
            name="user_id"
            id="user_id"
            class="hidden"
            placeholder=""
            v-model="form.user_id"
          />
          <div class="relative z-0 w-full mb-6 group">
            <label
              for="name"
              class="font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -z-10 origin-[0] left-0 text-blue-600 dark:text-blue-500 scale-75 -translate-y-6"
              >Title</label
            >
            <input
              type="text"
              name="name"
              id="name"
              v-model="form.name"
              class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
              placeholder=""
              required
            />
          </div>
          <div class="relative z-0 w-full mb-6 group">
            <label
              for="sub_total"
              class="font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -z-10 origin-[0] left-0 text-blue-600 dark:text-blue-500 scale-75 -translate-y-6"
              >Price</label
            >
            <input
              type="number"
              name="sub_total"
              id="sub_total"
              v-model="form.sub_total"
              class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
              placeholder=""
              required
            />
          </div>
          <div class="grid md:grid-cols-3 md:gap-6">
            <div class="relative z-0 w-full mb-6 group">
              <label
                for="countries"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                >Select an option</label
              >
              <select
                id="countries"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                v-model="form.category_id"
              >
                <option value="">Choose a Category</option>
                <option
                  v-for="(item, index) in props.categories"
                  :key="index"
                  :value="item.id"
                >
                  {{ item.name }}
                </option>
              </select>
            </div>
            <div class="relative z-0 w-full mb-6">
              <label
                for="date"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                >Pick Date</label
              >
              <div class="relative">
                <vue-tailwind-datepicker as-single v-model="form.date">
                  <div class="relative">
                    <input
                      type="text"
                      placeholder="YYYY-MM-DD HH:mm:ss"
                      class="z-20 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                      v-model="form.date"
                    />
                  </div>
                </vue-tailwind-datepicker>
                <button
                  :class="form.date == '' ? 'hidden' : 'block'"
                  type="button"
                  @click="clearInput()"
                  class="absolute inset-y-0 right-0 flex items-center pr-4"
                >
                  <svg
                    class="w-3 h-3 text-gray-400 hover:text-gray-500"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 14 14"
                  >
                    <path
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
          <div class="mb-6 sm:col-span-2">
            <label
              for="description"
              class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >Description</label
            >
            <textarea
              id="description"
              v-model="form.description"
              rows="6"
              class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
              placeholder="Your description here"
              style="resize: none"
            ></textarea>
          </div>
          <div class="flex md:flex-row flex-col md:gap-6 gap-4">
            <button
              type="submit"
              class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
            >
              Save
            </button>
            <CancelButton />
          </div>
        </form>
      </div>
    </Container>
  </AuthenticatedLayout>
</template>