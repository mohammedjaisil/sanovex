@php $c = config('site.contact'); @endphp
<footer class="on-dark bg-teal text-white">
    <div class="wrap pt-14 pb-8">
        <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-[2.1fr_1fr_1.3fr_1fr]">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-logo inverse />
                <address class="mt-7 grid max-w-sm gap-1 not-italic">
                    <span>{{ $c['address']['street'] }}, {{ $c['address']['locality'] }}, {{ $c['address']['region'] }} {{ $c['address']['postal_code'] }}, India</span>
                    <a href="tel:{{ $c['phone_raw'] }}" class="mt-2 py-1 hover:underline">{{ $c['phone'] }}</a>
                    <a href="mailto:{{ $c['email'] }}" class="py-1 hover:underline">{{ $c['email'] }}</a>
                    <span class="py-1">Monday to Saturday, {{ $c['hours'] }}</span>
                </address>
            </div>
            @foreach ([
                'Quick links' => collect(config('site.footer_links'))->map(fn ($l) => [route($l['route']), $l['label']])->all(),
                'Products' => collect(config('site.segments'))->map(fn ($s, $k) => [route('segment', $k), $s['name']])->values()->all(),
                'Legal' => [[route('privacy'), 'Privacy policy'], [route('disclaimer'), 'Disclaimer'], [route('terms'), 'Terms & conditions'], [route('sitemap'), 'Sitemap']],
            ] as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h2 class="font-sans text-base font-semibold tracking-normal">{{ $heading }}</h2>
                    <ul class="mt-3">
                        @foreach ($links as [$href, $label])<li><a href="{{ $href }}" class="block py-1 text-[0.95rem] hover:underline">{{ $label }}</a></li>@endforeach
                    </ul>
                </nav>
            @endforeach
        </div>
        <div class="mt-12 grid gap-4 border-t border-white/30 pt-6 text-sm lg:grid-cols-2 lg:gap-12">
            <p>Copyright © {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</p>
            <p>Information on this website is for general reference and is not a substitute for professional medical advice. Medicines should be used only under the guidance of a qualified healthcare professional.</p>
        </div>
    </div>
</footer>
