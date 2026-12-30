/** @type {import('tailwindcss').Config} */
export default {
  prefix: 'tw-',
  content: ['./resources/views/**/*.blade.php','./resources/js/**/*.js'],
  theme: {
    extend: {
      colors: {
        navy: { DEFAULT:'#0F172A', 700:'#1E293B', 600:'#334155' },
        slate: { soft:'#F1F5F9' },
        accent: { DEFAULT:'#0E7490', light:'#06B6D4' },
      },
      fontFamily: { sans: ['Inter','Plus Jakarta Sans','sans-serif'] },
    },
  },
  plugins: [],
}

