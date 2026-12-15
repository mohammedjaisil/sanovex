<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" photo="business" icon="handshake" kicker="Grow with Sanovex" title="Together, let's advance healthcare."
        lede="We believe that sustainable growth comes through meaningful partnerships. Sanovex Biologicals welcomes business associations with distributors, stockists, pharmacies, hospitals, healthcare institutions and other organisations interested in long-term professional relationships.">
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('contact', ['type' => 'distributor']) }}" class="btn btn-primary">Enquire about distribution</a>
            <a href="{{ route('products') }}" class="btn btn-ghost">View our brands</a>
        </div>
    </x-page-hero>

    <section class="section" aria-labelledby="partners-heading">
        <div class="wrap">
            <h2 id="partners-heading" class="sr-only">Partnership opportunities</h2>
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ([
                    ['For distributors & stockists', 'We invite pharmaceutical distributors and stockists to associate with our growing range of medicine brands.', 'distributor', 'Enquire about distribution'],
                    ['For institutional partners', 'We welcome enquiries from hospitals, healthcare institutions and other organisations seeking pharmaceutical business partnerships.', 'institutional', 'Make an institutional enquiry'],
                    ['For business associates', 'We are open to exploring strategic business opportunities that support mutual growth and strengthen our presence in the pharmaceutical industry.', 'partnership', 'Propose a partnership'],
                ] as $i => [$title, $desc, $type, $cta])
                    <article data-reveal class="flex flex-col rounded p-8 md:p-10 {{ $i === 0 ? 'bg-teal text-white on-ink' : 'bg-white ring-1 ring-ink/10' }}">
                        <h3 class="text-h3">{{ $title }}</h3>
                        <p class="mt-4 flex-1 {{ $i === 0 ? 'text-white/80' : 'text-ink-2' }}">{{ $desc }}</p>
                        <a href="{{ route('contact', ['type' => $type]) }}" class="btn mt-8 self-start {{ $i === 0 ? 'btn-light' : 'btn-ghost' }}">{{ $cta }}</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta title="Interested in partnering with us?" text="Connect with our business development team.">
        <a href="{{ route('contact', ['type' => 'partnership']) }}" class="btn btn-light">Contact business development</a>
        <a href="tel:{{ config('site.contact.phone_raw') }}" class="btn btn-on-ink">Call {{ config('site.contact.phone') }}</a>
    </x-cta>
</x-layout>
