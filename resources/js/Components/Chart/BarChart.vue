<script setup>
let options = {
  chart: {
    type: "bar",
  },
  colors: ['#31C48D', '#F05252'],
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
      4200000, 4200000, 4200000, 4200000, 4200000, 4200000, 4200000, 4200000,
      4200000, 4200000, 4200000, 4200000,
    ],
  },
  {
    name: "Expense",
    data: [
      2800000, 2500000, 2200000, 2100000, 2000000, 2600000, 2300000, 2250000,
      2100000, 2450000, 2351346, 2700000,
    ],
  },
];
</script>

<template>
  <apexchart :options="options" :series="series" height="600px"></apexchart>
</template>