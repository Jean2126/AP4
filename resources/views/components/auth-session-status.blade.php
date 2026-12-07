@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-sm font-semibold text-titre']) }}>
        {{ $status }}
    </div>
@endif