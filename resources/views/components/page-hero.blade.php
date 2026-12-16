@props(['kicker' => null, 'title', 'lede' => null, 'seo' => null, 'photo' => null, 'position' => 'center'])
<section class="hero hero--page on-dark">
    @if ($photo)<x-hero-image :name="$photo" :position="$position" />@endif
    @include('partials.header')
    <div class="wrap mt-auto pt-12 pb-12 md:pb-14">
        @if ($kicker)<p class="pill">{{ $kicker }}</p>@endif
        <h1 class="mt-4 max-w-3xl text-h1">{{ $title }}</h1>
        @if ($lede)<p class="mt-4 max-w-2xl text-white/90 md:text-lg">{{ $lede }}</p>@endif
        {{ $slot }}
        @if ($seo && count($seo->breadcrumbs) > 1)
            <nav aria-label="Breadcrumb" class="mt-7 text-sm text-white/85">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    @foreach ($seo->breadcrumbs as $crumb)
                        <li class="flex items-center gap-2">
                            @if (! $loop->last)
                                <a href="{{ url(parse_url($crumb['url'], PHP_URL_PATH) ?: '/') }}" class="underline-offset-4 hover:underline">{{ $crumb['name'] }}</a><span aria-hidden="true">/</span>
                            @else
                                <span aria-current="page">{{ $crumb['name'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
</section>
