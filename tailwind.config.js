const colors = require('tailwindcss/colors');

const gray = {
    50: '#f4f6f8',
    100: '#e4e8ec',
    200: '#cbd2d9',
    300: '#919ea8',
    400: '#64727e',
    500: '#424e58',
    600: '#263038',
    700: '#1a2127',
    800: '#12171b',
    900: '#0d1114',
};

module.exports = {
    content: [
        './resources/scripts/**/*.{js,ts,tsx}',
    ],
    theme: {
        extend: {
            fontFamily: {
                header: ['"IBM Plex Sans"', '"Roboto"', 'system-ui', 'sans-serif'],
            },
            colors: {
                black: '#080a0c',
                obsidian: '#0b0e11',
                forest: {
                    500: '#16a34a',
                    600: '#15803d',
                    700: '#166534',
                    900: '#14532d',
                },
                primary: colors.emerald,
                emerald: colors.emerald,
                gray: gray,
                neutral: gray,
                cyan: colors.emerald,
            },
            fontSize: {
                '2xs': '0.625rem',
            },
            transitionDuration: {
                250: '250ms',
            },
            borderColor: theme => ({
                default: theme('colors.neutral.400', 'currentColor'),
            }),
        },
    },
    plugins: [
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/forms')({
            strategy: 'class',
        }),
    ]
};
