@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] rounded-lg border-bordure bg-white text-[#1F2B24] focus:border-accent focus:ring-accent']) }}>