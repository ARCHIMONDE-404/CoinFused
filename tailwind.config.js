import defaultTheme from 'tailwindcss/defaultTheme';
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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                plum: {
                    50: '#FAF7FF',
                    100: '#F2EAFF',
                    200: '#E5D5FE',
                    300: '#D1B3FC',
                    400: '#B085F5',
                    500: '#8B6CE8',
                    600: '#724FD6',
                    700: '#5D3CB8',
                    800: '#462C8A',
                    900: '#2A1B52',
                },
            },
        },
    },

    plugins: [forms],
};
