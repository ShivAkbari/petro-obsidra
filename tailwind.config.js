const colors = require('tailwindcss/colors');

const gray = {
    50: '#FFFFFF',
    100: '#F5F3FA',
    200: '#E5D9FF',
    300: '#92909F',
    400: '#5E5C6B',
    500: '#323045',
    600: '#242333',
    700: '#101019',
    800: '#0B0B12',
    900: '#08080D',
};

const violetAccent = {
    50: '#F5F3FA',
    100: '#E5D9FF',
    200: '#D4BFFF',
    300: '#C4A7FF',
    400: '#A879FF',
    500: '#7950D8',
    600: '#653EC2',
    700: '#4F2DA3',
    800: '#2E1B5E',
    900: '#161224',
    950: '#110D1C',
};

module.exports = {
    content: [
        './resources/scripts/**/*.{js,ts,tsx}',
    ],
    theme: {
        extend: {
            fontFamily: {
                header: ['"Inter"', '"IBM Plex Sans"', 'system-ui', 'sans-serif'],
                sans: ['"Inter"', '"IBM Plex Sans"', 'system-ui', 'sans-serif'],
            },
            colors: {
                black: '#030305',
                obsidian: {
                    surface: '#030305',
                    secondary: '#08080D',
                    card: '#0B0B12',
                    high: '#101019',
                    border: '#242333',
                    outline: '#323045',
                },
                primary: violetAccent,
                violet: violetAccent,
                emerald: {
                    ...colors.emerald,
                    400: '#42D6A0',
                    500: '#42D6A0',
                    600: '#2EB886',
                    700: '#23946B',
                    950: '#0A221A',
                },
                gray: gray,
                neutral: gray,
                cyan: violetAccent,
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
