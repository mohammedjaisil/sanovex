@php($careersEmail = config('site.contact.careers_email'))
<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" photo="careers" icon="growth" kicker="Build your career with Sanovex" title="Be part of our growing pharmaceutical journey."
        lede="At Sanovex Biologicals, we believe that our people are the foundation of our growth. We value dedication, professional integrity, enthusiasm and a willingness to learn." />

    <section class="section">
        <div class="wrap grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="text-lede text-ink-2">As an emerging pharmaceutical organisation, we offer opportunities for motivated individuals to contribute to our journey while developing their professional capabilities.</p>
                <div class="mt-10 rounded bg-brand p-8 text-white on-ink md:p-10">
                    <h2 class="text-h3">Interested in joining our team?</h2>
                    <p class="mt-3 text-white/75">Send your updated CV and tell us which role interests you.</p>
                    <a href="mailto:{{ $careersEmail }}?subject={{ rawurlencode('Job application: [role]') }}" class="btn btn-light mt-7">Email your CV</a>
                    <p class="mt-4 text-sm text-white/60">{{ $careersEmail }}</p>
                </div>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <h2 class="text-h2">Career opportunities</h2>
                <ul class="mt-8 border-t border-ink/15">
                    @foreach (config('site.careers') as $role)
                        <li class="border-b border-ink/15">
                            <a href="mailto:{{ $careersEmail }}?subject={{ rawurlencode('Job application: '.$role) }}" class="group flex items-center justify-between gap-6 py-5 text-lg font-semibold transition-colors hover:text-teal">
                                {{ ucfirst($role) }}
                                <span class="text-sm font-medium text-ink-3 opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100">Apply by email</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-ink-2">We welcome talented and passionate individuals who share our vision of advancing healthcare.</p>
            </div>
        </div>
    </section>
</x-layout>
