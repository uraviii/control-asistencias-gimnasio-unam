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
            keyframes: {
                'gradient-flow': {
                    '0%, 100%': { backgroundPosition: '0% 50%' },
                    '50%': { backgroundPosition: '100% 50%' },
                },
            },
            animation: {
                'gradient-flow': 'gradient-flow 15s ease infinite', // 15 segundos para un flujo suave
                 'pop-in': 'pop-in 0.5s ease-out forwards',
            },
            backgroundSize: {
                '400%': '400% 400%', // Más grande para un gradiente más suave
            }
        },
    },

    plugins: [forms],
};
