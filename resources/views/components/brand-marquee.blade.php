@props(['tone' => 'light'])
@php($brands = \App\Support\Catalog::brands())
<div {{ $attributes->merge(['class' => 'marquee marquee--'.$tone]) }}>
    <p class="sr-only">Our brands: {{ collect($brands)->pluck('name')->join(', ') }}.</p>
    @foreach ([0, 1] as $copy)
        <ul class="marquee__track" aria-hidden="true">
            @foreach ($brands as $b)
                <li style="--hue: {{ $b['hue'] }}"><span class="marquee__pill" aria-hidden="true"></span>{{ $b['name'] }}</li>
            @endforeach
        </ul>
    @endforeach
</div>
