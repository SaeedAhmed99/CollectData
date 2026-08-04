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
                sans: ['Cairo', 'Tajawal', 'Segoe UI', 'sans-serif'],
                display: ['"Readex Pro"', 'Cairo', 'sans-serif'],
            },

            colors: {
                // كحلي رسمي — الهوية الأساسية
                navy: {
                    50: '#f3f6fa',
                    100: '#e4ebf4',
                    200: '#c6d5e8',
                    300: '#96b1d3',
                    400: '#5f87b8',
                    500: '#3d689e',
                    600: '#2d5083',
                    700: '#26426a',
                    800: '#1b3050',
                    900: '#132339',
                    950: '#0c1727',
                },
                // ذهبي — لون التمييز
                gold: {
                    50: '#fdf9ed',
                    100: '#f8efcd',
                    200: '#f0dc98',
                    300: '#e6c25f',
                    400: '#dcaa38',
                    500: '#c9a961',
                    600: '#ac7b1c',
                    700: '#8a5c19',
                    800: '#72491b',
                    900: '#613d1a',
                },
                sand: {
                    50: '#faf9f6',
                    100: '#f4f2ec',
                    200: '#e8e4d8',
                },
            },

            boxShadow: {
                card: '0 1px 3px 0 rgb(19 35 57 / 0.06), 0 8px 24px -8px rgb(19 35 57 / 0.10)',
                'card-hover': '0 4px 12px 0 rgb(19 35 57 / 0.08), 0 16px 40px -12px rgb(19 35 57 / 0.18)',
            },

            borderRadius: {
                xl2: '1rem',
            },
        },
    },

    plugins: [forms],
};
