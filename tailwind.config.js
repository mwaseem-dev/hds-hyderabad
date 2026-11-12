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
            colors: {
                charcoal: {
                    DEFAULT: '#1c2630',
                    50: '#f5f7f9',
                    100: '#e5e9ee',
                    200: '#cbd4dc',
                    700: '#263442',
                    800: '#1c2630',
                    900: '#131b22',
                    950: '#0b1015',
                },
                'brand-yellow': {
                    DEFAULT: '#ffc21a',
                    hover: '#e6ac0e',
                    light: '#fff4d6',
                },
                cream: {
                    DEFAULT: '#fbf9f3',
                    card: '#ffffff',
                    border: '#ede9dd',
                },
                'teal-accent': {
                    DEFAULT: '#0d6b63',
                    hover: '#09534d',
                    light: '#e6f3f1',
                },
                'brand-sky': {
                    DEFAULT: '#38bdf8',
                    deep: '#0284c7',
                    dark: '#0369a1',
                    light: '#f0f9ff',
                    tint: '#e0f2fe',
                },
                'brand-red': {
                    DEFAULT: '#ef4444',
                    hover: '#dc2626',
                    light: '#fef2f2',
                },
                'brand-purple': {
                    DEFAULT: '#a78bfa',
                    deep: '#7c3aed',
                    light: '#f5f3ff',
                    tint: '#ede9fe',
                },
            },
            fontFamily: {
                sans: ['Mulish', ...defaultTheme.fontFamily.sans],
                heading: ['Archivo', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
