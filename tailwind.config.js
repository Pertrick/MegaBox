const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', 'serif'],
            },
            maxWidth: {
                'screen-xl': '75rem',
                'screen-2xl': '83.75rem',
            },
            boxShadow: {
                'cause-shadow': '0 4px 24px -4px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04)',
                'nb-glow': '0 0 80px -20px rgba(45, 212, 191, 0.35)',
            },
            transitionDuration: {
                150: '150ms',
            },
            spacing: {
                '6.25': '6.25rem',
                '70%': '70%',
                '40%': '40%',
                '30%': '30%',
                '80%': '80%',
                8.5: '8.5rem',
                50: '50rem',
                51: '54.375rem',
                25: '35.625rem',
                29: '28rem',
                120: '120rem',
                45: '45rem',
                94: '22.5rem',
                85: '21rem',
                3.75: '3.75rem',
            },
            inset: {
                '5%': '5%',
                '35%': '35%',
            },
            zIndex: {
                1: '1',
                2: '2',
                999: '999',
            },
            colors: {
                ink: '#050816',
                surface: '#0c111c',
                'surface-elevated': '#141b2d',
                accent: '#2DD4BF',
                'accent-muted': 'rgba(45, 212, 191, 0.15)',
                primary: '#2DD4BF',
                secondary: '#38BDF8',
                midnight_text: '#e2e8f0',
                muted: '#94a3b8',
                error: '#f87171',
                warning: '#fbbf24',
                light_grey: '#cbd5e1',
                grey: '#e2e8f0',
                dark_grey: '#0f1419',
                border: '#1e293b',
                success: '#34d399',
                section: '#64748b',
                darkmode: '#050816',
                darklight: '#0a1628',
                dark_border: '#1e293b',
                tealGreen: '#134e4a',
                charcoalGray: '#475569',
                deepSlate: '#1e293b',
                slateGray: '#334155',
            },
            fontSize: {
                86: [
                    '5.375rem',
                    {
                        lineHeight: '1.2',
                    },
                ],
                76: [
                    '4.75rem',
                    {
                        lineHeight: '1.2',
                    },
                ],
                70: [
                    '4.375rem',
                    {
                        lineHeight: '1.2',
                    },
                ],
                54: [
                    '3.375rem',
                    {
                        lineHeight: '1.2',
                    },
                ],
                44: [
                    '2.75rem',
                    {
                        lineHeight: '1.3',
                    },
                ],
                40: [
                    '2.5rem',
                    {
                        lineHeight: '3rem',
                    },
                ],
                36: [
                    '2.25rem',
                    {
                        lineHeight: '2.625rem',
                    },
                ],
                30: [
                    '1.875rem',
                    {
                        lineHeight: '2.25rem',
                    },
                ],
                28: [
                    '1.75rem',
                    {
                        lineHeight: '2.25rem',
                    },
                ],
                24: [
                    '1.5rem',
                    {
                        lineHeight: '2rem',
                    },
                ],
                22: [
                    '1.375rem',
                    {
                        lineHeight: '2rem',
                    },
                ],
                21: [
                    '1.3125rem',
                    {
                        lineHeight: '1.875rem',
                    },
                ],
                18: [
                    '1.125rem',
                    {
                        lineHeight: '1.5rem',
                    },
                ],
                17: [
                    '1.0625rem',
                    {
                        lineHeight: '1.4875rem',
                    },
                ],
                16: [
                    '1rem',
                    {
                        lineHeight: '1.6875rem',
                    },
                ],
                14: [
                    '0.875rem',
                    {
                        lineHeight: '1.225rem',
                    },
                ],
            },
            backgroundImage: {
                'nb-mesh':
                    'radial-gradient(ellipse 80% 60% at 70% -10%, rgba(56, 189, 248, 0.18), transparent), radial-gradient(ellipse 60% 50% at 0% 50%, rgba(45, 212, 191, 0.12), transparent)',
                'nb-footer':
                    'radial-gradient(ellipse 70% 50% at 100% 0%, rgba(45, 212, 191, 0.08), transparent)',
            },
            blur: {
                220: '220px',
                400: '400px',
            },
            keyframes: {
                'nb-gradient': {
                    '0%, 100%': { opacity: '0.55' },
                    '50%': { opacity: '0.85' },
                },
                'nb-fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'nb-gradient': 'nb-gradient 12s ease-in-out infinite',
                'nb-fade-up': 'nb-fade-up 0.65s ease-out forwards',
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
