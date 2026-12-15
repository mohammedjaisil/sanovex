{{-- Animated business-network diagram: Sanovex hub with flowing links to each partner group. --}}
@php
    $nodes = [
        ['a', 'distributor', 'Distributors & stockists', 'Product availability and market reach', 'M50 50 Q 30 22 17 17'],
        ['b', 'pharmacy', 'Pharmacies & medical stores', 'Professional retail relationships', 'M50 50 Q 70 22 83 17'],
        ['c', 'hospital', 'Hospitals & institutions', 'Institutional supply partnerships', 'M50 50 Q 33 57 17 50'],
        ['d', 'doctor', 'Healthcare professionals', 'Responsible professional engagement', 'M50 50 Q 67 57 83 50'],
        ['e', 'handshake', 'Business associates', 'Strategic partnerships for growth', 'M50 50 Q 44 68 50 83'],
    ];
@endphp
<div class="network" data-reveal>
    <svg class="network__links" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
        @foreach ($nodes as $i => $n)
            <path d="{{ $n[4] }}" class="network__track" vector-effect="non-scaling-stroke"/>
            <path d="{{ $n[4] }}" class="network__flow" vector-effect="non-scaling-stroke" style="--i: {{ $i }}"/>
        @endforeach
    </svg>

    <div class="network__hub">
        <span class="network__pulse" aria-hidden="true"></span>
        <span class="network__pulse network__pulse--2" aria-hidden="true"></span>
        <div class="network__hub-core">
            <svg width="44" height="44" viewBox="0 0 40 40" aria-hidden="true"><g transform="rotate(-38 20 20)"><path d="M20 11h-9a9 9 0 0 0 0 18h9z" fill="#0b6e6e"/><path d="M21.5 11h7.5a9 9 0 0 1 0 18h-7.5z" fill="#fff"/></g></svg>
            <span>Sanovex<br>Biologicals</span>
        </div>
    </div>

    <ul class="contents">
        @foreach ($nodes as $i => [$area, $icon, $title, $desc])
            <li class="network__node" style="grid-area: {{ $area }}; --i: {{ $i }}">
                <span class="network__icon"><x-icon :name="$icon" :size="22" /></span>
                <span>
                    <strong class="block font-bold leading-snug">{{ $title }}</strong>
                    <span class="mt-0.5 block text-sm text-white/65">{{ $desc }}</span>
                </span>
            </li>
        @endforeach
    </ul>
</div>
