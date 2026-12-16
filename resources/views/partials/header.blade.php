@php $c = config('site.contact'); @endphp
<header class="wrap flex items-center justify-between gap-6 py-5">
    <a href="{{ route('home') }}" aria-label="{{ config('site.name') }} home"><x-logo inverse /></a>

    <nav aria-label="Primary" class="hidden lg:block">
        <ul class="flex items-center gap-6 xl:gap-8">
            <li><a href="{{ route('home') }}" class="nav-link" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a></li>
            @foreach (config('site.nav') as $item)
                @continue($item['route'] === 'careers')
                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'products' && request()->routeIs('segment')); @endphp
                <li><a href="{{ route($item['route']) }}" class="nav-link" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a></li>
            @endforeach
            <li><a href="{{ route('contact') }}" class="btn btn-on-dark whitespace-nowrap">Contact us</a></li>
        </ul>
    </nav>

    <button type="button" class="inline-grid size-12 place-items-center rounded-[0.65rem] border border-white/80 lg:hidden" data-menu-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
        <svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
</header>

<div id="mobile-menu" class="mobile-menu on-dark" data-menu role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="flex items-center justify-between py-1">
        <x-logo inverse />
        <button type="button" class="inline-grid size-12 place-items-center rounded-[0.65rem] border border-white/80" data-menu-close aria-label="Close menu">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3 3 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
    </div>
    <nav aria-label="Mobile" class="mt-6">
        <ul class="divide-y divide-white/25 border-y border-white/25">
            @foreach (array_merge([['route' => 'home', 'label' => 'Home']], config('site.nav'), [['route' => 'why', 'label' => 'Why Sanovex'], ['route' => 'contact', 'label' => 'Contact us']]) as $item)
                <li><a href="{{ route($item['route']) }}" class="block py-3 text-lg" @if (request()->routeIs($item['route'])) aria-current="page" @endif>{{ $item['label'] }}</a></li>
            @endforeach
        </ul>
    </nav>
    <div class="mt-6 grid">
        <a href="tel:{{ $c['phone_raw'] }}" class="text-link">{{ $c['phone'] }}</a>
        <a href="mailto:{{ $c['email'] }}" class="text-link">{{ $c['email'] }}</a>
    </div>
</div>
