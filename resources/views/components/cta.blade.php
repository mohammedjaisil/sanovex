@props(['title' => "Let's build a healthier tomorrow together.", 'text' => 'Product information, distribution, institutional partnerships or careers: our team is ready to talk.'])
<section class="on-ink relative overflow-hidden bg-teal text-white">
    <svg aria-hidden="true" class="pointer-events-none absolute -right-24 top-1/2 h-[150%] -translate-y-1/2 opacity-[0.14]" viewBox="0 0 400 400" fill="none">
        <g transform="rotate(-38 200 200)" stroke="#fff" stroke-width="1">
            @for ($i = 0; $i < 6; $i++)
                <rect x="{{ 40 + $i * 10 }}" y="{{ 120 + $i * 10 }}" width="{{ 320 - $i * 20 }}" height="{{ 160 - $i * 20 }}" rx="{{ 80 - $i * 10 }}"/>
            @endfor
        </g>
    </svg>
    <div class="wrap relative py-20 md:py-24">
        <div class="grid items-end gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="text-h2">{{ $title }}</h2>
                <p class="lede mt-5 max-w-xl">{{ $text }}</p>
            </div>
            <div class="flex flex-wrap gap-3 lg:col-span-5 lg:justify-end">
                @if ($slot->isEmpty())
                    <a href="{{ route('contact') }}" class="btn btn-light">Contact our team</a>
                    <a href="{{ route('business') }}" class="btn btn-on-ink">Partner with us</a>
                @else
                    {{ $slot }}
                @endif
            </div>
        </div>
    </div>
</section>
