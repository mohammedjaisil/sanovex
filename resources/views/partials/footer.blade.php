@php $c = config('site.contact'); @endphp
<footer class="on-ink bg-brand text-white">
    <div class="wrap pt-20 pb-10">
        <div class="grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-logo inverse />
                <p class="font-display mt-8 max-w-sm text-[1.9rem] leading-tight">{{ config('site.tagline') }}</p>
                <p class="mt-4 max-w-sm text-white/70">An emerging pharmaceutical company committed to quality medicines, trusted pharmaceutical brands and better healthcare.</p>
            </div>

            <nav aria-label="Footer" class="lg:col-span-3">
                <h2 class="font-sans text-sm font-semibold text-glow">Quick links</h2>
                <ul class="mt-5 grid grid-cols-2 gap-x-6 gap-y-2.5 lg:grid-cols-1">
                    @foreach (config('site.footer_links') as $link)
                        <li><a href="{{ route($link['route']) }}" class="text-white/85 transition-colors hover:text-white hover:underline underline-offset-4">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-4">
                <h2 class="font-sans text-sm font-semibold text-glow">Contact</h2>
                <address class="mt-5 grid gap-3 not-italic text-white/85">
                    <a href="mailto:{{ $c['email'] }}" class="hover:text-white hover:underline underline-offset-4">{{ $c['email'] }}</a>
                    <a href="tel:{{ $c['phone_raw'] }}" class="hover:text-white hover:underline underline-offset-4">{{ $c['phone'] }}</a>
                    <span class="text-white/70">{{ $c['address']['street'] }},<br>{{ $c['address']['locality'] }}, {{ $c['address']['region'] }} {{ $c['address']['postal_code'] }}, India</span>
                    <span class="text-white/70">Monday to Saturday, {{ $c['hours'] }}</span>
                </address>
            </div>
        </div>

        <p class="mt-16 max-w-3xl border-t border-white/10 pt-8 text-sm text-white/55">
            Information on this website is for general reference and is not a substitute for professional medical advice. Medicines should be used only under the guidance of a qualified healthcare professional.
        </p>

        <div class="mt-6 flex flex-col gap-4 text-sm text-white/55 md:flex-row md:items-center md:justify-between">
            <p>Copyright © <span data-year>{{ date('Y') }}</span> {{ config('site.name') }}. All rights reserved.</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-2">
                <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy policy</a></li>
                <li><a href="{{ route('disclaimer') }}" class="hover:text-white">Disclaimer</a></li>
                <li><a href="{{ route('terms') }}" class="hover:text-white">Terms & conditions</a></li>
                <li><a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a></li>
            </ul>
        </div>
    </div>
</footer>
