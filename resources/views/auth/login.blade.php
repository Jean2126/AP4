<x-guest-layout>
    <h1 class="mb-4 text-xl font-extrabold text-titre">Connexion</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="remember_me" class="inline-flex min-h-[44px] items-center gap-3">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-5 w-5 rounded border-bordure text-accent focus:ring-accent">
                <span class="text-sm text-texte">Se souvenir de moi</span>
            </label>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
            @if (Route::has('password.request'))
                <a class="inline-flex min-h-[44px] items-center rounded-md text-sm text-texte-doux underline hover:text-texte focus:outline-none focus:ring-2 focus:ring-accent"
                   href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif

            <x-primary-button>Se connecter</x-primary-button>
        </div>
    </form>
</x-guest-layout>