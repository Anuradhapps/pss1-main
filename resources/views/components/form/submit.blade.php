<button type="submit" id="submit"
    {{ $attributes->merge([
        'class' =>
            'inline-flex items-center justify-center gap-2 mt-2 h-10 px-4 text-sm font-medium text-ink-inverse rounded-ds-md bg-primary hover:bg-primary-hover shadow-ds-xs transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed w-full',
    ]) }}>
    {{ $slot }}
</button>
