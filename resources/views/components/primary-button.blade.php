<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-lg bg-accent px-5 text-sm font-bold text-accent-texte transition hover:bg-accent-survol focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-surface']) }}>
    {{ $slot }}
</button>