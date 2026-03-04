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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    blue: '#2E8EEA',
                    'blue-dark': '#1d6fc4',
                    'blue-light': '#e8f2fd',
                    orange: '#FF892B',
                    'orange-light': '#fff4eb',
                    purple: '#8B2CE2',
                    'purple-light': '#f3e8fd',
                    yellow: '#FFA500',
                    dark: '#333333',
                },
            },
        },
    },

    plugins: [forms],
};
