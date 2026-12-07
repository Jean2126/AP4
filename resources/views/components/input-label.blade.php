@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-texte']) }}>
    {{ $value ?? $slot }}
</label>