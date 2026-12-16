<x-layout :seo="$seo">
    @php
        $all = collect(\App\Support\Catalog::brands())->keyBy('name');
        $featured = collect(['TELMIVEX 40', 'SANO VIT', 'PANCRENOVA', 'SANO DAPA', 'CARTIVEX GDM', 'MERONEX', 'OSTEOVEX D3', 'RIFANEX'])->map(fn ($n) => $all[$n]);
    @endphp

    {{-- Hero --}}
    <section class="panel hero hero--home on-dark mt-3" aria-labelledby="hero-heading">
        <x-hero-image name="home-hero" position="50% 45%" mobile="46% 40%" class="-scale-x-100" />
        <div class="wrap py-10 md:py-16">
            <h1 id="hero-heading" class="max-w-2xl text-h1">Advancing healthcare. Enriching lives.</h1>
            <p class="mt-4 max-w-xl text-white/95 md:text-lg">Building a healthier tomorrow through quality medicines, pharmaceutical expertise and a commitment to better healthcare.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('products') }}" class="btn btn-primary">Explore our products</a>
                <a href="{{ route('about') }}" class="btn btn-on-dark">About Sanovex</a>
            </div>
        </div>
    </section>

    {{-- Facts --}}
    <div class="wrap pt-6 md:pt-8">
        <dl class="grid grid-cols-1 gap-3 min-[24rem]:grid-cols-2 lg:grid-cols-4 lg:gap-5">
            @foreach ([['Collective experience', '10+ years', 'experience'], ['Medicine brands', $brandCount, 'pills'], ['Therapeutic segments', count($segments), 'portfolio'], ['Head office', 'Bengaluru', 'pin']] as [$label, $figure, $icon])
                <div class="fact">
                    <div class="min-w-0"><dt class="text-sm leading-snug text-ink-2">{{ $label }}</dt><dd class="mt-0.5 text-lg font-semibold text-navy sm:text-2xl">{{ $figure }}</dd></div>
                    <x-icon :name="$icon" :size="32" class="hidden shrink-0 text-brand sm:block" />
                </div>
            @endforeach
        </dl>
    </div>

    {{-- About --}}
    <section class="section" aria-labelledby="about-heading">
        <div class="wrap grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 id="about-heading" class="text-h2">A growing pharmaceutical company with a greater commitment to healthcare</h2>
                <p class="mt-4 text-ink-2">At Sanovex Biologicals, we believe that quality healthcare begins with quality medicines. We are building a carefully developed portfolio of branded pharmaceutical formulations for the Indian market.</p>
                <ul class="mt-7 grid gap-5">
                    @foreach ([
                        ['quality', 'Quality at the core', 'A strong commitment to product quality and applicable pharmaceutical standards.'],
                        ['experience', 'Industry experience', 'More than a decade of collective pharmaceutical industry experience.'],
                        ['handshake', 'Professional excellence', 'Responsible business practices and lasting customer relationships.'],
                    ] as [$icon, $title, $text])
                        <li class="flex gap-4"><span class="icon-dot"><x-icon :name="$icon" :size="28" /></span><div><h3 class="text-h3">{{ $title }}</h3><p class="text-ink-2">{{ $text }}</p></div></li>
                    @endforeach
                </ul>
                <a href="{{ route('about') }}" class="btn btn-primary mt-8">Learn more about us</a>
            </div>
            <div class="photo-pair">
                <img src="{{ asset('images/site/thumb/about.webp') }}" alt="Pharmacist selecting a medicine from stocked shelves" width="1000" height="667" loading="lazy">
                <img src="{{ asset('images/site/about-2.webp') }}" alt="Gloved hands preparing capsules" width="900" height="506" loading="lazy">
            </div>
        </div>
    </section>

    {{-- Therapeutic areas --}}
    <section class="panel bg-tint" aria-labelledby="areas-heading">
        <div class="wrap section">
            <div class="mx-auto max-w-2xl text-center">
                <h2 id="areas-heading" class="text-h2">Quality medicines across therapeutic segments</h2>
                <p class="mt-3 text-ink-2">Our growing range of brands reflects our commitment to quality, consistency and value.</p>
            </div>
            <ul class="mt-9 grid grid-cols-2 gap-3 md:gap-5 lg:grid-cols-4">
                @foreach ($segments as $slug => $segment)
                    <li><a href="{{ route('segment', $slug) }}" class="area on-dark h-full">
                        <img src="{{ asset("images/site/area/$slug.webp") }}" alt="" width="800" height="533" loading="lazy">
                        <h3 class="leading-snug">{{ $segment['name'] }}</h3>
                        <p class="text-sm">{{ count($segment['brands']) }} {{ \Illuminate\Support\Str::plural('brand', count($segment['brands'])) }}</p>
                    </a></li>
                @endforeach
                <li><a href="{{ route('products') }}" class="area area--solid on-dark h-full">
                    <x-icon name="pills" :size="36" class="mb-auto" />
                    <h3 class="leading-snug">View all products</h3>
                    <p class="text-sm">{{ $brandCount }} brands</p>
                </a></li>
            </ul>
        </div>
    </section>

    {{-- Products --}}
    <section class="section" aria-labelledby="products-heading">
        <div class="wrap">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                <h2 id="products-heading" class="text-h2">Our products</h2>
                <a href="{{ route('products') }}" class="btn btn-outline">View all products</a>
            </div>
            <ul class="product-grid">@foreach ($featured as $brand)<x-product-card :brand="$brand" />@endforeach</ul>
            <p class="mt-5 text-sm text-ink-3">Pack images are illustrative.</p>
        </div>
    </section>

    {{-- Quality --}}
    <section class="panel hero on-dark" aria-labelledby="quality-heading">
        <x-hero-image name="quality" position="50% 45%" lazy />
        <div class="wrap section">
            <div class="max-w-xl">
                <h2 id="quality-heading" class="text-h2">Building confidence through quality</h2>
                <p class="mt-4 text-white/95">Quality is fundamental to everything we do. We recognise the responsibility that comes with pharmaceutical products, throughout the product lifecycle.</p>
                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach (['Regulatory compliance', 'Formulation consistency', 'Safety and traceability', 'Storage and handling', 'Packaging accuracy', 'Continuous improvement'] as $point)
                        <li class="flex items-center gap-3"><svg class="shrink-0" width="22" height="22" viewBox="0 0 22 22" aria-hidden="true"><circle cx="11" cy="11" r="11" fill="#20a68a"/><path d="m6.5 11.3 3 3 6-6.3" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('quality') }}" class="btn btn-light mt-8">Our quality approach</a>
            </div>
        </div>
    </section>

    {{-- Network --}}
    <section class="section" aria-labelledby="network-heading">
        <div class="wrap">
            <div class="mx-auto max-w-2xl text-center">
                <h2 id="network-heading" class="text-h2">Building a strong pharmaceutical presence across India</h2>
                <p class="mt-3 text-ink-2">We welcome long-term professional relationships across the healthcare ecosystem.</p>
            </div>
            <ul class="mt-9 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['market', 'Distributors and stockists', 'Associate with our growing range of medicine brands.', 'distributor', 'Become a distributor'],
                    ['contact', 'Pharmacies and hospitals', 'Enquire about supply for pharmacies, hospitals and healthcare institutions.', 'institutional', 'Make an enquiry'],
                    ['business', 'Business associates', 'Explore strategic partnerships that support mutual growth.', 'partnership', 'Propose a partnership'],
                ] as [$photo, $title, $text, $type, $cta])
                    <li class="card flex flex-col overflow-hidden !p-0">
                        <img src="{{ asset("images/site/thumb/$photo.webp") }}" alt="" width="900" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover">
                        <div class="flex flex-1 flex-col items-start p-6"><h3 class="text-h3">{{ $title }}</h3><p class="mt-2 flex-1 text-ink-2">{{ $text }}</p><a href="{{ route('contact', ['type' => $type]) }}#enquiry-form" class="text-link mt-3">{{ $cta }}<x-icon name="arrow" :size="18" /></a></div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Careers --}}
    <section class="panel on-dark mb-3 bg-green text-white" aria-labelledby="careers-heading">
        <div class="grid lg:grid-cols-2">
            <div class="self-center px-6 py-10 sm:px-10 lg:px-16 lg:py-16">
                <h2 id="careers-heading" class="text-h2">Be part of our growing pharmaceutical journey</h2>
                <p class="mt-4 max-w-lg">We value dedication, professional integrity, enthusiasm and a willingness to learn.</p>
                <div class="mt-7 flex flex-wrap gap-3"><a href="{{ route('careers') }}" class="btn btn-light">View career opportunities</a><a href="{{ route('contact') }}" class="btn btn-on-dark">Contact us</a></div>
            </div>
            <img src="{{ asset('images/site/thumb/careers.webp') }}" alt="Two colleagues working together at a laptop" width="1000" height="667" loading="lazy" class="h-64 w-full object-cover sm:h-80 lg:h-full lg:max-h-[27rem]">
        </div>
    </section>
</x-layout>
