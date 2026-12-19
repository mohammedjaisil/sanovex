<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" variant="split" title="Driven by experience. United by purpose. Committed to healthcare."
        lede="Sanovex Biologicals is an emerging pharmaceutical company established with a vision to contribute to the healthcare industry through quality pharmaceutical formulations and trusted medicine brands." />

    <section class="section">
        <div class="wrap grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6"><h2 class="text-h2">More than a decade of pharmaceutical experience, now building our own brands.</h2><div class="photo-pair mt-8"><img src="{{ asset('images/site/thumb/business.webp') }}" alt="" width="900" height="600" loading="lazy"><img src="{{ asset('images/site/about-2.webp') }}" alt="" width="900" height="506" loading="lazy"></div></div>
            <div class="copy lg:col-span-5 lg:col-start-8">
                <p>Our organisation brings together enthusiastic and experienced professionals with years of hands-on experience in pharmaceutical trade, medicine distribution and institutional supplies across India.</p>
                <p>This experience has provided us with a deep understanding of pharmaceutical markets, therapeutic requirements, customer expectations and the importance of maintaining consistent quality standards.</p>
                <p>Today, we are channelising this knowledge and experience towards building our own pharmaceutical brand portfolio and establishing Sanovex Biologicals as a recognised name in the industry.</p>
                <p>We believe that a successful pharmaceutical company is built on more than products. It requires scientific understanding, quality consciousness, professional integrity, market knowledge and a long-term commitment to healthcare.</p>
                <p class="!text-ink font-semibold">At Sanovex Biologicals, these principles guide our journey.</p>
            </div>
        </div>
    </section>

    {{-- Vision & mission --}}
    <section class="section bg-mist">
        <div class="wrap grid gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 class="text-h3">Our vision</h2>
                <p class="mt-4 text-lg text-ink-2">
                    To emerge as a respected and trusted pharmaceutical company in India, recognised for quality medicine brands, professional excellence, innovation and a meaningful contribution to healthcare.
                </p>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <h2 class="text-h3">Our mission</h2>
                <ul class="mt-4 divide-y divide-ink/10">
                    @foreach ([
                        'To develop and market quality pharmaceutical products that address evolving healthcare requirements.',
                        'To continuously expand our pharmaceutical portfolio through responsible product development, quality-focused practices and market-driven strategies.',
                        'To build lasting relationships with healthcare professionals, distributors, pharmacies, hospitals and institutional partners.',
                        'To create sustainable growth while maintaining our commitment to quality, integrity and ethical business practices.',
                    ] as $line)
                        <li class="py-5 text-ink-2">{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Philosophy --}}
    <section class="section">
        <div class="wrap">
            <h2 class="text-h3">Our philosophy</h2>
            <p class="mt-4 max-w-3xl text-h2 font-semibold text-navy">Quality is not an option. It is our responsibility.</p>
            <div class="copy mt-10">
                <p>We believe that every pharmaceutical product carries a responsibility towards healthcare and human well-being.</p>
                <p>Our philosophy is built around delivering quality, maintaining trust, embracing continuous improvement and creating long-term value for everyone associated with our organisation.</p>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="section on-dark bg-navy text-white" aria-labelledby="values-heading">
        <div class="wrap">
            <h2 id="values-heading" class="text-h2">Our core values</h2>
            <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Quality', 'A consistent commitment to pharmaceutical product quality and applicable standards.'],
                    ['Integrity', 'Conducting our business with honesty, transparency and responsibility.'],
                    ['Innovation', 'Encouraging continuous improvement and exploring opportunities to strengthen our product portfolio.'],
                    ['Excellence', 'Striving for professional excellence in every aspect of our operations.'],
                    ['Commitment', 'Building lasting relationships through reliability and dedication.'],
                    ['Growth', 'Pursuing sustainable growth while contributing to the advancement of healthcare.'],
                ] as [$term, $desc])
                    <div class="rounded-2xl border border-white/40 p-6">
                        <dt class="text-h3 text-white">{{ $term }}</dt>
                        <dd class="mt-3 text-white/95">{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-cta title="Want to know more about Sanovex?" text="Talk to our team in Bengaluru about our medicines, supply or careers." />
</x-layout>
