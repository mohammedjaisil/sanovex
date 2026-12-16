<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" photo="products" kicker="Pharmaceutical products" title="Quality medicines. Thoughtfully developed."
        lede="Our portfolio represents our commitment to delivering quality medicines across diverse therapeutic segments." />

    <section id="brands" class="section" aria-labelledby="brands-heading">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                <h2 id="brands-heading" class="text-h2">Our pharmaceutical brands</h2>
                <p class="text-ink-3" aria-live="polite" data-register-status>{{ count($brands) }} products shown</p>
            </div>
            <div class="mt-6 mb-8 grid gap-4">
                <label class="relative block w-full sm:max-w-sm">
                    <span class="sr-only">Search brands or molecules</span>
                    <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-3" width="18" height="18" viewBox="0 0 20 20" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="m14 14 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input type="search" data-search class="input !pl-11" placeholder="Search brand or molecule" autocomplete="off">
                </label>
                <label class="block sm:hidden">
                    <span class="sr-only">Filter by therapeutic segment</span>
                    <select class="input" data-filter-select autocomplete="off">
                        <option value="all">All segments ({{ count($brands) }})</option>
                        @foreach ($segments as $slug => $segment)
                            <option value="{{ $slug }}">{{ $segment['name'] }} ({{ count($segment['brands']) }})</option>
                        @endforeach
                    </select>
                </label>
                <div class="hidden flex-wrap gap-2 sm:flex" role="group" aria-label="Filter by therapeutic segment">
                    <button type="button" class="chip" data-filter="all" aria-pressed="true">All ({{ count($brands) }})</button>
                    @foreach ($segments as $slug => $segment)
                        <button type="button" class="chip" data-filter="{{ $slug }}" aria-pressed="false">{{ $segment['name'] }} ({{ count($segment['brands']) }})</button>
                    @endforeach
                </div>
            </div>

            <ul class="product-grid" data-register>@foreach ($brands as $brand)<x-product-card :brand="$brand" />@endforeach</ul>

            <div class="card text-center" data-register-empty hidden>
                <p class="text-h3">No product matches that search.</p>
                <p class="mt-2 text-ink-2">Try a molecule such as “pantoprazole”, or <a href="{{ route('contact', ['type' => 'product']) }}" class="text-teal-deep underline underline-offset-4">ask our team</a>.</p>
            </div>

            <p class="mt-8 max-w-3xl text-sm text-ink-3">Pack images are illustrative. Product descriptions, compositions, indications, pack sizes and other product information will be published in accordance with approved product information and applicable regulations.</p>
        </div>
    </section>

    <x-cta title="Need product information?" text="For detailed product information, business enquiries and distribution opportunities, please contact our team.">
        <a href="{{ route('contact', ['type' => 'quote']) }}" class="btn btn-primary">Get a quote</a>
        <a href="{{ route('contact', ['type' => 'distributor']) }}" class="btn btn-light">Become a distributor</a>
    </x-cta>
</x-layout>
