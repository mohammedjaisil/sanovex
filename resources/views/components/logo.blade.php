@props(['inverse' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg width="32" height="32" viewBox="0 0 40 40" aria-hidden="true" class="shrink-0">
        <g transform="rotate(-38 20 20)">
            <path d="M20 11h-9a9 9 0 0 0 0 18h9z" fill="{{ $inverse ? '#9fd8cc' : '#0b6e6e' }}"/>
            <path d="M21.5 11h7.5a9 9 0 0 1 0 18h-7.5z" fill="{{ $inverse ? '#ffffff' : '#0f2530' }}"/>
        </g>
    </svg>
    <span class="leading-none">
        <span class="block text-[1.22rem] font-semibold tracking-[-0.02em] {{ $inverse ? 'text-white' : 'text-ink' }}">Sanovex</span>
        <span class="mt-1 block text-[0.64rem] font-medium tracking-[0.22em] {{ $inverse ? 'text-white/60' : 'text-ink-3' }}">BIOLOGICALS</span>
    </span>
</span>
