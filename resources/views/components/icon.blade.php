{{-- Line icons (24px grid, 1.6 stroke). Paths use pathLength="1" so they can "draw in" via CSS. --}}
@props(['name', 'size' => 24])
@php
    $paths = [
        // Therapeutic segments
        'cardiovascular-healthcare' => ['M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.2a4.3 4.3 0 0 1 7.5 2.6C19.5 15.4 12 20 12 20z', 'M3 12.5h4l1.6-2.6 2.2 5 1.8-3.4H21'],
        'nutritional-healthcare' => ['M5 19c0-8 5-13 14-14-.4 8.6-5.4 14-14 14z', 'M5 19c3-4 6-6.5 9.5-8.5'],
        'gastrointestinal-healthcare' => ['M9.5 3v3.5c0 1.6-3.5 2.6-3.5 7.2A6.3 6.3 0 0 0 12.3 20c3.6 0 6.2-2.5 6.2-5.6 0-2.3-1.7-3.6-3.6-3.6h-1.7c-1.4 0-2.2-1-2.2-2.3V3', 'M10.5 14.8c.8 1.3 2.2 2 3.7 1.7'],
        'diabetic-healthcare' => ['M12 3.5S6 10 6 14a6 6 0 0 0 12 0c0-4-6-10.5-6-10.5z', 'M12 11.5v5M9.5 14h5'],
        'pain-management' => ['M13 3 5.5 13.5H11L10 21l8-11h-5.5L13 3z'],
        'anti-infective-therapy' => ['M12 3 5 6v5.5c0 4.4 3 7.9 7 9.5 4-1.6 7-5.1 7-9.5V6l-7-3z', 'm9 12 2.2 2.2L15.5 10'],
        'general-healthcare' => ['M12 3.5a8.5 8.5 0 1 0 0 17 8.5 8.5 0 0 0 0-17z', 'M12 8.2v7.6M8.2 12h7.6'],
        // Why Sanovex
        'quality' => ['M12 3l2.3 1.7 2.8-.2.9 2.7 2.3 1.6-.9 2.7.9 2.7-2.3 1.6-.9 2.7-2.8-.2L12 21l-2.3-1.7-2.8.2-.9-2.7-2.3-1.6.9-2.7-.9-2.7 2.3-1.6.9-2.7 2.8.2L12 3z', 'm8.8 12.2 2.2 2.2 4.2-4.4'],
        'portfolio' => ['M12 3 3 8l9 5 9-5-9-5z', 'm3 12.5 9 5 9-5', 'm3 16.5 9 5 9-5'],
        'experience' => ['M12 3.5a8.5 8.5 0 1 0 0 17 8.5 8.5 0 0 0 0-17z', 'M12 7.5V12l3 2'],
        'excellence' => ['m12 3.5 2.6 5.4 5.9.8-4.3 4.1 1 5.8L12 16.8l-5.2 2.8 1-5.8-4.3-4.1 5.9-.8L12 3.5z'],
        'growth' => ['M3.5 18.5 9 13l3.5 3.5 8-8', 'M15 8.5h5.5V14'],
        // Network
        'distributor' => ['M3 7.5h11v9H3z', 'M14 10.5h4l2.5 3v3H14', 'M6.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM17 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z'],
        'pharmacy' => ['M4 9.5h16V20H4z', 'M3 9.5 5 4h14l2 5.5', 'M12 12v5M9.5 14.5h5'],
        'hospital' => ['M5 20V5h14v15', 'M3 20h18', 'M12 8v5M9.5 10.5h5', 'M10 20v-3.5h4V20'],
        'doctor' => ['M12 11a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6z', 'M5 20.5c.6-4 3.4-6.5 7-6.5s6.4 2.5 7 6.5', 'M9 14.6v2.2a1.8 1.8 0 0 0 3.6 0'],
        'handshake' => ['M2.5 11 6 7.5l3 1 3-1.5 3 1.5 3-1 3.5 3.5', 'M6 7.5 4 15l3.5 3 2-1.5 2 1.5 2-1.5 2 1.5 3.5-3-2-7.5', 'M9.5 12l2 1.6'],
    ];
@endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => 'icon']) }}>
    @foreach ($paths[$name] ?? [] as $d)
        <path d="{{ $d }}" pathLength="1" />
    @endforeach
</svg>
