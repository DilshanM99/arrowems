module.exports = {
  content: [
    './application/views/**/*.php', // Adjust paths to match your view files
    './public/**/*.html', // If you have HTML templates
  ],
  theme: {
    extend: {
      colors: {
        'theme-primary': '#001646', // Define your primary theme color
        'theme-secondary': '#003087', // Optional: Add more theme colors
        'theme-accent': '#FFD700', // Optional: Another color
      },
    },
  },
  plugins: [],
};