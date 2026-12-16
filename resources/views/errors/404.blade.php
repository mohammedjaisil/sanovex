@php($seo = \App\Support\Seo::make('Page not found', 'The page you were looking for could not be found.')->noindex())
<x-layout :seo="$seo">
    <x-page-hero kicker="Error 404" title="We can't find that page." lede="The link may be out of date, or the address mistyped. Try one of these instead.">
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn btn-light">Go to the home page</a>
            <a href="{{ route('products') }}" class="btn btn-on-dark">Browse products</a>
            <a href="{{ route('contact') }}" class="btn btn-on-dark">Contact us</a>
        </div>
    </x-page-hero>
</x-layout>
