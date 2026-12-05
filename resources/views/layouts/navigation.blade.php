@php
    $credits = 16; // valeur fictive, à remplacer par le solde réel de l'utilisateur
@endphp

<nav class="border-b border-selection bg-fond">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('annonces.index') }}" aria-label="Simpli'Vie, accueil" class="shrink-0">
            <x-application-logo class="h-9 w-auto text-titre" />
        </a>

        <div class="flex flex-wrap items-center gap-1">
            <x-nav-link :href="route('annonces.index')" :active="request()->routeIs('annonces.index')">Annonces</x-nav-link>
            <x-nav-link :href="route('mes-annonces.index')" :active="request()->routeIs('mes-annonces.*')">Mes annonces</x-nav-link>
            <x-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')">Messages</x-nav-link>
            <x-nav-link :href="route('credits.index')" :active="request()->routeIs('credits.*')">{{ $credits }} crédits</x-nav-link>
            <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*', 'contact.*')">Mon profil</x-nav-link>
        </div>

        <div class="ml-auto flex items-center gap-3">
            <x-theme-toggle />

            <a href="{{ route('annonces.create') }}"
            class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-5 text-sm font-bold text-accent-texte transition hover:bg-accent-survol">
                + Publier une annonce
            </a>
        </div>
    </div>
</nav>