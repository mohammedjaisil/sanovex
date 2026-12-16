@php($careersEmail = config('site.contact.careers_email'))
<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" variant="tint" title="Be part of our growing pharmaceutical journey."
        lede="At Sanovex Biologicals, we believe that our people are the foundation of our growth. We value dedication, professional integrity, enthusiasm and a willingness to learn.">
        <x-slot:aside><img src="{{ asset('images/site/thumb/careers.webp') }}" alt="Two colleagues working together at a laptop" width="1000" height="667" class="aspect-[16/10] w-full rounded-2xl object-cover"></x-slot:aside>
    </x-page-hero>

    <section class="section">
        <div class="wrap grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="text-lg text-ink-2">As an emerging pharmaceutical organisation, we offer opportunities for motivated individuals to contribute to our journey while developing their professional capabilities.</p>
                <div class="mt-10 rounded-2xl bg-navy p-8 text-white on-dark md:p-10">
                    <h2 class="text-h3">Interested in joining our team?</h2>
                    <p class="mt-3 text-white/95">Send your updated CV and tell us which role interests you.</p>
                    <a href="mailto:{{ $careersEmail }}?subject={{ rawurlencode('Job application: [role]') }}" class="btn btn-light mt-7">Email your CV</a>
                    <p class="mt-4 text-sm text-white/95">{{ $careersEmail }}</p>
                </div>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <h2 class="text-h2">Career opportunities</h2>
                <ul class="mt-8 border-t border-line">
                    @foreach (config('site.careers') as $role)
                        <li class="border-b border-line">
                            <a href="mailto:{{ $careersEmail }}?subject={{ rawurlencode('Job application: '.$role) }}" class="group flex items-center justify-between gap-6 py-5 text-lg font-medium hover:underline">
                                {{ ucfirst($role) }}
                                <span class="text-sm font-medium text-ink-3 shrink-0">Apply by email</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-ink-2">We welcome talented and passionate individuals who share our vision of advancing healthcare.</p>
            </div>
        </div>
    </section>
</x-layout>
