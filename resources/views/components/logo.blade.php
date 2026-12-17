@props(['size' => 'md', 'showSlogan' => false, 'light' => false])

@php
    $iconSizes = [
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-12 h-12',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-xl',
        'lg' => 'text-2xl',
    ];
    $iconClass = $iconSizes[$size] ?? $iconSizes['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 select-none']) }}>
    <div class="{{ $iconClass }} rounded-xl bg-[#2563EB] flex items-center justify-center shadow-sm shadow-blue-600/25 shrink-0">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
            <path d="M20 5L7 12.5V27.5L20 35L33 27.5V12.5L20 5Z" stroke="white" stroke-width="2.4" stroke-linejoin="round"/>
            <path d="M20 12C15.8579 12 12.5 15.3579 12.5 19.5C12.5 23.6421 15.8579 27 20 27C22.4 27 24.55 25.87 25.92 24.12" stroke="white" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="25.5" cy="15.5" r="2.5" fill="#16A34A" stroke="white" stroke-width="1.5"/>
        </svg>
    </div>
    <div class="leading-tight">
        <span class="{{ $textClass }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-[#0F172A] dark:text-white' }}">
            Comuni<span class="text-[#2563EB]">Tech</span>
        </span>
        @if($showSlogan)
            <p class="text-[11px] font-medium {{ $light ? 'text-slate-300' : 'text-slate-500 dark:text-slate-400' }}">
                Tecnología para ayudar a la comunidad
            </p>
        @endif
    </div>
</div>
