<script setup>
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Add Expense
      </h2>
    </template>

    <Container>
      <form @submit.prevent="submit">
        <div class="relative z-0 w-full mb-6 group">
          <input
            type="text"
            name="title"
            id="title"
            class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
            placeholder=""
            required
            v-model="form.title"
          />
          <label
            for="title"
            class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6"
            >Title</label
          >
        </div>
        <div class="grid md:grid-cols-3 md:gap-6">
          <div class="relative z-0 w-full mb-6 group">
            <label
              for="category_id"
              class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >Select Category</label
            >
            <select
              id="category_id"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              v-model="form.category_id"
            >
              <option value="">Choose a category</option>
              <option
                v-for="(category, index) in props.categories"
                :key="index"
                :value="category.id"
              >
                {{ category.name }}
              </option>
            </select>
          </div>
          <div class="relative z-10 w-full mb-6 group">
            <label
              for="tag_id"
              class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              >Select Tag</label
            >

            <button
              id="dropdownTagButton"
              data-dropdown-toggle="dropdownTag"
              class="inline-flex items-center justify-between bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
              type="button"
            >
              Choose a Tag
              <svg
                class="w-2.5 h-2.5 ml-2.5 text-gray-500"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 10 6"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="m1 1 4 4 4-4"
                />
              </svg>
            </button>

            <!-- Dropdown menu -->
            <div
              id="dropdownTag"
              class="z-10 hidden bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            >
              <ul
                class="h-48 px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
                aria-labelledby="dropdownTagButton"
              >
                <li v-for="(item, index) in props.tags" :key="index">
                  <div
                    class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600"
                  >
                    <input
                      :id="item.id"
                      :value="item.id"
                      type="checkbox"
                      class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
                      v-model="form.tag_id"
                    />
                    <label
                      :for="item.id"
                      class="w-full ml-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"
                      >{{ item.tag }}</label
                    >
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="relative z-0 w-full mb-6 group">
            <label
              class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
              for="images"
              >Upload Image Banner</label
            >
            <input
              class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
              id="images"
              name="images"
              type="file"
              accept="image/*"
              @change="onFileChange"
            />
          </div>
        </div>
        <div class="relative z-0 w-full mb-6 group">
          <ckeditor
            id="editor"
            :editor="editor"
            v-model="form.content"
            :config="editorConfig"
          ></ckeditor>
        </div>
        <div class="relative z-0 w-fit mb-6 group">
          <label
            for="is_draft"
            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
            >Publish or Draft</label
          >
          <select
            id="is_draft"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            v-model="form.is_draft"
          >
            <option value="1">Publish</option>
            <option value="0">Draft</option>
          </select>
        </div>
        <div class="flex md:flex-row flex-col md:gap-6 gap-4">
          <!-- <button
                @click="draftPost(1)"
                class="text-white bg-orange-500 hover:bg-orange-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
              >
                Draft
              </button> -->
          <button
            type="submit"
            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
          >
            Save
          </button>
          <CancelButton />
        </div>
      </form>
    </Container>
  </AuthenticatedLayout>
</template>