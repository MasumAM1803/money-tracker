import { ref, onMounted } from "vue";
import axios from "axios";

const apiURL = "http://127.0.0.1:8000/api/expenses?user_id=6"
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