module.exports = {
    purge: [
        "./resources/**/**.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: false, // or 'media' or 'class'
    theme: {
        extend: {
            width: {
                '48%': "48%",
            },
        },
        languages: ["ar", "en"],
    },
    variants: {
        extend: {},
        justifyContent: ["responsive", "localized"],
        textAlign: ["localized", "responsive"],
        flexDirection: ["localized", "responsive"],
        margin: ["localized", "responsive", "important"],
        width: ["responsive", "important"],
        display: ["localized", "responsive", "important"],
        height: ["important", "responsive", "localized"],
        inset: ["localized", "responsive", "important"],
        boxShadow: ["localized", "responsive", "important"],
        borderRadius: ["localized", "responsive", "important"],
        padding: ["localized", "responsive", "important"],
        opacity: ["localized", "responsive", "important"],
        textColor: ['responsive', 'important', 'hover']
    },
    plugins: [
        require("tailwindcss-localized"),
        require("tailwindcss-important")(),
        require("@tailwindcss/typography"),
        require("@tailwindcss/line-clamp"),
    ],
};
