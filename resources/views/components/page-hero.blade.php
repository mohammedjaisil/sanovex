{{--
    Page openings without a photo banner. Variants:
    split  = title left, introduction right      center = centred title
    navy   = solid navy panel                    tint   = tinted panel, optional aside, slot below
    plain  = title only
--}}
@props(['title', 'lede' => null, 'seo' => null, 'variant' => 'plain', 'aside' => null])
@if ($variant === 'split')
    <section class="border-b border-line">
        <div class="wrap pt-7 pb-10 md:pb-14">
            <x-breadcrumb :seo="$seo" class="text-ink-3" />
            <div class="mt-7 grid gap-5 lg:grid-cols-2 lg:items-end lg:gap-16">
                <h1 class="text-h1 text-navy">{{ $title }}</h1>
                <p class="border-brand text-ink-2 md:text-lg lg:border-l-4 lg:pl-8">{{ $lede }}</p>
            </div>
        </div>
    </section>
@elseif ($variant === 'center')
    <section class="wrap pt-7 text-center">
        <x-breadcrumb :seo="$seo" class="text-left text-ink-3" />
        <h1 class="mx-auto mt-10 max-w-3xl text-h1 text-navy md:mt-12">{{ $title }}</h1>
        <p class="mx-auto mt-5 max-w-3xl text-ink-2 md:text-lg">{{ $lede }}</p>
        <span class="mx-auto mt-8 block h-1 w-16 rounded-full bg-brand" aria-hidden="true"></span>
    </section>
@elseif ($variant === 'navy')
    <section class="panel on-dark mt-3 bg-navy text-white">
        <div class="wrap py-8 md:py-12">
            <x-breadcrumb :seo="$seo" class="text-white/90" />
            <h1 class="mt-7 max-w-3xl text-h1">{{ $title }}</h1>
            <p class="mt-4 max-w-2xl text-white/95 md:text-lg">{{ $lede }}</p>
        </div>
    </section>
@elseif ($variant === 'tint')
    <section class="panel mt-3 bg-tint">
        <div class="wrap py-8 md:py-12">
            <x-breadcrumb :seo="$seo" class="text-ink-2" />
            <div class="mt-7 grid items-center gap-8 {{ $aside ? 'lg:grid-cols-2' : '' }}">
                <div>
                    <h1 class="max-w-3xl text-h1 text-navy">{{ $title }}</h1>
                    <p class="mt-4 max-w-3xl text-ink-2 md:text-lg">{{ $lede }}</p>
                </div>
                {{ $aside }}
            </div>
            {{ $slot }}
        </div>
    </section>
@else
    <section class="wrap pt-7">
        <x-breadcrumb :seo="$seo" class="text-ink-3" />
        <h1 class="mt-7 max-w-3xl text-h1 text-navy">{{ $title }}</h1>
        @if ($lede)<p class="mt-3 max-w-2xl text-ink-2 md:text-lg">{{ $lede }}</p>@endif
        {{ $slot }}
    </section>
@endif
