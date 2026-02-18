module.exports = {
    purge: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: false, // or 'media' or 'class'
    theme: {
        extend: {},
    },
    variants: {
        extend: {},
        margin: ["important", "responsive"],
        justifyContent: ['important' , 'responsive']
    },
    plugins: [require("tailwindcss-important")()],
};
