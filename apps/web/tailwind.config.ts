import type { Config } from "tailwindcss";

const config: Config = {
  content: [
    "./app/**/*.{js,ts,jsx,tsx,mdx}",
    "./components/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: [
          '"Segoe UI"',
          "Tahoma",
          "Geneva",
          "Verdana",
          "sans-serif",
        ],
      },
      colors: {
        primary: "var(--primary-color)",
        secondary: "var(--secondary-color)",
        dark: "var(--dark-color)",
        surface: "var(--light-bg)",
        muted: "var(--muted-foreground)",
        success: "var(--success-color)",
        warning: "var(--warning-color)",
        danger: "var(--danger-color)",
        sidebar: {
          deep: "#1a1a2e",
        },
      },
      width: {
        sidebar: "var(--sidebar-width)",
      },
      padding: {
        sidebar: "var(--sidebar-width)",
      },
      maxWidth: {
        login: "450px",
      },
      spacing: {
        header: "var(--header-height)",
      },
      boxShadow: {
        login: "0 25px 50px rgba(0,0,0,0.25)",
        "card-hover": "0 10px 25px rgba(0,0,0,0.1)",
        header: "0 2px 10px rgba(0,0,0,0.05)",
        "btn-primary": "0 8px 20px rgba(108, 92, 231, 0.3)",
        "logout-hover": "0 5px 15px rgba(214, 48, 49, 0.3)",
      },
      backgroundImage: {
        "login-overlay": "linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%)",
        "sidebar": "linear-gradient(180deg, #2d3436 0%, #1a1a2e 100%)",
        "brand-text": "linear-gradient(135deg, var(--primary-color), var(--secondary-color))",
        "logout-btn": "linear-gradient(135deg, var(--danger-color), #ff4757)",
      },
      transitionTimingFunction: {
        reveal: "cubic-bezier(0.5, 0, 0, 1)",
        "login-bounce": "cubic-bezier(0.175, 0.885, 0.32, 1.275)",
      },
      keyframes: {
        "fade-in-page": {
          from: { opacity: "0", transform: "translateY(15px)" },
          to: { opacity: "1", transform: "translateY(0)" },
        },
        "slide-up-login": {
          from: { opacity: "0", transform: "translateY(30px)" },
          to: { opacity: "1", transform: "translateY(0)" },
        },
        "admin-fade": {
          from: { opacity: "0", transform: "translateY(10px)" },
          to: { opacity: "1", transform: "translateY(0)" },
        },
        "spin-legacy": {
          to: { transform: "rotate(360deg)" },
        },
      },
      animation: {
        "fade-in-page": "fade-in-page 0.6s ease-in-out both",
        "slide-up-login": "slide-up-login 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) both",
        "admin-fade": "admin-fade 0.4s ease both",
        "spin-legacy": "spin-legacy 0.8s linear infinite",
      },
    },
  },
  plugins: [],
};

export default config;
