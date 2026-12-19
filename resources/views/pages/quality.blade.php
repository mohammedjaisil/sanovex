<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" variant="center" title="Building confidence through quality."
        lede="Quality is fundamental to everything we do at Sanovex Biologicals. We recognise the responsibility associated with pharmaceutical products and the importance of maintaining appropriate quality standards throughout the product lifecycle." />

    <section class="section" aria-labelledby="approach-heading">
        <div class="wrap grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <h2 id="approach-heading" class="text-h2">Our quality-focused approach emphasises</h2>
            </div>
            <div class="lg:col-span-7 lg:col-start-6">
                <ul class="border-t border-line">
                    @foreach ([
                        ['Regulatory compliance', 'Compliance with applicable pharmaceutical regulations.'],
                        ['Formulation consistency', 'Quality and consistency of pharmaceutical formulations.'],
                        ['Manufacturing & quality control', 'Appropriate manufacturing and quality-control standards.'],
                        ['Safety & traceability', 'Product safety, traceability and documentation.'],
                        ['Storage & handling', 'Proper storage and handling requirements.'],
                        ['Packaging accuracy', 'Packaging and product information accuracy.'],
                        ['Continuous improvement', 'Continuous monitoring and improvement of quality practices.'],
                    ] as [$title, $desc])
                        <li class="grid gap-2 border-b border-line py-6 sm:grid-cols-[minmax(0,15rem)_1fr] sm:gap-8">
                            <h3 class="flex items-start gap-3 font-semibold">
                                <svg class="mt-1 shrink-0 text-green" width="18" height="18" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="9" fill="currentColor" fill-opacity=".12"/><path d="m6 10.5 2.6 2.5L14 7.5" stroke="currentColor" stroke-width="1.9" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ $title }}
                            </h3>
                            <p class="text-ink-2">{{ $desc }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-lg text-ink">We are committed to ensuring that products marketed under our brands meet applicable regulatory and quality requirements.</p>
            </div>
        </div>
    </section>

    <section class="section on-dark bg-navy text-white" aria-labelledby="qphil-heading">
        <div class="wrap grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <h2 id="qphil-heading" class="text-h3">Our quality philosophy</h2>
                <p class="mt-4 text-h2 font-semibold">Quality. Trust. Responsibility.</p>
            </div>
            <div class="text-lg grid gap-5 lg:col-span-5 lg:col-start-8 lg:self-end">
                <p>We believe that quality is not limited to the final product. It is reflected in every process, decision and responsibility associated with pharmaceutical business.</p>
                <p>Our objective is to build confidence among healthcare professionals, distributors, business partners and consumers through responsible practices and a consistent commitment to quality.</p>
            </div>
        </div>
    </section>

    <x-cta title="Questions about our quality standards?" text="Our team can share information on any of our brands." />
</x-layout>
