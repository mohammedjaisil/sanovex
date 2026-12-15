{{-- Illustrative molecular structure that draws itself when scrolled into view (generic, not a specific drug). --}}
@php
    $r = 40;
    $hex = function ($cx, $cy) use ($r) {
        $pts = [];
        foreach ([-90, -30, 30, 90, 150, 210] as $a) {
            $pts[] = round($cx + $r * cos(deg2rad($a)), 1).','.round($cy + $r * sin(deg2rad($a)), 1);
        }
        return 'M'.implode(' L', $pts).' Z';
    };
    $rings = [[150, 250], [219.3, 250], [253.9, 190]];
    $bonds = [
        ['M115.4 270 L78 292'],            // A → OH
        ['M219.3 290 L219.3 336'],         // B → N
        ['M219.3 336 L258 358'],           // N → CH3
        ['M249.9 150 L249.9 108 M257.9 150 L257.9 108'], // C = O (double bond)
        ['M288.5 210 L326 188'],           // C → F
    ];
    $atoms = [[66, 299, 'OH'], [219.3, 344, 'N'], [270, 365, 'CH₃'], [253.9, 96, 'O'], [338, 181, 'F']];
@endphp
<svg viewBox="0 0 400 420" class="molecule" role="img" aria-label="Illustration of a molecular structure">
    <defs>
        <radialGradient id="mol-glow" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#0b6e6e" stop-opacity=".16"/>
            <stop offset="1" stop-color="#0b6e6e" stop-opacity="0"/>
        </radialGradient>
    </defs>
    <circle cx="200" cy="230" r="170" fill="url(#mol-glow)"/>
    <g class="molecule__spin">
        @foreach ($rings as $i => [$cx, $cy])
            <path d="{{ $hex($cx, $cy) }}" pathLength="1" class="molecule__line" style="--i: {{ $i }}"/>
            @if ($i < 2)
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="22" pathLength="1" class="molecule__line molecule__line--soft" style="--i: {{ $i + 2 }}"/>
            @endif
        @endforeach
        @foreach ($bonds as $i => [$d])
            <path d="{{ $d }}" pathLength="1" class="molecule__line" style="--i: {{ $i + 3 }}"/>
        @endforeach
        @foreach ($atoms as $i => [$x, $y, $label])
            <g class="molecule__atom" style="--i: {{ $i + 6 }}; transform-origin: {{ $x }}px {{ $y }}px">
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ mb_strlen($label) > 1 ? 19 : 15 }}"/>
                <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle">{{ $label }}</text>
            </g>
        @endforeach
    </g>
</svg>
