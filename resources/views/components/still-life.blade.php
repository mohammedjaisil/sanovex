{{--
    Studio product still-life: cartons (and optionally the blister strip) on a tinted backdrop with a floor,
    styled like pharmaceutical product photography. Positions: [left %, bottom %, size (cqw), z-index].
--}}
@props(['brands', 'hue' => '#0b6e6e', 'blister' => false, 'layout' => null])
@php
    $brands = array_values($brands);
    $presets = [
        1 => [[34, 14, 32, 2]],
        2 => [[16, 13, 28, 2], [55, 19, 24, 1]],
        3 => [[5, 18, 23, 1], [36, 11, 27, 3], [69, 20, 21, 2]],
        'hero' => [[43, 12, 18, 3], [64, 18, 15, 2], [82, 24, 12, 1]],
    ];
    $spots = $presets[$layout ?? count($brands)] ?? $presets[3];
@endphp
<div {{ $attributes->merge(['class' => 'still']) }} style="--hue: {{ $hue }}" @if ($blister) data-blister @endif>
    <span class="still__floor" aria-hidden="true"></span>
    @if ($blister)
        @php
            $cavities = [
                ['#0b6e6e', '#ffffff', 'cap'], ['#0b6e6e', '#ffffff', 'cap'],
                ['', '', 'tab'], ['', '', 'tab'],
                ['#2f5da8', '#e8eef7', 'cap'], ['', '', 'empty'],
                ['#a23e48', '#f6e9ea', 'cap'], ['#b07d12', '#fbf3df', 'cap'],
                ['', '', 'tab'], ['#3e7a3a', '#eaf3e8', 'cap'],
            ];
        @endphp
        <div class="still__blister blister-stage" aria-hidden="true">
            <div class="blister">
                <span class="blister-perf"></span>
                @foreach ($cavities as $i => [$a, $b, $kind])
                    <span class="cavity {{ $kind === 'empty' ? 'cavity--empty' : '' }}" style="--i: {{ $i }}">
                        @if ($kind === 'cap')
                            <span class="pill" style="--pill-a: {{ $a }}; --pill-b: {{ $b }}; --i: {{ $i }}"></span>
                        @elseif ($kind === 'tab')
                            <span class="pill pill--tab" style="--i: {{ $i }}"></span>
                        @endif
                    </span>
                @endforeach
                <span class="blister-label"><span>SANOVEX BIOLOGICALS</span><span>QUALITY. TRUST.</span></span>
            </div>
        </div>
    @endif
    @foreach ($brands as $i => $brand)
        @php [$x, $y, $k, $z] = $spots[$i] ?? end($spots); @endphp
        <div class="still__item" style="left: {{ $x }}%; bottom: {{ $y }}%; --k: {{ $k }}; z-index: {{ $z }}; --n: {{ $i }}">
            <x-pack :brand="$brand" :hue="$brand['hue'] ?? $hue" />
        </div>
    @endforeach
</div>
