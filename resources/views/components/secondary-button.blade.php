<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-lg border border-bordure px-5 text-sm font-semibold text-texte transition hover:bg-selection focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-surface disabled:opacity-50']) }}>
    {{ $slot }}
</button>