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
            ink: '#0F2236',
            'ink-soft': '#1B4079',

            primary: '#4E6A24',
            'primary-soft': '#E7ECD9',

            saffron: '#E2791F',
            'saffron-soft': '#FBE4CC',

            danger: '#B23B3A',
            'danger-soft': '#F6DEDD',

            violet: '#6E5B9A',
            'violet-soft': '#ECE7F6',

            paper: '#F6F4EE',
            surface: '#FFFFFF',
            'surface-soft': '#FBFAF6',

            line: '#DFDCD1',

            text: '#182229',
            muted: '#647178',
        },

        fontFamily: {
            display: [
                '"Instrument Serif"',
                'Georgia',
                'serif'
            ],
        },

        boxShadow: {
            glass:
                '0 20px 44px -22px rgba(15, 34, 54, 0.38)',
        },
    },
},

    plugins: [forms],
};
