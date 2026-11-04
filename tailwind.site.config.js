import colors from 'tailwindcss/colors';

// Public-site Tailwind build (replaces the cdn.tailwindcss.com runtime script).
// Build: npm run build:css  ->  public/assets/css/tailwind.min.css
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
        './config/**/*.php',
        './database/**/*.php',
        './public/assets/js/**/*.js',
    ],

    // Classes built dynamically in Blade (e.g. text-{{ $color }}) that the scanner can't see
    safelist: [
        ...['[#00ffb3]', '[#00b7ff]'].flatMap(c => [
            `text-${c}`, `group-hover:text-${c}`, `bg-${c}/8`, `bg-${c}/10`, `hover:border-${c}/30`,
        ]),
    ],

    theme: {
        extend: {
            fontFamily: {
                'inter': ['Inter', 'Inter Fallback', 'sans-serif'],
            },
            colors: {
                // Lighter gray-500 so small text on the dark background passes WCAG AA contrast
                gray: { ...colors.gray, 500: '#8b93a1' },
                'anprix': {
                    'primary': '#00ffb3',
                    'dark': '#050505',
                    'darker': '#0a0a0a',
                    'card': '#111111',
                    'border': '#1a1a1a',
                    'muted': '#888888',
                },
            },
        },
    },
};
