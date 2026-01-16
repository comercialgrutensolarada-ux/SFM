/** @type {import('tailwindcss').Config} */
export default {
    darkMode: ["class"],
    content: [
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./app/Livewire/**/*.php", // Importante para Livewire
    ],
    theme: {
        extend: {
            colors: {
                // Cores da marca Santos Facility
                primary: {
                    50: "#f0f6fb",
                    100: "#dce9f5",
                    200: "#b8d4eb",
                    300: "#85b4de",
                    400: "#4a8ec8",
                    500: "#1e6ba8", // Cor principal
                    600: "#1a5a8f", // A cor que estava dando erro
                    700: "#164a76",
                    800: "#133a5d",
                    900: "#0f2a44",
                },
                accent: {
                    teal: "#14b8a6",
                    amber: "#f59e0b",
                    emerald: "#10b981",
                },
            },
            // Mantendo os espaçamentos e fontes que você enviou
            fontFamily: {
                sans: ["Inter", "system-ui", "sans-serif"],
            },
            spacing: {
                xs: "4px",
                sm: "8px",
                md: "12px",
                lg: "16px",
                xl: "24px",
                "2xl": "32px",
            },
            borderRadius: {
                md: "8px",
                lg: "12px",
                xl: "16px",
            },
        },
    },
    plugins: [],
}