/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Filament/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                display: ['Space Grotesk', 'Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
            },
            colors: {
                broadcast: {
                    950: '#040914',
                    900: '#071124',
                    800: '#0d1b36',
                    700: '#14274c',
                    600: '#1f3a6e',
                },
                crimson: {
                    500: '#e11d48',
                    600: '#dc2626',
                    700: '#b91c1c',
                },
                gold: {
                    400: '#facc15',
                    500: '#eab308',
                },
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                pulseRing: {
                    '0%': { transform: 'scale(0.85)', opacity: '0.9' },
                    '70%': { transform: 'scale(1.8)', opacity: '0' },
                    '100%': { transform: 'scale(1.8)', opacity: '0' },
                },
            },
            animation: {
                marquee: 'marquee 75s linear infinite',
                'pulse-ring': 'pulseRing 1.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite',
            },
        },
    },
    plugins: [],
};
