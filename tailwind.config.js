/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                'brand-bg': '#F8FAFC',
                'brand-dark': '#0A1120',
                'brand-navy': '#070D19',
                'brand-blue': '#1D4ED8',
                'brand-electric': '#2563EB',
                'brand-accent': '#3B82F6',
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};

