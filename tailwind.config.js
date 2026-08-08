import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            colors: {
                paper: '#F7F5F1',
                ink: '#1C1F26',
                leaf: '#3A6B5C',
                stamp: '#C6522A',
            },
            fontFamily: {
                sans: ['Figtree', 'Inter', 'General Sans', ...defaultTheme.fontFamily.sans],
                mono: ['IBM Plex Mono', 'ui-monospace', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                receipt: '0 1px 3px rgba(28,31,38,0.08)',
            },
        },
    },

    plugins: [forms],
};
