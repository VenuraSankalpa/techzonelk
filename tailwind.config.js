/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        primary: '#8b5cf6',
        secondary: '#6d28d9',
        darkbg: '#0f0e17',
        cardbg: '#16161e',
      }
    },
  },
  plugins: [],
}
