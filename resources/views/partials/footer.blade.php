@php $c = config('site.contact'); @endphp
<footer class="on-dark bg-navy text-white">
    <div class="wrap pt-14 pb-8">
        <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-[1.7fr_1fr_1.2fr_1.5fr]">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-logo inverse />
                <p class="mt-6 max-w-xs text-white/85">{{ config('site.tagline') }} An emerging pharmaceutical company committed to quality medicines and better healthcare.</p>
            </div>
            @foreach ([
                'Quick links' => collect(config('site.footer_links'))->map(fn ($l) => [route($l['route']), $l['label']])->all(),
                'Our products' => collect(config('site.segments'))->map(fn ($s, $k) => [route('segment', $k), $s['name']])->values()->all(),
            ] as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h2 class="text-base tracking-normal">{{ $heading }}</h2>
                    <ul class="mt-3">
                        @foreach ($links as [$href, $label])<li><a href="{{ $href }}" class="block py-1 text-[0.95rem] text-white/85 hover:text-white hover:underline">{{ $label }}</a></li>@endforeach
                    </ul>
                </nav>
            @endforeach
            <div>
                <h2 class="text-base tracking-normal">Contact</h2>
                <address class="mt-3 grid gap-1 text-[0.95rem] text-white/85 not-italic">
                    <span class="py-1">{{ $c['address']['street'] }}, {{ $c['address']['locality'] }}, {{ $c['address']['region'] }} {{ $c['address']['postal_code'] }}, India</span>
                    <a href="tel:{{ $c['phone_raw'] }}" class="py-1 hover:text-white hover:underline">{{ $c['phone'] }}</a>
                    <a href="mailto:{{ $c['email'] }}" class="py-1 hover:text-white hover:underline">{{ $c['email'] }}</a>
                </address>
            </div>
        </div>
        <p class="mt-10 border-t border-white/25 pt-6 text-sm text-white/85">Information on this website is for general reference and is not a substitute for professional medical advice. Medicines should be used only under the guidance of a qualified healthcare professional.</p>
        <div class="mt-5 flex flex-wrap justify-between gap-x-8 gap-y-3 text-sm text-white/85">
            <p>Copyright © {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-2">
                @foreach ([['privacy', 'Privacy policy'], ['disclaimer', 'Disclaimer'], ['terms', 'Terms & conditions'], ['sitemap', 'Sitemap']] as [$route, $label])<li><a href="{{ route($route) }}" class="hover:text-white hover:underline">{{ $label }}</a></li>@endforeach
            </ul>
        </div>
    </div>
</footer>
