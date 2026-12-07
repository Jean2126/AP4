@php
    $credits = 16; // valeur fictive, à remplacer par le solde réel de l'utilisateur
@endphp

<nav class="border-b border-selection bg-fond">
    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ auth()->check() ? route('annonces.index') : route('home') }}" aria-label="Simpli'Vie, accueil">
            <x-application-name class="h-9 w-auto text-titre" />
        </a>

        @auth
            <div class="flex flex-wrap items-center gap-1">
                <x-nav-link :href="route('annonces.index')" :active="request()->routeIs('annonces.index')">
                    Annonces
                </x-nav-link>
                <x-nav-link :href="route('mes-annonces.index')" :active="request()->routeIs('mes-annonces.index')">
                    Mes annonces
                </x-nav-link>
                <x-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.index')">
                    Messages
                </x-nav-link>
                <x-nav-link :href="route('credits.index')" :active="request()->routeIs('credits.index')">
                    {{ $credits }} crédits
                </x-nav-link>
                <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    Mon profil
                </x-nav-link>
            </div>
        @endauth

        <div class="ml-auto flex flex-wrap items-center gap-3">
            <x-theme-toggle />

            @guest
                <a href="{{ route('login') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg border border-bordure px-4 text-sm font-semibold text-texte transition hover:bg-surface">
                    Se connecter
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-4 text-sm font-bold text-accent-texte transition hover:bg-accent-survol">
                    S'inscrire
                </a>
            @endguest

            @auth
                <a href="{{ route('annonces.create') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-4 text-sm font-bold text-accent-texte transition hover:bg-accent-survol">
                    + Publier une annonce
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex min-h-[44px] items-center rounded-lg border border-bordure px-4 text-sm font-semibold text-texte transition hover:bg-surface">
                        Se déconnecter
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>