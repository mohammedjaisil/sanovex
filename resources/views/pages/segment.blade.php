<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" photo="segment" kicker="Therapeutic segment" :title="$segment['name']" :lede="$segment['summary']" />

    <section class="section" aria-labelledby="segment-brands">
        <div class="wrap">
            <h2 id="segment-brands" class="text-h2">{{ $segment['name'] }} brands</h2>
            <ul class="product-grid mt-7">
                @foreach (collect(\App\Support\Catalog::brands())->where('segment', $segment['slug']) as $brand)<x-product-card :brand="$brand" />@endforeach
            </ul>
            <p class="mt-8 max-w-3xl text-sm text-ink-3">Pack images are illustrative. Detailed product information will be published in accordance with approved product information and applicable regulations. Always refer to the approved packaging and prescribing information.</p>

            <h2 class="mt-14 text-h3">Other segments</h2>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($segments as $slug => $other)
                    @continue($slug === $segment['slug'])
                    <li><a href="{{ route('segment', $slug) }}" class="chip">{{ $other['name'] }} ({{ count($other['brands']) }})</a></li>
                @endforeach
                <li><a href="{{ route('products') }}" class="chip">All products</a></li>
            </ul>
        </div>
    </section>

    <x-cta title="Distribute {{ strtolower($segment['name']) }} brands" text="We invite distributors, stockists and institutional partners to associate with our growing range of medicine brands.">
        <a href="{{ route('contact', ['type' => 'quote']) }}" class="btn btn-primary">Get a quote</a>
        <a href="{{ route('contact', ['type' => 'distributor']) }}" class="btn btn-light">Become a distributor</a>
    </x-cta>
</x-layout>
