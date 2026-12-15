<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" kicker="Therapeutic segment" :title="$segment['name']" :lede="$segment['summary']">
        <x-slot:aside>
            <x-still-life :brands="collect(\App\Support\Catalog::brands())->where('segment', $segment['slug'])->take(3)->values()->all()" :hue="$segment['hue']" class="aspect-[4/3]" />
        </x-slot:aside>
    </x-page-hero>

    <section class="section" style="--hue: {{ $segment['hue'] }}" aria-labelledby="segment-brands">
        <div class="wrap grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h2 id="segment-brands" class="text-h2">{{ $segment['name'] }} brands</h2>
                <ul class="product-grid product-grid--2 !mt-10">
                    @foreach (collect(\App\Support\Catalog::brands())->where("segment", $segment["slug"]) as $brand)
                        <x-product-card :brand="$brand" />
                    @endforeach
                </ul>
                <p class="mt-8 max-w-2xl text-sm text-ink-3">
                    Detailed product information will be published in accordance with approved product information and applicable regulations. Always refer to the approved packaging and prescribing information. Medicines should be used only under the guidance of a qualified healthcare professional.
                </p>
            </div>

            <aside class="lg:col-span-4" aria-label="Other therapeutic segments">
                <div class="lg:sticky lg:top-28 rounded bg-mist p-7">
                    <h2 class="font-bold">Other segments</h2>
                    <ul class="mt-4 grid gap-1">
                        @foreach ($segments as $slug => $other)
                            @continue($slug === $segment['slug'])
                            <li style="--hue: {{ $other['hue'] }}">
                                <a href="{{ route('segment', $slug) }}" class="flex items-center justify-between gap-3 rounded px-2 py-2.5 text-ink-2 hover:bg-white hover:text-ink">
                                    <span class="flex items-center gap-3"><span class="chip-dot" aria-hidden="true"></span>{{ $other['name'] }}</span>
                                    <span class="text-sm text-ink-3">{{ count($other['brands']) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('products') }}" class="btn btn-ghost mt-6 w-full justify-center">All products</a>
                </div>
            </aside>
        </div>
    </section>

    <x-quickview />

    <x-cta title="Distribute {{ strtolower($segment['name']) }} brands" text="We invite distributors, stockists and institutional partners to associate with our growing range of medicine brands.">
        <a href="{{ route('contact', ['type' => 'distributor']) }}" class="btn btn-light">Become a distributor</a>
        <a href="{{ route('contact', ['type' => 'product']) }}" class="btn btn-on-ink">Request product information</a>
    </x-cta>
</x-layout>
