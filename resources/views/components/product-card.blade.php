@props(['brand'])
@php($slug = \App\Support\Catalog::anchor($brand['name']))
<li id="{{ $slug }}" class="product-card" data-brand="{{ strtolower($brand['name'].' '.$brand['composition'].' '.$brand['segment_name']) }}" data-segment="{{ $brand['segment'] }}">
    <div class="product-card__stage"><x-pack :brand="$brand" /></div>
    <div class="product-card__body">
        <h3 class="text-[0.9rem] sm:text-lg">{{ $brand['name'] }}</h3>
        <p class="mt-1 text-[0.8rem] leading-snug text-ink-2 sm:text-sm">{{ $brand['composition'] }}</p>
        <p class="mt-2 mb-4 flex-1 text-[0.8rem] leading-snug text-green sm:text-sm">{{ $brand['segment_name'] }}</p>
        <a href="{{ route('contact', ['type' => 'quote', 'brand' => $slug]) }}#enquiry-form" class="btn btn-primary w-full">Get a quote<span class="sr-only"> for {{ $brand['name'] }}</span></a>
    </div>
</li>
