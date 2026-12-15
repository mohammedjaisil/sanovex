{{-- 3D product carton, or the real product photo when one exists. --}}
@props(['brand', 'hue', 'segment' => null, 'size' => 'md', 'eager' => false])
@php($photo = \App\Support\Catalog::image($brand['name']))
@if ($photo)
    <img src="{{ $photo }}" alt="{{ $brand['name'] }} — {{ $brand['composition'] }}" width="640" height="640"
         loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" {{ $attributes->merge(['class' => 'pack-photo pack-photo--'.$size]) }}>
@else
    <div {{ $attributes->merge(['class' => 'pack pack--'.$size]) }} style="--hue: {{ $hue }}" role="img" aria-label="{{ $brand['name'] }} pack: {{ $brand['composition'] }}">
        <div class="pack__body">
            <div class="pack__face pack__front">
                <span class="pack__band" aria-hidden="true"></span>
                <span class="pack__brand">{{ $brand['name'] }}</span>
                <span class="pack__comp">{{ $brand['composition'] }}</span>
                <span class="pack__foot">
                    <svg viewBox="0 0 40 40" aria-hidden="true"><g transform="rotate(-38 20 20)"><path d="M20 11h-9a9 9 0 0 0 0 18h9z" fill="var(--hue)"/><path d="M21.5 11h7.5a9 9 0 0 1 0 18h-7.5z" fill="#10242e"/></g></svg>
                    <span>Sanovex<br>Biologicals</span>
                </span>
            </div>
            <div class="pack__face pack__side" aria-hidden="true"><span>{{ $brand['name'] }}</span></div>
            <div class="pack__face pack__top" aria-hidden="true"></div>
        </div>
        <span class="pack__shadow" aria-hidden="true"></span>
    </div>
@endif
