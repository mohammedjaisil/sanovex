@props(['brand'])
@php($slug = \App\Support\Catalog::anchor($brand['name']))
<li id="{{ $slug }}" class="product-card" data-brand="{{ strtolower($brand['name'].' '.$brand['composition'].' '.$brand['segment_name']) }}" data-segment="{{ $brand['segment'] }}">
    <div class="product-card__stage"><x-pack :brand="$brand" /></div>
    <div class="product-card__body">
        <p class="text-[0.8rem] leading-snug text-ink-3 sm:text-sm">{{ $brand['segment_name'] }}</p>
        <h3 class="mt-1 font-semibold sm:text-lg">{{ $brand['name'] }}</h3>
        <p class="mt-1 mb-4 flex-1 text-[0.8rem] leading-snug text-ink-2 sm:text-sm">{{ $brand['composition'] }}</p>
        <a href="{{ route('contact', ['type' => 'quote', 'brand' => $slug]) }}#enquiry-form" class="btn btn-primary w-full"><x-icon name="quote" :size="18" />Get a quote<span class="sr-only"> for {{ $brand['name'] }}</span></a>
    </div>
</li>
