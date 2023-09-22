<script setup>
let props = defineProps(["data_a", "data_b"])

console.log(props.data_a)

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
    data: [
      { x: "Jan", y: 4200000 },
      { x: "Feb", y: 4200000 },
      { x: "Mar", y: 4200000 },
      { x: "Apr", y: 4200000 },
      { x: "May", y: 4200000 },
      { x: "Jun", y: 4200000 },
      { x: "Jul", y: 4200000 },
      { x: "Aug", y: 4200000 },
      { x: "Sep", y: 4200000 },
      { x: "Oct", y: 4200000 },
      { x: "Nov", y: 4200000 },
      { x: "Dec", y: 4200000 },
    ],
  },
  {
    name: "Expense",
    // data: props.data_a,
    data: [
      { x: "Jan", y: 2800000 },
      { x: "Feb", y: 2500000 },
      { x: "Mar", y: 2200000 },
      { x: "Apr", y: 2100000 },
      { x: "May", y: 2000000 },
      { x: "Jun", y: 2600000 },
      { x: "Jul", y: 2250000 },
      { x: "Aug", y: 2100000 },
      { x: "Sep", y: 2450000 },
      { x: "Oct", y: 2351346 },
      { x: "Nov", y: 2700000 },
      { x: "Dec", y: 2300000 },
    ],
  },
];
</script>

<template>
  <apexchart :options="options" :series="series" height="600px"></apexchart>
</template>