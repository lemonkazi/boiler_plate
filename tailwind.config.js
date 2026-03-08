/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",
    content: [
        "./index.html",
        "./resources/**/*.{vue,js,ts,jsx,tsx,blade.php}",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['Inter', 'sans-serif'],
            },
            colors: {
                brand: '#BE185D',
                'brand-dk': '#9D174D',
                'brand-lt': '#FCE7F3',
                leaf: '#15803D',
                dark: '#111827',
                muted: '#6B7280',
                /* footer navy matching screenshot */
                navy: '#0B1220',
                'navy-2': '#0D1526',
                /* projects page */
                primary: '#8b227c',
                secondary: '#009640',
                'background-light': '#f6f6f8',
                'background-dark': '#101622',
                "brand-purple": "#9d248e",
            },
            maxWidth: { site: '1100px' },
            borderRadius: {
                DEFAULT: '0.25rem',
                lg: '0.5rem',
                xl: '0.75rem',
                full: '9999px',
            },
        },
    },
    plugins: [],
};
