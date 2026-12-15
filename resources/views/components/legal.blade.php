@props(['seo', 'title', 'updated' => '13 December 2026'])
<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" :title="$title" />
    <section class="section !pt-14">
        <div class="wrap">
            <div class="prose-sx max-w-[42rem] text-[1.075rem]">
                <p class="!text-ink-3 text-sm">Last updated {{ $updated }}</p>
                {{ $slot }}
            </div>
        </div>
    </section>
</x-layout>
