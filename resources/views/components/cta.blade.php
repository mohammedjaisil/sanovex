@props(['title' => "Let's build a healthier tomorrow together.", 'text' => 'Product information, distribution, institutional partnerships or careers: our team is ready to talk.'])
<section class="bg-mist">
    <div class="wrap section">
        <div class="flex flex-col gap-7 rounded-[1.25rem] bg-aqua p-6 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <h2 class="text-h2">{{ $title }}</h2>
                <p class="mt-3 text-ink-2">{{ $text }}</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-3">
                @if ($slot->isEmpty())
                    <a href="{{ route('contact') }}" class="btn btn-primary">Contact our team</a>
                    <a href="{{ route('business') }}" class="btn btn-light">Partner with us</a>
                @else
                    {{ $slot }}
                @endif
            </div>
        </div>
    </div>
</section>
