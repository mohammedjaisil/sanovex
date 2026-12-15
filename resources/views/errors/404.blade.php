@php($seo = \App\Support\Seo::make('Page not found', 'The page you were looking for could not be found.')->noindex())
<x-layout :seo="$seo">
    <section class="section">
        <div class="wrap max-w-3xl">
            <p class="kicker">Error 404</p>
            <h1 class="mt-3 text-h1">This page isn't on our shelf.</h1>
            <p class="lede mt-6">The link may be out of date, or the address mistyped. Try one of these instead.</p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary">Go to the home page</a>
                <a href="{{ route('products') }}" class="btn btn-ghost">Browse products</a>
                <a href="{{ route('contact') }}" class="btn btn-ghost">Contact us</a>
            </div>
        </div>
    </section>
</x-layout>
