@props(['inverse' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg width="32" height="32" viewBox="0 0 40 40" aria-hidden="true" class="shrink-0">
        <g transform="rotate(-38 20 20)">
            <path d="M20 11h-9a9 9 0 0 0 0 18h9z" fill="{{ $inverse ? '#a9dcd5' : '#36807a' }}"/>
            <path d="M21.5 11h7.5a9 9 0 0 1 0 18h-7.5z" fill="{{ $inverse ? '#ffffff' : '#173f3a' }}"/>
        </g>
    </svg>
    <span class="leading-none">
        <span class="block font-display text-[1.4rem] {{ $inverse ? 'text-white' : 'text-ink' }}">Sanovex</span>
        <span class="mt-1 block text-[0.64rem] font-medium tracking-[0.22em] {{ $inverse ? 'text-white/85' : 'text-ink-3' }}">BIOLOGICALS</span>
    </span>
</span>
