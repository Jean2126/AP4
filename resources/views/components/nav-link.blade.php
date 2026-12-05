@props(['active' => false])

@php
$classes = $active
    ? 'inline-flex min-h-[44px] items-center rounded-lg border-b-2 border-corail bg-selection px-4 text-sm font-bold text-texte'
    : 'inline-flex min-h-[44px] items-center rounded-lg border-b-2 border-transparent px-4 text-sm font-semibold text-texte-doux transition hover:bg-surface hover:text-texte';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active) aria-current="page" @endif>
    {{ $slot }}
</a>