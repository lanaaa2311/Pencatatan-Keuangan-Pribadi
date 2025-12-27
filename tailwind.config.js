export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: "#7C7CF4",
        bg: "#ECEBFF",
        soft: "#F7F8FF",
      },
      boxShadow: {
        soft: "0 10px 30px rgba(124,124,244,.15)",
      },
      borderRadius: {
        '2xl': '24px',
        '3xl': '32px',
      }
    },
  },
  plugins: [],
}
