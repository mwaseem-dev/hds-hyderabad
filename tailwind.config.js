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
                hds: {
                    bg: '#f4fbff',
                    card: '#ffffff',
                    ink: '#0f2a47',
                    navy: '#0f2a47',
                    muted: '#47607a',
                    line: '#d6e8f4',
                    sky: '#8fd3f4',
                    sky2: '#d9f1fd',
                    red: '#d7262e',
                    'red-hover': '#b51b22',
                    sun: '#ffc21a',
                    'sun-hover': '#e6ac0e',
                    'sun-shadow': '#d99f00',
                    wa: '#14773d',
                    'wa-hover': '#105e30',
                    'wa-light': '#1faa59',
                    'wa-shadow': '#0e522a',
                    pastel: {
                        blue: '#cfeefc',
                        yellow: '#ffe9a8',
                        green: '#d4f5dc',
                        pink: '#ffd9e2',
                    },
                },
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
                    DEFAULT: '#d7262e',
                    hover: '#b51b22',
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
                sans: ['Nunito', 'system-ui', '-apple-system', '"Segoe UI"', 'Roboto', 'sans-serif'],
                heading: ['"Baloo 2"', '"Arial Rounded MT Bold"', 'system-ui', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};
