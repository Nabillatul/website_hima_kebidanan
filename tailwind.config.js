/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Palet warna HIMA Kebidanan
                navy: {
                    50:  '#f0f4ff',
                    100: '#e0eaff',
                    200: '#c7d7fe',
                    300: '#a4baf9',
                    400: '#7b93f4',
                    500: '#5569ec',
                    600: '#3d4ae0',
                    700: '#2f38cc',
                    800: '#2b31a7',
                    900: '#1e2266',
                    950: '#0f1240',
                    DEFAULT: '#1e2266',
                },
                pink: {
                    DEFAULT: '#e91e8c',
                    light: '#ff6bb5',
                    dark: '#c01475',
                    50: '#fff0f8',
                    100: '#ffe3f3',
                    200: '#ffc6e7',
                    300: '#ff95d1',
                    400: '#ff53b3',
                    500: '#e91e8c',
                    600: '#d01078',
                    700: '#ac0a63',
                    800: '#8f0d52',
                    900: '#760f47',
                },
                cream: {
                    DEFAULT: '#FFF8F0',
                    dark: '#F5EDE0',
                    50: '#fffcf9',
                    100: '#FFF8F0',
                    200: '#F5EDE0',
                    300: '#EDD9C3',
                },
            },
            fontFamily: {
                sans: ['Poppins', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'float-delayed': 'float 6s ease-in-out 2s infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
