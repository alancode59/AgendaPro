/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ['./app/Views/**/*.php', './app/Helpers/**/*.php', './public/assets/js/**/*.js'],
    safelist: ['insignia-programada', 'insignia-confirmada', 'insignia-atendida', 'insignia-cancelada', 'insignia-no_asistio', 'insignia-pendiente'],
    theme: {
        extend: {
            colors: {
                lienzo: '#FAF8FF',
                tinta: { DEFAULT: '#1F1533', suave: '#5F5677', tenue: '#938BA8' },
                linea: { DEFAULT: '#E8E2F4', fuerte: '#D6CCEC' },
                uva: {
                    50: '#F5F1FE', 100: '#ECE4FD', 200: '#DACBFB', 300: '#BEA4F6', 400: '#9D76EE',
                    500: '#7F4EE3', 600: '#6A35CF', 700: '#5728AE', 800: '#47238C', 900: '#2E1760', 950: '#1D0E40',
                },
                estado: {
                    programada: '#9D76EE', confirmada: '#5728AE', atendida: '#178A6B',
                    cancelada: '#A39DB3', falta: '#D2416A', pendiente: '#D98A1C',
                },
            },
            fontFamily: {
                sans: ['"Figtree Variable"', 'system-ui', 'sans-serif'],
                display: ['"Bricolage Grotesque Variable"', '"Figtree Variable"', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                flotante: '0 1px 2px rgba(46, 23, 96, .06), 0 12px 32px -12px rgba(46, 23, 96, .22)',
                panel: '0 1px 0 rgba(46, 23, 96, .04)',
            },
            borderRadius: { xl2: '1.125rem' },
        },
    },
    plugins: [],
};