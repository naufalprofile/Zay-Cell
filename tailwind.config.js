import forms from '@tailwindcss/forms';
import containerQueries from '@tailwindcss/container-queries';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        "background": "#f7f9fb",
        "secondary": "#0058be",
        "accent": "#2170e4",
        "error-container": "#ffdad6",
        "on-tertiary-fixed": "#271902",
        "on-primary": "#ffffff",
        "primary-fixed": "#d8e3fb",
        "outline-variant": "#c5c6cd",
        "tertiary-fixed": "#fadfb8",
        "primary": "#091426",
        "on-primary-fixed-variant": "#3c475a",
        "on-background": "#191c1e",
        "secondary-fixed-dim": "#adc6ff",
        "on-primary-fixed": "#111c2d",
        "surface": "#f7f9fb",
        "surface-tint": "#545f73",
        "surface-container-lowest": "#ffffff",
        "tertiary-fixed-dim": "#ddc39d",
        "inverse-on-surface": "#eff1f3",
        "on-secondary": "#ffffff",
        "on-tertiary": "#ffffff",
        "outline": "#75777d",
        "secondary-container": "#2170e4",
        "primary-fixed-dim": "#bcc7de",
        "surface-container": "#eceef0",
        "on-secondary-container": "#fefcff",
        "on-surface-variant": "#45474c",
        "inverse-primary": "#bcc7de",
        "primary-container": "#1e293b",
        "on-surface": "#191c1e",
        "surface-dim": "#d8dadc",
        "on-error-container": "#93000a",
        "surface-container-low": "#f2f4f6",
        "on-tertiary-fixed-variant": "#564427",
        "surface-bright": "#f7f9fb",
        "inverse-surface": "#2d3133",
        "on-error": "#ffffff",
        "on-tertiary-container": "#a38c6a",
        "error": "#ba1a1a",
        "secondary-fixed": "#d8e2ff",
        "surface-variant": "#e0e3e5",
        "tertiary-container": "#35260c",
        "on-secondary-fixed": "#001a42",
        "on-secondary-fixed-variant": "#004395",
        "surface-container-high": "#e6e8ea",
        "on-primary-container": "#8590a6",
        "tertiary": "#1e1200",
        "surface-container-highest": "#e0e3e5"
      },
      borderRadius: {
        "DEFAULT": "0.125rem",
        "lg": "0.25rem",
        "xl": "0.5rem",
        "full": "0.75rem"
      },
      fontFamily: {
        "headline": ["Manrope"],
        "body": ["Inter"],
        "label": ["Inter"]
      }
    },
  },
  plugins: [
    forms,
    containerQueries,
  ],
}
