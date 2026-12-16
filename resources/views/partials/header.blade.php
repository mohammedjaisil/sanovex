@php
    $c = config('site.contact');
    $segs = collect(config('site.segments'))->map(fn ($s, $k) => [route('segment', $k), $s['name']])->values()->all();
    $nav = [
        ['home', 'Home', []],
        ['about', 'About us', [[route('about'), 'Who we are'], [route('why'), 'Why Sanovex'], [route('quality'), 'Quality assurance'], [route('careers'), 'Careers']]],
        ['products', 'Products', [...$segs, [route('products'), 'All products']]],
        ['market', 'Market presence', []],
        ['business', 'Partner with us', []],
        ['contact', 'Contact', []],
    ];
    $within = ['about' => ['about', 'why', 'quality', 'careers'], 'products' => ['products', 'segment']];
@endphp
<div class="on-dark hidden bg-navy text-sm text-white md:block">
    <div class="wrap flex min-h-10 flex-wrap items-center justify-between gap-x-6">
        <p class="flex gap-6"><a href="tel:{{ $c['phone_raw'] }}" class="hover:underline">{{ $c['phone'] }}</a><a href="mailto:{{ $c['email'] }}" class="hover:underline">{{ $c['email'] }}</a></p>
        <p>Monday to Saturday, {{ $c['hours'] }}</p>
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
        <button type="button" class="inline-grid size-12 shrink-0 place-items-center rounded-full bg-navy text-white lg:hidden" data-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
            <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
    </div>
</header>

<div id="mobile-menu" class="mobile-menu" data-menu role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="flex items-center justify-between">
        <x-logo />
        <button type="button" class="inline-grid size-12 place-items-center rounded-full bg-navy text-white" data-menu-close aria-label="Close menu">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3 3 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
    </div>
    <nav aria-label="Mobile" class="mt-5">
        <ul class="divide-y divide-line border-y border-line">
            @foreach ([['home', 'Home'], ['about', 'About us'], ['products', 'Products'], ['quality', 'Quality assurance'], ['market', 'Market presence'], ['why', 'Why Sanovex'], ['business', 'Partner with us'], ['careers', 'Careers'], ['contact', 'Contact']] as [$route, $label])
                <li><a href="{{ route($route) }}" class="block py-3 text-lg font-medium text-navy" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>
    <a href="{{ route('contact', ['type' => 'quote']) }}#enquiry-form" class="btn btn-primary mt-6" data-menu-link>Get a quote</a>
    <div class="mt-4 grid">
        <a href="tel:{{ $c['phone_raw'] }}" class="text-link">{{ $c['phone'] }}</a>
        <a href="mailto:{{ $c['email'] }}" class="text-link">{{ $c['email'] }}</a>
    </div>
</div>
