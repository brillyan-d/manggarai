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
                sans: ['Lato', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                primary: '#7C9A92', // Sage Green from image
                'primary-dark': '#5e7670',
                'primary-light': '#a3beb7', // Lighter sage
                secondary: '#F5F7F5', // Very light background specific to image
                accent: '#4A4A4A', // Dark grey text
            }
        },
    },

    plugins: [forms],
};
