@props(['kicker' => null, 'title', 'lede' => null, 'seo' => null, 'photo' => null, 'icon' => 'general-healthcare', 'aside' => null])
<section class="page-hero">
    <div class="wrap relative pt-10 pb-16 md:pt-12 md:pb-20">
        @if ($seo && count($seo->breadcrumbs) > 1)
            <nav aria-label="Breadcrumb" class="mb-12 text-sm text-ink-3">
                <ol class="flex flex-wrap items-center gap-2">
                    @foreach ($seo->breadcrumbs as $crumb)
                        <li class="flex items-center gap-2">
                            @if (! $loop->last)
                                <a href="{{ url(parse_url($crumb['url'], PHP_URL_PATH) ?: '/') }}" class="underline-offset-4 hover:text-ink hover:underline">{{ $crumb['name'] }}</a>
                                <span aria-hidden="true" class="text-line">/</span>
                            @else
                                <span aria-current="page" class="text-ink-2">{{ $crumb['name'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <div class="grid items-end gap-12 lg:grid-cols-12">
            <div class="hero-rise {{ ($photo || $aside) ? 'lg:col-span-7' : 'lg:col-span-9' }}">
                @if ($kicker)<p class="kicker">{{ $kicker }}</p>@endif
                <h1 class="mt-4 text-h1">{{ $title }}</h1>
                @if ($lede)<p class="lede mt-6 max-w-2xl">{{ $lede }}</p>@endif
                {{ $slot }}
            </div>
            @if ($aside)
                <div class="lg:col-span-5">{{ $aside }}</div>
            @elseif ($photo)
                <div class="lg:col-span-5">
                    <x-photo :name="$photo" :icon="$icon" class="aspect-[4/3] w-full" eager />
                </div>
            @endif
        </div>
    </div>
</section>
