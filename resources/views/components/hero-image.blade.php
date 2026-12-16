{{-- Full-bleed hero photo: public/images/site/{name}.webp, with a smaller file in site/thumb for phones. --}}
@props(['name', 'position' => 'center', 'mobile' => null, 'lazy' => false])
<img {{ $attributes->merge(["class" => "hero__img"]) }} src="{{ asset("images/site/$name.webp") }}" srcset="{{ asset("images/site/thumb/$name.webp") }} 900w, {{ asset("images/site/$name.webp") }} 1800w" sizes="100vw" alt="" @if ($lazy) loading="lazy" @else fetchpriority="high" @endif style="--pos: {{ $position }}; --pos-m: {{ $mobile ?? $position }}">
