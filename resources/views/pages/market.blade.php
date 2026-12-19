<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" variant="navy" title="Building a strong pharmaceutical presence across India."
        lede="Sanovex Biologicals aims to establish a strong and sustainable presence in the Indian pharmaceutical market." />

    <section class="section">
        <div class="wrap grid gap-12 lg:grid-cols-12">
            <h2 class="text-h2 lg:col-span-5">Market access built on dependable relationships.</h2>
            <div class="copy lg:col-span-6 lg:col-start-7">
                <p>With our team's experience across pharmaceutical trade and institutional supplies, we understand the importance of market accessibility, dependable business relationships and professional engagement.</p>
                <p>Our growth strategy focuses on expanding our pharmaceutical portfolio, strengthening our distribution network and developing meaningful relationships across the healthcare ecosystem.</p>
            </div>
        </div>
    </section>

    <section class="section bg-mist" aria-labelledby="network-heading">
        <div class="wrap">
            <h2 id="network-heading" class="text-h2">Our business network</h2>
            <ul class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-6">
                @foreach ([
                    ['Pharmaceutical distributors & stockists', 'Developing a reliable network of pharmaceutical distributors and stockists to strengthen product availability and market reach.', 'distributor', 'lg:col-span-3'],
                    ['Pharmacies & medical stores', 'Building professional relationships with pharmacies and medical retailers across different markets.', 'partnership', 'lg:col-span-3'],
                    ['Hospitals & healthcare institutions', 'Exploring institutional business opportunities and pharmaceutical supply partnerships.', 'institutional', 'lg:col-span-2'],
                    ['Healthcare professionals', 'Building awareness of our pharmaceutical portfolio through appropriate and responsible professional engagement.', 'product', 'lg:col-span-2'],
                    ['Business associates', 'Creating strategic partnerships that support sustainable growth and market expansion.', 'partnership', 'lg:col-span-2'],
                ] as [$title, $desc, $type, $span])
                    <li class="flex flex-col rounded-2xl bg-white border border-line p-6 {{ $span }}">
                        <h3 class="text-h3">{{ $title }}</h3>
                        <p class="mt-3 flex-1 text-ink-2">{{ $desc }}</p>
                        <a href="{{ route('contact', ['type' => $type]) }}" class="text-link mt-4 self-start text-green">Start a conversation</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta title="Looking for Sanovex medicines in your area?" text="Contact us about distribution and supply in your region." />
</x-layout>
