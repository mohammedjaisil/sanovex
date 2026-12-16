@props(['seo'])
@if ($seo && count($seo->breadcrumbs) > 1)
    <nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-sm']) }}>
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
            @foreach ($seo->breadcrumbs as $crumb)
                <li class="flex items-center gap-2">
                    @if (! $loop->last)
                        <a href="{{ url(parse_url($crumb['url'], PHP_URL_PATH) ?: '/') }}" class="hover:underline">{{ $crumb['name'] }}</a><span aria-hidden="true">/</span>
                    @else
                        <span aria-current="page">{{ $crumb['name'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
