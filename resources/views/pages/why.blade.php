<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" kicker="Why choose Sanovex Biologicals?" title="The Sanovex advantage."
        lede="Choosing a pharmaceutical company is about confidence, quality and long-term commitment." />

    <section class="section">
        <div class="wrap">
            <dl class="grid gap-x-16 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Experienced leadership and team', 'Our team brings more than a decade of collective experience in pharmaceutical trade, distribution and institutional supplies.'],
                    ['Quality-focused approach', 'We place product quality and applicable regulatory standards at the centre of our business philosophy.'],
                    ['Growing pharmaceutical portfolio', 'We are committed to building and expanding our own portfolio of pharmaceutical brands.'],
                    ['Market understanding', 'Our experience provides valuable insights into market requirements, business relationships and customer expectations.'],
                    ['Professional integrity', 'We believe in ethical business practices, responsible operations and transparent communication.'],
                    ['Long-term vision', 'Our ambition is to grow into a recognised pharmaceutical company with an expanding product portfolio and wider market presence.'],
                ] as [$term, $desc])
                    <div class="border-t-2 border-ink pt-6" data-reveal>
                        <dt class="text-h3 font-bold">{{ $term }}</dt>
                        <dd class="mt-3 text-ink-2">{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-cta />
</x-layout>
