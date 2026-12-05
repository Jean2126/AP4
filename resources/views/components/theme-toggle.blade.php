<button type="button"
    x-data="{ sombre: document.documentElement.dataset.theme === 'sombre' }"
    @click="
        sombre = ! sombre;
        document.documentElement.dataset.theme = sombre ? 'sombre' : 'clair';
        try { localStorage.setItem('theme', sombre ? 'sombre' : 'clair'); } catch (e) {}
    "
    :aria-pressed="sombre.toString()"
    :aria-label="sombre ? 'Passer au thème clair' : 'Passer au thème sombre'"
    {{ $attributes->merge(['class' => 'inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-bordure text-texte transition hover:bg-surface']) }}>

    <svg class="icone-lune h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
    </svg>

    <svg class="icone-soleil h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="5" />
        <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
    </svg>
</button>