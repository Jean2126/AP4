<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Simpli\'Vie') }}</title>

        @include('partials.theme-init')

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-texte antialiased">
        <div class="flex min-h-screen flex-col items-center bg-fond pt-6 sm:justify-center sm:pt-0">
            <a href="{{ route('home') }}" aria-label="Retour à l'accueil">
                <x-application-logo class="h-16 w-auto text-titre" />
            </a>

            <div class="mt-6 w-full overflow-hidden border border-bordure bg-surface px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>