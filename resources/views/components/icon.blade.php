{{-- Іконки: власний набір контурних SVG (24×24, лінія 1.5). Використання: <x-icon name="calendar" class="size-4" /> --}}
@props(['name'])

@php
    $paths = [
        'arrow-right' => '<path d="M4 12h15"/><path d="m13 6 6 6-6 6"/>',
        'arrow-left' => '<path d="M20 12H5"/><path d="m11 6-6 6 6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="15.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'pin' => '<path d="M12 21s-6.5-5.6-6.5-11A6.5 6.5 0 0 1 18.5 10c0 5.4-6.5 11-6.5 11Z"/><circle cx="12" cy="10" r="2.3"/>',
        'globe' => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.4 2.6 3.5 5.4 3.5 8.5s-1.1 5.9-3.5 8.5c-2.4-2.6-3.5-5.4-3.5-8.5S9.6 6.1 12 3.5Z"/>',
        'users' => '<circle cx="9" cy="8.5" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><path d="M16 5.2a3.4 3.4 0 0 1 0 6.6M18 14.8c2 .7 3.2 2.4 3.5 5.2"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4.5 21c.8-4.2 3.7-6.5 7.5-6.5s6.7 2.3 7.5 6.5"/>',
        'ticket' => '<path d="M3.5 6.5h17v3.2a2.3 2.3 0 0 0 0 4.6v3.2h-17v-3.2a2.3 2.3 0 0 0 0-4.6Z"/><path d="M14.5 6.5v11" stroke-dasharray="1.6 2"/>',
        'qr' => '<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4z"/><path d="M14 14h2.5v2.5H14zM17.5 17.5H20V20h-2.5zM14 18.5V20M20 14v1.5"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'login' => '<path d="M14 4h5.5v16H14"/><path d="M3.5 12h11M10.5 8l4 4-4 4"/>',
        'logout' => '<path d="M10 4H4.5v16H10"/><path d="M9.5 12h11M16.5 8l4 4-4 4"/>',
        'shield' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.1 7.5 9.5 4.4-1.4 7.5-4.9 7.5-9.5V6Z"/><path d="m8.8 12 2.3 2.3 4.2-4.6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'pencil' => '<path d="m14.5 5.5 4 4L8 20H4v-4Z"/><path d="m12.5 7.5 4 4"/>',
        'trash' => '<path d="M4.5 7h15M9.5 7V4.5h5V7M6.5 7l.9 13h9.2l.9-13"/><path d="M10 11v5.5M14 11v5.5"/>',
        'archive' => '<path d="M3.5 4.5h17v4h-17z"/><path d="M5 8.5V20h14V8.5M10 12.5h4"/>',
        'restore' => '<path d="M4 12a8 8 0 1 0 2.4-5.7"/><path d="M4 4.5v4h4"/>',
        'eye' => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.8"/>',
        'download' => '<path d="M12 4v11M7.5 10.5 12 15l4.5-4.5"/><path d="M4.5 19.5h15"/>',
        'print' => '<path d="M7 8V3.5h10V8"/><path d="M7 16.5H4V8h16v8.5h-3"/><path d="M7 13h10v7.5H7z"/>',
        'chart' => '<path d="M4 20V4M4 20h16"/><path d="M8 16v-5M12 16V7M16 16v-3M20 16V9"/>',
        'grid' => '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4 6h1.5M4 12h1.5M4 18h1.5"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'alert' => '<path d="M12 4 2.8 19.5h18.4Z"/><path d="M12 10v4.5M12 17v.5"/>',
        'info' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5.5M12 7.5V8"/>',
        'flag' => '<path d="M5 21V4"/><path d="M5 4.5h12l-2.5 4 2.5 4H5"/>',
        'terminal' => '<path d="M3.5 4.5h17v15h-17z"/><path d="m7.5 9.5 3 2.5-3 2.5M12.5 15h4"/>',
        'layers' => '<path d="m12 3.5 8.5 4.5-8.5 4.5L3.5 8Z"/><path d="m3.5 12 8.5 4.5 8.5-4.5M3.5 16l8.5 4.5 8.5-4.5"/>',
        'image' => '<path d="M3.5 4.5h17v15h-17z"/><circle cx="9" cy="9.5" r="1.8"/><path d="m3.5 17 5-5 4.5 4.5 3-3 4.5 4.5"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9"/><path d="M18 14v6H4V6h6"/>',
        'github' => '<path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>',
        'linkedin' => '<path d="M4 9.5h3.5V20H4zM5.75 4.2a1.95 1.95 0 1 1 0 3.9 1.95 1.95 0 0 1 0-3.9Z"/><path d="M10.5 9.5H14v1.6c.6-1 1.8-1.9 3.6-1.9 3 0 3.9 1.9 3.9 4.9V20H18v-5.3c0-1.4-.3-2.6-1.8-2.6-1.6 0-2.2 1.2-2.2 2.7V20h-3.5Z"/>',
        'home' => '<path d="M3.5 11 12 4l8.5 7"/><path d="M5.5 9.5V20h13V9.5"/>',
        'filter' => '<path d="M3.5 5h17l-6.5 8v6l-4 1.5V13Z"/>',
        'sort' => '<path d="M7 4v16M3.5 16.5 7 20l3.5-3.5M17 20V4M13.5 7.5 17 4l3.5 3.5"/>',
        'scan' => '<path d="M4 8V4h4M16 4h4v4M20 16v4h-4M8 20H4v-4"/><path d="M4 12h16"/>',
        'zap' => '<path d="M13 3 5 13.5h6L10 21l8-10.5h-6Z"/>',
        'cpu' => '<path d="M7 7h10v10H7z"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'size-4 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true">{!! $paths[$name] ?? $paths['info'] !!}</svg>
