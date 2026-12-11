import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                display: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            },
            colors: {
                masjid: {
                    50: '#ecf6f0',
                    100: '#d3ebdc',
                    200: '#b5dcc5',
                    600: '#198754',
                    700: '#146c43',
                    800: '#0f5132',
                    900: '#0b3d2e',
                },
                gold: {
                    300: '#e6d29a',
                    400: '#d9b866',
                    500: '#c9a24b',
                    600: '#a8842f',
                },
                ivory: '#f8f5ec',
            },
        },
    },

    plugins: [forms],
};
