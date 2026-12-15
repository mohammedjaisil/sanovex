{{--
    Photography slot. Drop a real photo at public/images/site/{name}.webp|jpg|png and it is used automatically.
    Until then a designed brand panel stands in, carrying a short statement so the layout never looks empty.
--}}
@props(['name', 'alt' => '', 'icon' => 'general-healthcare', 'label' => null, 'statement' => null, 'eager' => false])
@php
    $defaults = [
        "home-welcome" => ["Our people", "Experienced professionals with a shared commitment to patient care."],
        "about" => ["Our team", "Built by people who know Indian healthcare from the field up."],
        "quality" => ["Our standard", "Every brand sourced, checked and supplied with care."],
        "market" => ["Our reach", "Growing partnerships with distributors and healthcare providers."],
        "business" => ["Partnerships", "Long-term relationships built on trust and transparency."],
        "careers" => ["Careers", "A workplace where people grow with the company."],
        "contact" => ["Talk to us", "Product, partnership and career enquiries, all in one place."],
    ];
    $label ??= $defaults[$name][0] ?? null;
    $statement ??= $defaults[$name][1] ?? null;
    $src = null;
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        if (is_file(public_path("images/site/$name.$ext"))) { $src = asset("images/site/$name.$ext").'?v='.filemtime(public_path("images/site/$name.$ext")); break; }
    }
@endphp
@if ($src)
    <figure {{ $attributes->merge(['class' => 'photo']) }}>
        <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if ($eager) fetchpriority="high" @endif>
    </figure>
@else
    <figure {{ $attributes->merge(['class' => 'photo photo--placeholder on-ink']) }}>
        <span class="photo__icon"><x-icon :name="$icon" :size="30" /></span>
        @if ($statement)
            <figcaption class="photo__statement">
                @if ($label)<span class="kicker block">{{ $label }}</span>@endif
                <span class="font-display mt-3 block">{{ $statement }}</span>
            </figcaption>
        @endif
        <svg class="photo__mark" viewBox="0 0 40 40" aria-hidden="true"><g transform="rotate(-38 20 20)"><path d="M20 11h-9a9 9 0 0 0 0 18h9z"/><path d="M21.5 11h7.5a9 9 0 0 1 0 18h-7.5z"/></g></svg>
    </figure>
@endif
