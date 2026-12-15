@php $c = config('site.contact'); @endphp
<div class="utility-bar hidden md:block">
    <div class="wrap flex h-9 items-center justify-between gap-6">
        <p>Quality pharmaceutical brands, marketed from Bengaluru</p>
        <ul class="flex items-center gap-6">
            <li><a href="tel:{{ $c['phone_raw'] }}">{{ $c['phone'] }}</a></li>
            <li><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></li>
            <li><a href="{{ route('careers') }}">Careers</a></li>
        </ul>
    </div>
</div>
<header class="site-header" data-header @if (request()->routeIs('home')) data-dark @endif>
    <div class="wrap flex h-[4.75rem] items-center justify-between gap-6">
        <a href="{{ route('home') }}" aria-label="{{ config('site.name') }} home" class="rounded">
            <x-logo />
        </a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center gap-8">
                @foreach (config('site.nav') as $item)
                    @continue($item['route'] === 'careers')
                    @php $active = request()->routeIs($item['route']) || ($item['route'] === 'products' && request()->routeIs('segment')); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}" class="nav-link" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('contact') }}" class="btn btn-primary hidden sm:inline-flex !min-h-[2.75rem] !py-2.5">Contact us</a>
            <button type="button" class="lg:hidden inline-grid size-11 place-items-center rounded border border-line" data-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</header>

<div id="mobile-menu" class="mobile-menu on-ink lg:hidden" data-menu aria-hidden="true" role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="flex h-[3.5rem] items-center justify-between">
        <x-logo inverse />
        <button type="button" class="inline-grid size-11 place-items-center rounded border border-white/30" data-menu-close aria-label="Close menu">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3 3 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
    </div>
    <nav aria-label="Mobile" class="mt-8 flex-1 overflow-y-auto">
        <ul class="divide-y divide-white/10 border-y border-white/10">
            @foreach (array_merge([['route' => 'home', 'label' => 'Home']], config('site.nav'), [['route' => 'why', 'label' => 'Why Sanovex'], ['route' => 'contact', 'label' => 'Contact us']]) as $item)
                <li>
                    <a href="{{ route($item['route']) }}" class="font-display block py-3.5 text-[1.75rem] {{ request()->routeIs($item['route']) ? 'text-glow' : 'text-white' }}" @if (request()->routeIs($item['route'])) aria-current="page" @endif>{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    <div class="mt-8 grid gap-1 text-white/75">
        <a href="mailto:{{ $c['email'] }}" class="hover:text-white">{{ $c['email'] }}</a>
        <a href="tel:{{ $c['phone_raw'] }}" class="hover:text-white">{{ $c['phone'] }}</a>
    </div>
</div>
