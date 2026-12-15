<x-layout :seo="$seo">
    @php
        $featured = collect($brands)->whereIn('name', ['PANTOVA', 'SANOSTAT', 'SANO GLIP'])->sortBy(fn ($b) => array_search($b['name'], ['PANTOVA', 'SANOSTAT', 'SANO GLIP']))->values();
    @endphp

    {{-- ============ Hero ============ --}}
    <x-page-hero :seo="$seo" kicker="Pharmaceutical products" title="Quality medicines. Thoughtfully developed."
        lede="Our portfolio represents our commitment to delivering quality medicines across diverse therapeutic segments. Every product reflects our approach to quality, consistency and responsible pharmaceutical practice.">
        <div class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-4">
            <a href="#brands" class="btn btn-primary">Browse all {{ count($brands) }} brands</a>
            <a href="#segments-heading" class="link-arrow">Browse by segment</a>
        </div>
        <x-slot:aside>
            <x-still-life :brands="$featured->all()" blister layout="hero" class="aspect-[4/3.2]" />
        </x-slot:aside>
    </x-page-hero>

    {{-- ============ Product listing ============ --}}
    <section id="brands" class="section !pt-14" aria-labelledby="brands-heading">
        <div class="wrap">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="kicker">Our brands</p>
                    <h2 id="brands-heading" class="mt-3 text-h2">Introducing our pharmaceutical brands</h2>
                </div>
                <p class="text-ink-3" aria-live="polite" data-register-status>{{ count($brands) }} brands shown</p>
            </div>

            <div class="filter-bar" data-filter-bar>
                <div class="flex gap-2 overflow-x-auto pb-1 lg:flex-wrap lg:overflow-visible" role="group" aria-label="Filter by therapeutic segment">
                    <button type="button" class="chip" data-filter="all" aria-pressed="true">All <span class="chip-count">{{ count($brands) }}</span></button>
                    @foreach ($segments as $slug => $segment)
                        <button type="button" class="chip" data-filter="{{ $slug }}" aria-pressed="false" style="--hue: {{ $segment['hue'] }}"><span class="chip-dot" aria-hidden="true"></span>{{ $segment['name'] }} <span class="chip-count">{{ count($segment['brands']) }}</span></button>
                    @endforeach
                </div>
                <label class="relative block w-full shrink-0 lg:w-72">
                    <span class="sr-only">Search brands or molecules</span>
                    <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-3" width="18" height="18" viewBox="0 0 20 20" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="m14 14 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input type="search" data-search class="input !min-h-[2.75rem] !rounded-full !pl-11" placeholder="Search brand or molecule" autocomplete="off">
                </label>
            </div>

            <ul class="product-grid" data-register>
                @foreach ($brands as $i => $brand)
                    <x-product-card :brand="$brand" :index="$i" />
                @endforeach
            </ul>

            <div class="mt-10 rounded bg-white p-10 text-center ring-1 ring-ink/10" data-register-empty hidden>
                <p class="text-h3">No brand matches that search.</p>
                <p class="mt-2 text-ink-2">Try a molecule such as “pantoprazole”, or <a href="{{ route('contact', ['type' => 'product']) }}" class="font-semibold text-teal underline underline-offset-4">ask our team</a>.</p>
            </div>

            <p class="mt-10 max-w-3xl text-sm text-ink-3">
                Pack artwork is illustrative. Product descriptions, compositions, indications, pack sizes and other product information will be published in accordance with approved product information and applicable regulations.
            </p>
        </div>
    </section>

    {{-- ============ Segments ============ --}}
    <section class="section bg-mist" aria-labelledby="segments-heading">
        <div class="wrap">
            <h2 id="segments-heading" class="text-h2">Browse by therapeutic segment</h2>
            <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                @foreach ($segments as $slug => $segment)
                    <li style="--hue: {{ $segment['hue'] }}" data-reveal class="segment-tile group relative flex flex-col rounded bg-white p-6 ring-1 ring-ink/10 {{ $loop->first ? 'lg:col-span-2' : '' }}">
                        <span class="register-swatch" aria-hidden="true"></span>
                        <h3 class="mt-6 text-xl font-bold tracking-tight">
                            <a href="{{ route('segment', $slug) }}" class="after:absolute after:inset-0 after:rounded">{{ $segment['name'] }}</a>
                        </h3>
                        <p class="mt-2 flex-1 text-[0.95rem] text-ink-2">{{ $segment['summary'] }}</p>
                        <p class="mt-5 text-sm font-semibold text-[color:var(--hue)]">{{ count($segment['brands']) }} {{ \Illuminate\Support\Str::plural('brand', count($segment['brands'])) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-quickview />

    <x-cta title="Need product information?" text="For detailed product information, business enquiries and distribution opportunities, please contact our team.">
        <a href="{{ route('contact', ['type' => 'product']) }}" class="btn btn-light">Request product information</a>
        <a href="{{ route('contact', ['type' => 'distributor']) }}" class="btn btn-on-ink">Become a distributor</a>
    </x-cta>
</x-layout>
