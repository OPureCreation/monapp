/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './app/Filament/**/*.php',
    './resources/views/**/*.blade.php',
 './vendor/filament/**/*.blade.php',  
  ],
  theme: {
    extend: {
      colors: {
        primary: '#2563eb',
      }
    },
  },
  
}
