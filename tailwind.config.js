/** @type {import('tailwindcss').Config} */
// Compilar:  npx tailwindcss -i ./src/app.css -o ./assets/css/app.css --minify
// Desenvolvimento: acrescentar --watch
const tom = (v) => `rgb(var(--${v}) / <alpha-value>)`;

module.exports = {
  content: ['./app/Views/**/*.php', './assets/js/**/*.js', './core/helpers.php'],
  // "dark:" aplica-se ao modo escuro (.dark no <html>) e às zonas sempre escuras de uma página clara
  // (.zona-escura: barra do topo, faixa de promoções…), que redefinem os tokens de cor.
  darkMode: ['variant', ['&:is(.dark *)', '&:is(.zona-escura *)']],
  theme: {
    container: { center: true, padding: { DEFAULT: '1rem', lg: '1.5rem' }, screens: { '2xl': '1360px' } },
    extend: {
      colors: {
        fundo: tom('fundo'),
        superficie: tom('superficie'),
        elevado: tom('elevado'),
        linha: tom('linha'),
        tinta: tom('tinta'),
        suave: tom('suave'),
        marca: { DEFAULT: tom('marca'), forte: tom('marca-forte'), suave: tom('marca-suave') },
        ciano: tom('ciano'),
        coral: { DEFAULT: tom('coral'), suave: tom('coral-suave') },
        sucesso: tom('sucesso'),
        aviso: tom('aviso'),
        grafite: '#050B1F', // azul-noite do logo AP (rodapé, zonas escuras)
      },
      fontFamily: {
        display: ['Sora', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        sans: ['Manrope', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      borderRadius: { xl: '0.75rem', '2xl': '1.125rem' },
      boxShadow: {
        flutuante: '0 24px 48px -20px rgb(5 11 31 / 0.35)',
        cartao: '0 1px 0 rgb(var(--linha) / 1)',
        brilho: '0 16px 36px -14px rgb(var(--marca) / 0.45)',
      },
      backgroundImage: {
        // Gradiente do logo: azul eléctrico → ciano
        electrico: 'linear-gradient(100deg, rgb(var(--marca)) 0%, rgb(var(--ciano)) 100%)',
      },
      keyframes: {
        entrar: { from: { opacity: '0', transform: 'translateY(6px)' }, to: { opacity: '1', transform: 'none' } },
        pulsar: { '0%,100%': { transform: 'scale(1)' }, '50%': { transform: 'scale(1.25)' } },
      },
      animation: { entrar: 'entrar .25s ease-out', pulsar: 'pulsar .4s ease-out' },
    },
  },
  plugins: [],
};
