<x-layout :seo="$seo">
    {{-- Hero --}}
    @php
        $slides = [
            ['home-hero', '60% 40%', '78% 40%', '', 'Advancing healthcare. Enriching lives.', 'Building a healthier tomorrow through quality medicines, pharmaceutical expertise and a commitment to better healthcare.', [[route('products'), 'Explore our products'], [route('about'), 'About Sanovex']]],
            ['products', '50% 50%', '50% 50%', '', $brandCount.' brands. '.count($segments).' areas of care.', 'Our own portfolio of branded formulations for cardiovascular, diabetic, gastrointestinal, nutritional, pain and general healthcare.', [[route('products'), 'View all products'], [route('contact', ['type' => 'quote']).'#enquiry-form', 'Get a quote']]],
            ['why', '50% 40%', '50% 40%', '', 'Committed to better healthcare across India', 'From our base in Bengaluru, we bring our medicines to patients through distributors, pharmacies and hospitals.', [[route('market'), 'Our market presence'], [route('contact'), 'Contact us']]],
        ];
    @endphp
    <section class="panel hero-slider on-dark mt-3" aria-roledescription="carousel" aria-label="Highlights" data-slider>
        <div class="hero-slider__track" data-slider-track>
            @foreach ($slides as $i => [$img, $pos, $posM, $imgClass, $title, $text, $links])
                <div class="hero hero--home hero-slider__slide" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}" @if ($i) aria-hidden="true" inert @endif data-slide>
                    <x-hero-image :name="$img" :position="$pos" :mobile="$posM" :class="$imgClass" :lazy="$i > 0" />
                    <div class="wrap pt-10 pb-24 md:py-16">
                        @if ($i === 0)
                            <h1 class="max-w-2xl text-h1">{{ $title }}</h1>
                        @else
                            <h2 class="max-w-2xl text-h1">{{ $title }}</h2>
                        @endif
                        <p class="mt-4 max-w-xl text-white/95 md:text-lg">{{ $text }}</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ $links[0][0] }}" class="btn btn-primary">{{ $links[0][1] }}</a>
                            <a href="{{ $links[1][0] }}" class="btn btn-on-dark">{{ $links[1][1] }}</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="hero-slider__controls">
            <button type="button" class="hero-slider__arrow" data-slider-prev aria-label="Previous slide"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7" stroke="currentColor" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            <div class="flex items-center gap-1">
                @foreach ($slides as $i => $slide)
                    <button type="button" class="hero-slider__dot" data-slider-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}" @if (! $i) aria-current="true" @endif><span></span></button>
                @endforeach
            </div>
            <button type="button" class="hero-slider__arrow" data-slider-next aria-label="Next slide"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </div>
    </section>

    {{-- About --}}
    <section class="section" aria-labelledby="about-heading">
        <div class="wrap">
            {{-- Intro row --}}
            <div class="grid gap-6 lg:grid-cols-2 lg:items-end lg:gap-16">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.12em] text-green">About Sanovex</p>
                    <h2 id="about-heading" class="mt-3 text-h2">A growing pharmaceutical company with a greater commitment to healthcare</h2>
                </div>
                <div class="lg:border-l-4 lg:border-brand lg:pl-8">
                    <p class="text-ink-2 md:text-lg">At Sanovex Biologicals, we believe that quality healthcare begins with quality medicines. We are building a carefully developed portfolio of our own branded formulations for the Indian market.</p>
                    <a href="{{ route('about') }}" class="text-link mt-3">Learn more about us<x-icon name="arrow" :size="18" /></a>
                </div>
            </div>

            {{-- Photo + values row --}}
            <div class="mt-10 grid gap-5 md:mt-14 lg:grid-cols-12 lg:gap-6">
                <div class="relative overflow-hidden rounded-3xl lg:col-span-7">
                    <img src="{{ asset('images/site/lab.webp') }}" srcset="{{ asset('images/site/thumb/lab.webp') }} 900w, {{ asset('images/site/lab.webp') }} 1800w" sizes="(min-width: 64rem) 58vw, 100vw" alt="Scientist working in a modern pharmaceutical laboratory" width="1800" height="1200" loading="lazy" class="h-full min-h-72 w-full object-cover">
                    <div class="on-dark absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy/90 to-transparent p-6 pt-20 text-white sm:p-8 sm:pt-24">
                        <p class="text-2xl font-semibold sm:text-3xl">{{ $brandCount }} brands</p>
                        <p class="text-white/90">across {{ count($segments) }} therapeutic segments, made for India</p>
                    </div>
                </div>
                <ul class="grid gap-4 lg:col-span-5">
                    @foreach ([
                        ['quality', 'Quality at the core', 'A strong commitment to product quality and applicable pharmaceutical standards.'],
                        ['experience', 'Industry experience', 'Experienced professionals from pharmaceutical trade, distribution and supply.'],
                        ['handshake', 'Professional excellence', 'Responsible business practices and lasting customer relationships.'],
                    ] as $n => [$icon, $title, $text])
                        <li class="flex gap-5 rounded-2xl border border-line bg-mist p-5 sm:p-6">
                            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-white text-green shadow-sm"><x-icon :name="$icon" :size="28" /></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-baseline justify-between gap-3">
                                    <h3 class="text-h3">{{ $title }}</h3>
                                    <span class="text-sm font-semibold text-brand" aria-hidden="true">0{{ $n + 1 }}</span>
                                </div>
                                <p class="mt-1 text-ink-2">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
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

    {{-- Video: Pexels 8381445 (free to use), muted background loop --}}
    <section class="panel on-dark video-band mt-3" aria-labelledby="video-heading">
        <video class="video-band__media" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/site/thumb/lab.webp') }}" aria-hidden="true" data-video>
            <source src="{{ asset('videos/lab.mp4') }}" type="video/mp4">
        </video>
        <div class="wrap relative py-20 text-center md:py-28">
            <p class="text-sm font-semibold uppercase tracking-[0.12em] text-[#7fe0c9]">Science and care</p>
            <h2 id="video-heading" class="mx-auto mt-3 max-w-2xl text-h1">Care in every tablet</h2>
            <p class="mx-auto mt-4 max-w-xl text-white/90 md:text-lg">Each Sanovex brand is developed to give doctors and patients a medicine they can trust, dose after dose.</p>
            <a href="{{ route('products') }}" class="btn btn-light mt-8">Explore our medicines</a>
        </div>
        <button type="button" class="video-band__toggle" data-video-toggle aria-label="Pause background video">
            <svg class="pause" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><rect x="3" y="2" width="3.5" height="12" rx="1" fill="currentColor"/><rect x="9.5" y="2" width="3.5" height="12" rx="1" fill="currentColor"/></svg>
            <svg class="play" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 2.5v11l9.5-5.5z" fill="currentColor"/></svg>
        </button>
    </section>

    {{-- Quality --}}
    <section class="section" aria-labelledby="quality-heading">
        <div class="wrap grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="relative">
                <img src="{{ asset('images/site/thumb/quality.webp') }}" alt="Gloved hand holding sample vials in a laboratory" width="900" height="600" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover lg:aspect-[4/5]">
                <div class="absolute bottom-4 left-4 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lg sm:bottom-6 sm:left-6">
                    <span class="grid size-10 place-items-center rounded-full bg-tint text-green"><x-icon name="quality" :size="24" /></span>
                    <span class="text-sm font-semibold leading-tight text-navy">Quality at<br>every stage</span>
                </div>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.12em] text-green">Quality assurance</p>
                <h2 id="quality-heading" class="mt-3 text-h2">Quality you can rely on</h2>
                <p class="mt-4 text-ink-2">Every Sanovex brand is handled with care, from formulation and packaging to storage and supply, so that doctors and patients can rely on it.</p>
                <ul class="mt-7 grid gap-3 sm:grid-cols-2">
                    @foreach (['Regulatory compliance', 'Formulation consistency', 'Safety and traceability', 'Storage and handling', 'Packaging accuracy', 'Continuous improvement'] as $point)
                        <li class="flex items-center gap-3 rounded-xl border border-line bg-mist px-4 py-3 font-medium text-navy"><svg class="shrink-0" width="22" height="22" viewBox="0 0 22 22" aria-hidden="true"><circle cx="11" cy="11" r="11" fill="#12806a"/><path d="m6.5 11.3 3 3 6-6.3" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('quality') }}" class="btn btn-primary mt-8">Our quality approach</a>
            </div>
        </div>
    </section>

    {{-- Careers --}}
    <section class="pb-12 md:pb-20" aria-labelledby="careers-heading">
        <div class="wrap">
            <div class="on-dark relative isolate grid items-center gap-8 overflow-hidden rounded-[2rem] bg-green p-6 text-white sm:p-10 lg:grid-cols-[1.1fr_1fr] lg:gap-14 lg:p-14">
                {{-- soft brand shapes --}}
                <span class="absolute -top-24 -left-24 -z-10 size-72 rounded-full bg-white/[0.06]" aria-hidden="true"></span>
                <span class="absolute -bottom-32 left-1/3 -z-10 size-80 rounded-full bg-navy/20" aria-hidden="true"></span>

                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.12em] text-white/80">Careers</p>
                    <h2 id="careers-heading" class="mt-3 text-h2">Build your career with Sanovex</h2>
                    <p class="mt-4 max-w-lg text-white/90">We are growing our team in sales, marketing, business development and operations.</p>
                    <ul class="mt-6 flex flex-wrap gap-2">
                        @foreach (array_slice(config('site.careers'), 0, 5) as $role)
                            <li class="rounded-full border border-white/30 bg-white/10 px-3.5 py-1.5 text-sm">{{ $role }}</li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('careers') }}" class="btn btn-light">View career opportunities</a><a href="{{ route('contact', ['type' => 'career']) }}#enquiry-form" class="btn btn-on-dark">Send your CV</a></div>
                </div>

                <div class="relative">
                    <img src="{{ asset('images/site/thumb/careers.webp') }}" alt="Two colleagues working together at a laptop" width="1000" height="667" loading="lazy" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-2xl">
                    <div class="absolute -bottom-4 left-4 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 text-navy shadow-lg sm:left-6">
                        <span class="grid size-10 place-items-center rounded-full bg-tint text-green"><x-icon name="growth" :size="22" /></span>
                        <span class="text-sm font-semibold leading-tight">Grow with a<br>growing company</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
