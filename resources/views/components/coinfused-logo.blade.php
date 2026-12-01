@props(['showWordmark' => true, 'size' => 'md'])

@php
    $iconSizes = [
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-14 h-14',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-xl',
        'lg' => 'text-3xl',
    ];
    $iconClass = $iconSizes[$size] ?? $iconSizes['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Sparkles -->
        <path d="M12 10L13.2 13.3L16.5 14.5L13.2 15.7L12 19L10.8 15.7L7.5 14.5L10.8 13.3L12 10Z" fill="#A78BFA" />
        <circle cx="53" cy="14" r="2" fill="#FBBF24" />
        <!-- Left Ear -->
        <path d="M14 31L11 13C10.7 11.2 12.6 9.9 14.2 10.8L27 18.5L14 31Z" fill="#231B2E" />
        <path d="M15.5 26.5L13.8 15.2L23.2 20.8L15.5 26.5Z" fill="#F7A8C4" />
        <!-- Right Ear -->
        <path d="M50 31L53 13C53.3 11.2 51.4 9.9 49.8 10.8L37 18.5L50 31Z" fill="#231B2E" />
        <path d="M48.5 26.5L50.2 15.2L40.8 20.8L48.5 26.5Z" fill="#F7A8C4" />
        <!-- Head -->
        <ellipse cx="32" cy="36" rx="22" ry="18.5" fill="#231B2E" />
        <!-- Eyes -->
        <ellipse cx="23.5" cy="34.5" rx="2.7" ry="3" fill="#FFFFFF" />
        <circle cx="24" cy="34.5" r="1.4" fill="#231B2E" />
        <circle cx="24.6" cy="33.7" r="0.6" fill="#FFFFFF" />
        <ellipse cx="40.5" cy="34.5" rx="2.7" ry="3" fill="#FFFFFF" />
        <circle cx="40" cy="34.5" r="1.4" fill="#231B2E" />
        <circle cx="40.6" cy="33.7" r="0.6" fill="#FFFFFF" />
        <!-- Blush -->
        <ellipse cx="18" cy="39.5" rx="3.2" ry="1.8" fill="#F48FB1" fill-opacity="0.7" />
        <ellipse cx="46" cy="39.5" rx="3.2" ry="1.8" fill="#F48FB1" fill-opacity="0.7" />
        <!-- Nose & Cute :3 Mouth -->
        <polygon points="32,37 30.2,35.2 33.8,35.2" fill="#F7A8C4" />
        <path d="M27.5 39.2C28.5 41.2 31 41.2 32 39.2C33 41.2 35.5 41.2 36.5 39.2" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        <!-- Whiskers -->
        <path d="M9 35L15 36.2M8.5 39.5L14.5 39.2" stroke="#5B4B75" stroke-width="1.4" stroke-linecap="round" />
        <path d="M55 35L49 36.2M55.5 39.5L49.5 39.2" stroke="#5B4B75" stroke-width="1.4" stroke-linecap="round" />
    </svg>
    @if ($showWordmark)
        <span class="inline-flex items-center gap-1 font-extrabold tracking-tight text-plum-900 {{ $textClass }}">
            <span>Coinfused</span>
            <svg class="w-4 h-4 -mt-2 text-amber-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2L14.3 9.7L22 12L14.3 14.3L12 22L9.7 14.3L2 12L9.7 9.7L12 2Z" />
            </svg>
        </span>
    @endif
</span>
