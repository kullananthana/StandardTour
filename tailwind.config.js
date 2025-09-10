/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        brandPurple: '#9c3389',
        brandLightPink: '#ec4899',
        brandPink: '#e8349c',
        brandGray: '#333333',
      },
    },
  },
  plugins: [],
};