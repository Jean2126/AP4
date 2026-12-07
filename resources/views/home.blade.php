<x-app-layout>
    {{-- Introduction --}}
    <section class="px-4 py-16 text-center sm:px-6 lg:px-8">
        <h1 class="mx-auto max-w-3xl text-4xl font-extrabold text-titre sm:text-5xl">
            L'entraide entre étudiants, simplement.
        </h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-texte-doux">
            Propose un coup de main, cherche un service, échange avec d'autres étudiants
            de ta ville grâce aux crédits.
        </p>

        @guest
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-6 text-base font-bold text-accent-texte transition hover:bg-accent-survol">
                    S'inscrire
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg border border-bordure px-6 text-base font-semibold text-texte transition hover:bg-surface">
                    Se connecter
                </a>
            </div>
        @else
            <div class="mt-8">
                <a href="{{ route('annonces.index') }}"
                   class="inline-flex min-h-[44px] items-center rounded-lg bg-accent px-6 text-base font-bold text-accent-texte transition hover:bg-accent-survol">
                    Voir les annonces
                </a>
            </div>
        @endguest
    </section>

    {{-- Comment ça marche --}}
    <section class="px-4 pb-16 sm:px-6 lg:px-8">
        <h2 class="mb-8 text-center text-2xl font-extrabold text-titre">Comment ça marche</h2>

        <ol class="mx-auto grid max-w-5xl gap-4 md:grid-cols-3">
            <li class="rounded-2xl border border-selection bg-surface p-6">
                <p class="text-sm font-bold text-accent">Étape 1</p>
                <h3 class="mt-1 text-lg font-bold">Publie ou cherche</h3>
                <p class="mt-2 text-texte-doux">
                    Dépose une annonce pour proposer un service ou en demander un.
                </p>
            </li>
            <li class="rounded-2xl border border-selection bg-surface p-6">
                <p class="text-sm font-bold text-accent">Étape 2</p>
                <h3 class="mt-1 text-lg font-bold">Échange</h3>
                <p class="mt-2 text-texte-doux">
                    Réponds à une annonce et discute avec l'autre étudiant par messagerie.
                </p>
            </li>
            <li class="rounded-2xl border border-selection bg-surface p-6">
                <p class="text-sm font-bold text-accent">Étape 3</p>
                <h3 class="mt-1 text-lg font-bold">Gagne des crédits</h3>
                <p class="mt-2 text-texte-doux">
                    Chaque service rendu rapporte des crédits, que tu dépenses pour en recevoir d'autres.
                </p>
            </li>
        </ol>
    </section>
</x-app-layout>