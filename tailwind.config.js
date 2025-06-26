import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import daisyui from 'daisyui';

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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#e6f0ff',
                    100: '#b3d1ff',
                    200: '#80b3ff',
                    300: '#4d94ff',
                    400: '#1a75ff',
                    500: '#004AAD', // Main primary color
                    600: '#00408f',
                    700: '#003571',
                    800: '#002a5a',
                    900: '#001f42',
                },
                secondary: {
                    50: '#e6f7fb',
                    100: '#b3e7f3',
                    200: '#80d8ec',
                    300: '#5DCAE9', // Main secondary color
                    400: '#3ab8e0',
                    500: '#2ca7cf',
                    600: '#258bb0',
                    700: '#1e6f8c',
                    800: '#175368',
                    900: '#0f3744',
                },
                accent: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                },
            },
        },
    },

    plugins: [forms, daisyui],

    // DaisyUI config
    daisyui: {
        themes: [
            {
                savaclean: {
                    "primary": "#004AAD",
                    "secondary": "#5DCAE9", 
                    "accent": "#0ea5e9",
                    "neutral": "#3d4451",
                    "base-100": "#ffffff",
                    "info": "#3abff8",
                    "success": "#36d399",
                    "warning": "#fbbd23",
                    "error": "#f87272",
                },
            },
            "light",
        ],
        base: true,
        styled: true,
        utils: true,
    },
};
