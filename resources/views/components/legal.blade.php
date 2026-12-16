@props(['seo', 'title', 'updated' => '13 December 2026'])
<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" :title="$title" />
    <section class="pt-8 pb-16 md:pb-20">
        <div class="wrap">
            <div class="copy max-w-[44rem]">
                <p class="text-sm">Last updated {{ $updated }}</p>
                {{ $slot }}
            </div>
        </div>
    </section>
</x-layout>
