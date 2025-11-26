// import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';
import aspectRatio from '@tailwindcss/aspect-ratio';
import containerQueries from '@tailwindcss/container-queries';

const { createThemes } = require('tw-colors');

const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/**/**/*.blade.php',
        './resources/views/**/**/**/*.blade.php',
    ],

    theme: {
        screens: {
            'xs': '475px',
            'sm': '640px',
            'md': '768px',
            'lg': '992px',
            'xl': '1300px',
            'xxl': '1600px',
        },
        extend: {
            fontFamily: {
                sans: ['Roboto', ...defaultTheme.fontFamily.sans],
                // sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                kanit: 'Kanit, Arial, sans serif',
                // Roboto: 'Roboto, sans serif',
                Nunito: 'Nunito, sans serif',
            },
            colors: {
                black: '#000000',
                blue: {
                    // global: '#336699',
                    global: '#2D80D2',
                    globalHover: '#2466A8'
                },
                gray: {
                    global: '#C1C1C0',
                }
            },
            objectPosition: {
                'x25': '25% 50%',
                'x75': '75% 50%',
            },
        },
    },

    plugins: [
        forms,
        typography,
        aspectRatio,
        containerQueries,
        createThemes({
            light: {
                'color-primary': '#ffffff',
                'color-primaryHover': '#F2F2F2',
                'color-complementary': '#F3F4F6', //'rgb(243, 244, 246)',
                'color-complementaryHover': '#F2F2F2',
                'color-card': '#ffffff',
                'font-color': 'rgb(31, 41, 55)'
            },
            dark: {
                'color-accent': '#EEEEEE',
                'color-primary': '#31363F',
                'color-primaryHover': '#3F444D',
                'color-complementary': '#222831',
                'color-complementaryHover': '#2A323D',
                'color-card': '#111827',
                // 'font-color': '#ffffff'
                'font-color': 'rgb(231, 232, 242)'
                // el mismo en hex #E7E8F2

            }
        })
    ],
};
