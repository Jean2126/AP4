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
            fontFamily: {
                sans: ['Nunito Sans Variable', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                erreur: 'var(--erreur)',
                avertissement: 'var(--avertissement)',
                succes: 'var(--succes)',
                fond: 'var(--fond)',
                surface: 'var(--surface)',
                texte: { DEFAULT: 'var(--texte)', doux: 'var(--texte-doux)' },
                titre: 'var(--titre)',
                bordure: 'var(--bordure)',
                selection: 'var(--selection)',
                corail: 'var(--corail)',
                accent: {
                    DEFAULT: 'var(--corail-action)',
                    survol: 'var(--accent-survol)',
                    texte: 'var(--accent-texte)',
                    
                },
            },
        },
    },

    plugins: [forms],
};
