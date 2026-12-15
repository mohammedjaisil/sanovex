@props(['brand', 'index' => 0])
@php($slug = \App\Support\Catalog::anchor($brand['name']))
<li id="{{ $slug }}" class="product-card" data-brand="{{ strtolower($brand['name'].' '.$brand['composition'].' '.$brand['segment_name']) }}"
    data-segment="{{ $brand['segment'] }}" data-reveal style="--hue: {{ $brand['hue'] }}; view-transition-name: card-{{ $slug }}">
    <div class="product-card__stage">
        <x-pack :brand="$brand" :hue="$brand['hue']" />
    </div>
    <div class="product-card__body">
        <a href="{{ route('segment', $brand['segment']) }}" class="product-card__seg"><span class="chip-dot" aria-hidden="true"></span>{{ $brand['segment_name'] }}</a>
        <h3 class="product-card__name">{{ $brand['name'] }}</h3>
        <p class="product-card__comp">{{ $brand['composition'] }}</p>
        <div class="product-card__actions">
            <button type="button" class="product-card__view" data-quickview
                    data-name="{{ $brand['name'] }}" data-composition="{{ $brand['composition'] }}"
                    data-segment-name="{{ $brand['segment_name'] }}" data-segment-url="{{ route('segment', $brand['segment']) }}"
                    data-enquire-url="{{ route('contact', ['type' => 'product', 'brand' => $slug]) }}">
                Quick view<span class="sr-only"> of {{ $brand['name'] }}</span>
            </button>
            <a href="{{ route('contact', ['type' => 'product', 'brand' => $slug]) }}" class="product-card__enquire">Enquire<span class="sr-only"> about {{ $brand['name'] }}</span></a>
        </div>
    </div>
</li>
