@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left', 'dark' => false])
@php
    $alignClass = $align === 'center' ? 'text-center items-center' : 'text-left items-start';
    $titleColor = $dark ? 'text-white' : 'text-dark-teal';
    $descColor = $dark ? 'text-white/75' : 'text-on-surface-variant';
    $eyebrowColor = $dark ? 'text-coral bg-white/10 border-white/15' : 'text-sea-teal bg-sea-soft border-sea-teal/10';
@endphp
<div class="flex flex-col gap-3 {{ $alignClass }} {{ $attributes->get('class') }}">
    @if($eyebrow)
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs font-semibold tracking-wide {{ $eyebrowColor }}">
            <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
            {{ $eyebrow }}
        </span>
    @endif
    <h2 class="font-bold text-[28px] sm:text-[36px] leading-tight tracking-tight text-balance {{ $titleColor }}">{{ $title }}</h2>
    @if($description)
        <p class="text-base leading-relaxed max-w-2xl text-pretty {{ $descColor }}">{{ $description }}</p>
    @endif
</div>
