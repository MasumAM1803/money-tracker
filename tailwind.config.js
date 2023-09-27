const defaultTheme = require('tailwindcss/defaultTheme');
const colors = require("tailwindcss/colors");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        'node_modules/preline/dist/*.js',
        './node_modules/flowbite/**/*.js',
        "./src/**/*.{vue,js,ts,jsx,tsx}",
        './node_modules/vue-tailwind-datepicker/**/*.js'
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                "vtd-primary": colors.sky, // Light mode Datepicker color
                "vtd-secondary": colors.gray, // Dark mode Datepicker color
              },
        },
        screens: {
            '3xs': '240px',
            '2xs': '300px',
            'xs': '475px',
            ...defaultTheme.screens,
        }
    },

    plugins: [
        require('@tailwindcss/forms',),
        require('preline/plugin'),
        require('flowbite/plugin')({
            charts: true,
        }),
    ],
};
