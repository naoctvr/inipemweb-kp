import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                "outline-variant": "#c5c5d3",
                "primary-container": "#1e3a8a",
                "surface-container-highest": "#e1e2e4",
                "tertiary-fixed": "#6ffbbe",
                "background": "#f8f9fb",
                "outline": "#757682",
                "on-primary-container": "#90a8ff",
                "on-surface-variant": "#444651",
                "surface-bright": "#f8f9fb",
                "inverse-surface": "#2e3132",
                "surface-container": "#edeef0",
                "tertiary": "#00311f",
                "on-secondary-fixed": "#001c39",
                "on-primary-fixed-variant": "#264191",
                "on-primary-fixed": "#00164e",
                "on-tertiary-fixed": "#002113",
                "surface-container-low": "#f3f4f6",
                "primary-fixed-dim": "#b6c4ff",
                "error": "#ba1a1a",
                "on-secondary": "#ffffff",
                "surface-tint": "#4059aa",
                "inverse-primary": "#b6c4ff",
                "surface-container-lowest": "#ffffff",
                "primary-fixed": "#dce1ff",
                "inverse-on-surface": "#f0f1f3",
                "on-tertiary-container": "#27c38a",
                "secondary-fixed": "#d4e3ff",
                "on-secondary-fixed-variant": "#004883",
                "on-error-container": "#93000a",
                "tertiary-fixed-dim": "#4edea3",
                "surface": "#f8f9fb",
                "surface-dim": "#d9dadc",
                "surface-variant": "#e1e2e4",
                "secondary-container": "#64a8fe",
                "secondary-fixed-dim": "#a4c9ff",
                "error-container": "#ffdad6",
                "on-error": "#ffffff",
                "on-surface": "#191c1e",
                "primary": "#00236f",
                "on-secondary-container": "#003c70",
                "on-background": "#191c1e",
                "on-tertiary-fixed-variant": "#005236",
                "tertiary-container": "#004a31",
                "on-primary": "#ffffff",
                "surface-container-high": "#e7e8ea",
                "secondary": "#0060ac",
                "on-tertiary": "#ffffff"
            },
            spacing: {
                "gutter": "1.5rem",
                "margin-desktop": "2rem",
                "stack-sm": "0.5rem",
                "stack-lg": "2rem",
                "margin-mobile": "1rem",
                "sidebar-width": "260px",
                "stack-md": "1rem",
                "container-max": "1440px"
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                headline: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
