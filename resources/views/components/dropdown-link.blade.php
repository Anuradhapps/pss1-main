<a {{ $attributes->merge([
    'class' =>
        'flex items-center w-full px-3 py-2 text-sm font-medium text-ink transition-colors duration-150 rounded-ds-md hover:bg-subtle hover:text-primary focus:outline-none focus:bg-subtle',
]) }}>
    {{ $slot }}
</a>
