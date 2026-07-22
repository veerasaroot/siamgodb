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
                sans: ['"IBM Plex Sans Thai"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#eef4fb',
                    100: '#d7e6f6',
                    200: '#aecbec',
                    300: '#7aa8dd',
                    400: '#4a83c9',
                    500: '#2a63ab',
                    600: '#1a477f',
                    700: '#163c6b',
                    800: '#132f52',
                    900: '#0f2440',
                },
                accent: {
                    DEFAULT: '#ea0c42',
                    600: '#c70839',
                },
                gold: '#ffb600',
                coral: '#f26b55',
                teal: '#00a0a9',
                sky: '#e9f4ff',
                ink: '#191e23',
            },
            boxShadow: {
                card: '0 1px 2px rgba(16, 36, 64, 0.04), 0 8px 24px rgba(16, 36, 64, 0.06)',
                cardHover: '0 4px 12px rgba(16, 36, 64, 0.08), 0 16px 40px rgba(16, 36, 64, 0.12)',
            },
        },
    },

    plugins: [forms],
};
