<script setup>
let props = defineProps(["data_a", "data_b"])

let options = {
  chart: {
    type: "bar",
  },
  colors: ["#31C48D", "#F05252"],
  xaxis: {
    categories: [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ],
  },
  plotOptions: {
    bar: {
      barHeight: "100%",
      horizontal: true,
    },
  },
  dataLabels: {
    enabled: true,
    style: {
      colors: ["#FFF"],
    },
    dropShadow: {
      enabled: true,
    },
    formatter: (val) => {
      return val.toString().replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1.");
    },
  },
  tooltip: {
    shared: true,
    intersect: false,
    y: {
      formatter: function (y) {
        if (typeof y !== "undefined") {
          return (
            "Rp. " + y.toString().replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1.")
          );
        }
        return y;
      },
    },
  },
  responsive: [
    {
      breakpoint: 1025,
      options: {
        chart: {
          height: "500px",
        },
      },
      breakpoint: 641,
      options: {
        chart: {
          height: "480px",
        },
      },
    },
  ],
};
let series = [
  {
    name: "Income",
    data: props.data_a,
  },
  {
    name: "Expense",
    data: props.data_b,
  },
];
</script>

<template>
  <apexchart :options="options" :series="series" height="600px"></apexchart>
</template>