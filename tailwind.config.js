/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                'poppins': ['Poppins']
            },
            colors: {
                blue: '#253873',
                bluelight: '#CFE8F4',
                green: '#67A28F',
                greenlight: '#CDE9E0',
                dark: '#011E3E',
                gray: '#FAFAFA',
            },
        },
    },
    plugins: [],
}

