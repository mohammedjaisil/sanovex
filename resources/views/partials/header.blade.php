@php
    $c = config('site.contact');
    $segs = collect(config('site.segments'))->map(fn ($s, $k) => [route('segment', $k), $s['name']])->values()->all();
    $nav = [
        ['home', 'Home', []],
        ['about', 'About us', [[route('about'), 'Who we are'], [route('quality'), 'Quality assurance'], [route('careers'), 'Careers']]],
        ['products', 'Products', [...$segs, [route('products'), 'All products']]],
        ['market', 'Market presence', []],
        ['business', 'Partner with us', []],
        ['contact', 'Contact', []],
    ];
    $within = ['about' => ['about', 'quality', 'careers'], 'products' => ['products', 'segment']];
@endphp
<div class="on-dark hidden bg-navy text-sm text-white md:block">
    <div class="wrap flex min-h-10 items-center gap-6">
        <a href="tel:{{ $c['phone_raw'] }}" class="hover:underline">{{ $c['phone'] }}</a><a href="mailto:{{ $c['email'] }}" class="hover:underline">{{ $c['email'] }}</a>
    </div>
</div>
<header class="site-header">
    <div class="wrap flex min-h-[4.5rem] items-center justify-between gap-5">
        <a href="{{ route('home') }}" class="shrink-0 py-2"><x-logo /></a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center gap-5 xl:gap-8">
                @foreach ($nav as [$route, $label, $children])
                    <li class="nav-item">
                        <a href="{{ route($route) }}" class="nav-link" @if (request()->routeIs(...($within[$route] ?? [$route]))) aria-current="page" @endif>{{ $label }}@if ($children)<svg width="10" height="7" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5 6 6.5l5-5" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"/></svg>@endif</a>
                        @if ($children)
                            <ul class="nav-menu">@foreach ($children as [$href, $text])<li><a href="{{ $href }}">{{ $text }}</a></li>@endforeach</ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <a href="{{ route('contact', ['type' => 'quote']) }}#enquiry-form" class="btn btn-primary hidden shrink-0 lg:inline-flex">Get a quote</a>
        <button type="button" class="burger lg:hidden" data-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<div id="mobile-menu" class="mobile-menu" data-menu role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="mobile-menu__backdrop" data-menu-close></div>
    <div class="mobile-menu__panel">
        <div class="flex items-center justify-between border-b border-line px-5 py-3">
            <x-logo class="!w-36" />
            <button type="button" class="grid size-11 place-items-center rounded-xl border border-line text-navy" data-menu-close aria-label="Close menu">
                <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3.5 3.5l11 11M14.5 3.5l-11 11" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav aria-label="Mobile" class="flex-1 overflow-y-auto px-3 py-4">
            <ul class="grid gap-1">
                @foreach ($nav as [$route, $label, $children])
                    @php $active = request()->routeIs(...($within[$route] ?? [$route])); @endphp
                    <li>
                        @if ($children)
                            <details class="m-group" @if ($active) open @endif>
                                <summary class="m-link" @if ($active) data-active @endif>
                                    {{ $label }}
                                    <svg class="m-chev" width="14" height="14" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5 6 6.5l5-5" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"/></svg>
                                </summary>
                                <ul class="mb-2 ml-4 grid border-l-2 border-tint pl-3">
                                    @foreach ($children as [$href, $text])
                                        <li><a href="{{ $href }}" class="m-sub" @if (url()->current() === $href) aria-current="page" @endif>{{ $text }}</a></li>
                                    @endforeach
                                </ul>
                            </details>
                        @else
                            <a href="{{ route($route) }}" class="m-link" @if ($active) aria-current="page" @endif>
                                {{ $label }}
                                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-line bg-mist p-5">
            <a href="{{ route('contact', ['type' => 'quote']) }}#enquiry-form" class="btn btn-primary w-full">Get a quote</a>
            <div class="mt-4 grid gap-2 text-sm">
                <a href="tel:{{ $c['phone_raw'] }}" class="flex items-center gap-3 rounded-xl bg-white p-3 font-medium text-navy">
                    <span class="grid size-9 place-items-center rounded-full bg-tint text-green"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linejoin="round"/></svg></span>
                    {{ $c['phone'] }}
                </a>
                <a href="mailto:{{ $c['email'] }}" class="flex items-center gap-3 rounded-xl bg-white p-3 font-medium text-navy">
                    <span class="grid size-9 place-items-center rounded-full bg-tint text-green"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="m3.5 6.5 8.5 6 8.5-6" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linejoin="round"/></svg></span>
                    <span class="break-all">{{ $c['email'] }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
