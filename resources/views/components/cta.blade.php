@props(['title' => "Let's build a healthier tomorrow together.", 'text' => 'Product information, distribution, institutional partnerships or careers: our team is ready to talk.'])
<section class="panel on-dark my-3 bg-green text-white">
    <div class="wrap flex flex-col gap-7 py-10 md:py-14 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <h2 class="text-h2">{{ $title }}</h2>
            <p class="mt-3">{{ $text }}</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-3">
            @if ($slot->isEmpty())
                <a href="{{ route('contact') }}" class="btn btn-light">Contact our team</a>
                <a href="{{ route('business') }}" class="btn btn-on-dark">Partner with us</a>
            @else
                {{ $slot }}
            @endif
        </div>
    </div>
</section>
