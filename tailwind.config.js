module.exports = {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
            },
            colors: {
                primary: {
                    DEFAULT: 'rgb(var(--primary) / <alpha-value>)',
                    hover: 'rgb(var(--primary-hover) / <alpha-value>)',
                    light: 'rgb(var(--primary-light) / <alpha-value>)',
                },
                secondary: {
                    DEFAULT: 'rgb(var(--secondary) / <alpha-value>)',
                    hover: 'rgb(var(--secondary-hover) / <alpha-value>)',
                },
                sidebar: {
                    DEFAULT: 'rgb(var(--sidebar-bg) / <alpha-value>)',
                    hover: 'rgb(var(--sidebar-hover) / <alpha-value>)',
                    border: 'rgb(var(--sidebar-border) / <alpha-value>)',
                    text: 'rgb(var(--sidebar-text) / <alpha-value>)',
                    muted: 'rgb(var(--sidebar-muted) / <alpha-value>)',
                },
                accent: 'rgb(var(--accent) / <alpha-value>)',
                canvas: 'rgb(var(--background) / <alpha-value>)',
                subtle: 'rgb(var(--bg-subtle) / <alpha-value>)',
                background: 'rgb(var(--background) / <alpha-value>)',
                card: 'rgb(var(--card) / <alpha-value>)',
                surface: {
                    light: 'rgb(var(--background) / <alpha-value>)',
                    subtle: 'rgb(var(--bg-subtle) / <alpha-value>)',
                    DEFAULT: 'rgb(var(--surface) / <alpha-value>)',
                    dark: 'rgb(var(--card) / <alpha-value>)',
                },
                ink: {
                    DEFAULT: 'rgb(var(--text-primary) / <alpha-value>)',
                    secondary: 'rgb(var(--text-secondary) / <alpha-value>)',
                    muted: 'rgb(var(--text-muted) / <alpha-value>)',
                    inverse: 'rgb(var(--text-inverse) / <alpha-value>)',
                },
                line: {
                    DEFAULT: 'rgb(var(--border-default) / <alpha-value>)',
                    strong: 'rgb(var(--border-strong) / <alpha-value>)',
                },
                success: {
                    DEFAULT: 'rgb(var(--success) / <alpha-value>)',
                    light: 'rgb(var(--success-light) / <alpha-value>)',
                },
                warning: {
                    DEFAULT: 'rgb(var(--warning) / <alpha-value>)',
                    light: 'rgb(var(--warning-light) / <alpha-value>)',
                },
                danger: {
                    DEFAULT: 'rgb(var(--danger) / <alpha-value>)',
                    light: 'rgb(var(--danger-light) / <alpha-value>)',
                },
                info: {
                    DEFAULT: 'rgb(var(--info) / <alpha-value>)',
                    light: 'rgb(var(--info-light) / <alpha-value>)',
                },
            },
            borderRadius: {
                'ds-sm': 'var(--radius-sm)',
                'ds-md': 'var(--radius-md)',
                'ds-lg': 'var(--radius-lg)',
            },
            boxShadow: {
                'ds-xs': 'var(--shadow-xs)',
                'ds-sm': 'var(--shadow-sm)',
                'ds-md': 'var(--shadow-md)',
            },
        },
    },
    plugins: [
        require('@tailwindcss/typography'),
    ],
};
