<x-layout :seo="$seo">
    @php
        $all = collect(\App\Support\Catalog::brands())->keyBy('name');
        $pick = fn (array $names) => collect($names)->map(fn ($n) => $all[$n]);
        $img = fn ($n) => \App\Support\Catalog::image($n);
        $count = fn ($slug) => count($segments[$slug]['brands']).' '.\Illuminate\Support\Str::plural('brand', count($segments[$slug]['brands']));
        $cats = [
            ['cardiovascular-healthcare', 'CILNIVEX', '#e7d5d0'], ['nutritional-healthcare', 'SANOFER', '#fbe08a'], ['gastrointestinal-healthcare', 'PANCRENOVA', '#c5f1f4'],
            ['diabetic-healthcare', 'SANO DAPA', '#f3d9e6'], ['pain-management', 'CARTIVEX GDM', '#cdf3cf'], ['anti-infective-therapy', 'MERONEX', '#e6e6ea'], ['general-healthcare', 'DEFLAZEN', '#fde3cd'],
        ];
    @endphp

    {{-- Hero --}}
    <section class="hero hero--home on-dark" aria-labelledby="hero-heading">
        <x-hero-image name="home-hero" position="68% 30%" mobile="37% 30%" />
        @include('partials.header')
        <div class="wrap mt-auto flex flex-col gap-9 pt-44 pb-10 md:pb-14 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="pill"><x-icon name="experience" :size="17" />10+ years of collective experience</p>
                <h1 id="hero-heading" class="mt-4 text-h1">Advancing healthcare. Enriching lives.</h1>
                <p class="mt-3 max-w-md text-white/95 md:text-lg">Building a healthier tomorrow through quality medicines and pharmaceutical expertise.</p>
                <a href="{{ route('products') }}" class="btn btn-light mt-6">Explore products</a>
            </div>
            <a href="{{ route('products') }}" class="proof mx-1.5 self-start lg:self-auto">
                <span class="flex">@foreach (['SANO VIT', 'PANTOVA', 'SANO DAPA', 'PARANEX'] as $n)<img src="{{ $img($n) }}" alt="" width="46" height="46">@endforeach</span>
                <span class="leading-tight"><strong class="block text-lg font-semibold">{{ $brandCount }} brands</strong><span class="text-sm">{{ count($segments) }} therapeutic segments</span></span>
            </a>
        </div>
    </section>

    {{-- Intro and facts --}}
    <section class="section">
        <div class="wrap">
            <div class="grid gap-5 lg:grid-cols-2 lg:gap-16">
                <h2 class="max-w-lg text-h2">A growing company, a greater commitment to healthcare</h2>
                <p class="text-ink-2 md:text-[1.0625rem]">We believe that quality healthcare begins with quality medicines. Driven by experienced professionals, we combine market understanding, professional expertise and a quality-focused approach to build medicine brands that healthcare professionals and business partners can trust.</p>
            </div>
            <dl class="mt-10 grid grid-cols-1 gap-6 min-[22rem]:grid-cols-2 lg:mt-12 lg:flex lg:justify-between">
                @foreach ([['experience', '10+', 'Years’ collective experience'], ['pills', $brandCount, 'Medicine brands'], ['portfolio', count($segments), 'Therapeutic segments'], ['pin', 'Bengaluru', 'Head office']] as [$icon, $figure, $label])
                    <div class="flex items-center gap-3">
                        <span class="icon-tile"><x-icon :name="$icon" :size="28" /></span>
                        <div class="flex flex-col-reverse leading-snug"><dt class="text-sm text-ink-3 sm:text-base">{{ $label }}</dt><dd class="text-xl font-medium text-forest sm:text-2xl">{{ $figure }}</dd></div>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Featured products --}}
    <section class="section bg-mist" aria-labelledby="featured-heading">
        <div class="wrap">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                <h2 id="featured-heading" class="max-w-sm text-h2">Featured products for you</h2>
                <a href="{{ route('products') }}" class="text-link">See all products <x-icon name="arrow" :size="18" /></a>
            </div>
            <ul class="product-grid">@foreach ($pick(['SANO VIT', 'TELMIVEX 40', 'PANCRENOVA', 'SANO DAPA']) as $brand)<x-product-card :brand="$brand" />@endforeach</ul>
        </div>
    </section>

    {{-- Segment tiles, categories and more products --}}
    <section class="section" aria-labelledby="areas-heading">
        <div class="wrap">
            <h2 id="areas-heading" class="sr-only">Therapeutic areas</h2>
            <div class="grid gap-5 lg:grid-cols-[5fr_4fr]">
                <a href="{{ route('segment', 'pain-management') }}" class="promo flex-col !items-start bg-aqua lg:row-span-2">
                    <span><span class="promo__tag">{{ $count('pain-management') }}</span><span class="font-display mt-3 block text-h2">Pain management</span><span class="text-ink-2">Neuropathic care and anti-inflammatory range</span></span>
                    <img src="{{ asset('images/packs/group-pain.webp') }}" alt="" width="1300" height="900" loading="lazy" class="mt-auto w-full max-w-[30rem] self-end">
                </a>
                @foreach ([['cardiovascular-healthcare', 'Cardiovascular', 'group-cardio', 'bg-lilac'], ['nutritional-healthcare', 'Nutrition', 'group-nutrition', 'bg-sand']] as [$slug, $name, $file, $bg])
                    <a href="{{ route('segment', $slug) }}" class="promo justify-between {{ $bg }}">
                        <span class="min-w-0"><span class="promo__tag">{{ $count($slug) }}</span><span class="font-display mt-3 block text-[1.15rem] leading-tight min-[24rem]:text-[1.35rem] sm:text-[1.75rem]">{{ $name }}</span><span class="mt-1 block text-ink-2">View the range</span></span>
                        <img src="{{ asset("images/packs/$file.webp") }}" alt="" width="800" height="800" loading="lazy" class="w-[38%] max-w-44 shrink-0">
                    </a>
                @endforeach
            </div>

            <ul class="cats mt-12 mb-10">
                <li><a href="{{ route('products') }}" class="cat"><span style="background: #d5e8e5"><img src="{{ $img('SANOSTAT') }}" alt="" width="70" height="70" loading="lazy"></span><span>All products</span></a></li>
                @foreach ($cats as [$slug, $brand, $bg])
                    <li><a href="{{ route('segment', $slug) }}" class="cat"><span style="background: {{ $bg }}"><img src="{{ $img($brand) }}" alt="" width="70" height="70" loading="lazy"></span><span>{{ $segments[$slug]['name'] }}</span></a></li>
                @endforeach
            </ul>

            <ul class="product-grid">@foreach ($pick(['OSTEOVEX D3', 'SANO GLIP', 'CARTIVEX GDM', 'MERONEX', 'RIFANEX', 'PARANEX', 'FEBUX', 'SANO LIV']) as $brand)<x-product-card :brand="$brand" />@endforeach</ul>
            <p class="mt-6 text-sm text-ink-3">Pack images are illustrative.</p>
        </div>
    </section>

    {{-- Network --}}
    <section class="section bg-mist" aria-labelledby="network-heading">
        <div class="wrap">
            <h2 id="network-heading" class="mx-auto max-w-2xl text-center text-h2">Building partnerships across Indian healthcare</h2>
            <ul class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([['distributor', 'Distributors & stockists'], ['pharmacy', 'Pharmacies'], ['hospital', 'Hospitals & institutions'], ['doctor', 'Healthcare professionals'], ['handshake', 'Business associates']] as [$icon, $label])
                    <li class="card flex items-center gap-3 !px-4 !py-4 font-medium leading-snug"><x-icon :name="$icon" :size="28" class="shrink-0 text-teal" />{{ $label }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Get to know us --}}
    <section class="section" aria-labelledby="know-heading">
        <div class="wrap">
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <h2 id="know-heading" class="text-h2">Get to know Sanovex</h2>
                <a href="{{ route('about') }}" class="btn btn-outline">About us</a>
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ([['about', 'Who we are', 'Professionals with more than a decade of collective experience in pharmaceutical trade, distribution and institutional supplies.'], ['quality', 'Quality is our commitment', 'How we approach compliance, formulation consistency, traceability, storage and packaging accuracy.']] as [$page, $title, $text])
                    <a href="{{ route($page) }}" class="group">
                        <img src="{{ asset("images/site/thumb/$page.webp") }}" alt="" width="900" height="600" loading="lazy" class="aspect-[4/3] w-full rounded-2xl object-cover">
                        <h3 class="mt-4 text-h3 group-hover:underline">{{ $title }}</h3>
                        <p class="mt-1 text-ink-2">{{ $text }}</p>
                    </a>
                @endforeach
                <ul class="grid content-between gap-4 md:col-span-2 md:grid-cols-2 lg:col-span-1 lg:grid-cols-1">
                    @foreach ([['market', 'Our market presence across India'], ['why', 'Why choose Sanovex Biologicals'], ['business', 'Opportunities for distributors and partners'], ['careers', 'Build your career with us']] as [$page, $title])
                        <li><a href="{{ route($page) }}" class="flex items-center gap-4 hover:underline"><img src="{{ asset("images/site/thumb/$page.webp") }}" alt="" width="132" height="88" loading="lazy" class="h-[5.5rem] w-[8.25rem] shrink-0 rounded-xl object-cover"><h3 class="leading-snug">{{ $title }}</h3></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Advantages --}}
    <section class="section bg-mist" aria-labelledby="why-heading">
        <div class="wrap">
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <h2 id="why-heading" class="text-h2">Why choose Sanovex</h2>
                <a href="{{ route('why') }}" class="btn btn-outline">See all reasons</a>
            </div>
            <ul class="scroll-row" tabindex="0" aria-label="Reasons to choose Sanovex, scrollable">
                @foreach ([
                    ['quality', 'Quality at the core', 'A strong commitment to product quality and applicable pharmaceutical standards.'],
                    ['portfolio', 'Growing portfolio', 'Our own pharmaceutical brands, expanding across relevant therapeutic segments.'],
                    ['experience', 'Industry experience', 'More than a decade of collective pharmaceutical industry experience.'],
                    ['excellence', 'Professional excellence', 'A dedicated approach to responsible business practices and customer relationships.'],
                    ['growth', 'A vision for growth', 'Building a sustainable organisation with an expanding market presence.'],
                ] as [$icon, $title, $text])
                    <li class="card w-[min(19rem,80vw)] shrink-0"><x-icon :name="$icon" :size="30" class="text-teal" /><h3 class="mt-5 text-lg">{{ $title }}</h3><p class="mt-2 text-ink-2">{{ $text }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layout>
