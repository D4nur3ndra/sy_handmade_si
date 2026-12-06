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
        brand: {
          cyan: '#35B8E3',
          ocean: '#1768B5',
          navy: '#123B78',
          lightblue: '#B9E3F5',
          iceblue: '#EAF7FC',
          bg: '#F7FBFE',
          text: '#243447',
          secondary: '#64748B',
          border: '#DCEBF5',
        }
      },
      fontFamily: {
        heading: ['Poppins', 'sans-serif'],
        sans: ['Nunito', 'sans-serif'],
      }
    },
  },
  plugins: [],
}

