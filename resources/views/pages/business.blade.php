<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" variant="tint" title="Together, let's advance healthcare."
        lede="We believe that sustainable growth comes through meaningful partnerships. Sanovex Biologicals welcomes business associations with distributors, stockists, pharmacies, hospitals, healthcare institutions and other organisations interested in long-term professional relationships.">
            <div class="mt-9">
            <h2 id="partners-heading" class="sr-only">Partnership opportunities</h2>
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ([
                    ['For distributors & stockists', 'We invite pharmaceutical distributors and stockists to associate with our growing range of medicine brands.', 'distributor', 'Enquire about distribution'],
                    ['For institutional partners', 'We welcome enquiries from hospitals, healthcare institutions and other organisations seeking pharmaceutical business partnerships.', 'institutional', 'Make an institutional enquiry'],
                    ['For business associates', 'We are open to exploring strategic business opportunities that support mutual growth and strengthen our presence in the pharmaceutical industry.', 'partnership', 'Propose a partnership'],
                ] as [$title, $desc, $type, $cta])
                    <article class="flex flex-col rounded-2xl p-8 md:p-10 border border-line bg-white">
                        <h3 class="text-h3">{{ $title }}</h3>
                        <p class="mt-4 flex-1 text-ink-2">{{ $desc }}</p>
                        <a href="{{ route('contact', ['type' => $type]) }}" class="btn mt-8 self-start btn-primary">{{ $cta }}</a>
                    </article>
                @endforeach
            </div>
            </div>
    </x-page-hero>
    <div class="h-12 md:h-16"></div>

    <x-cta title="Interested in partnering with us?" text="Connect with our business development team.">
        <a href="{{ route('contact', ['type' => 'partnership']) }}" class="btn btn-light">Contact business development</a>
        <a href="tel:{{ config('site.contact.phone_raw') }}" class="btn btn-on-dark">Call {{ config('site.contact.phone') }}</a>
    </x-cta>
</x-layout>
