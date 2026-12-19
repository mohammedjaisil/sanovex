{{--
    Opening animation, once per browser session: the tablet-shaped "O" rolls in,
    the rest of the logo appears around it, then the screen fades to the page.
    The O path is cut out of the logo's own path, so it lines up exactly.
--}}
@php
    $svg = \Illuminate\Support\Facades\Blade::render('<x-logo />');
    preg_match_all('/ d="([^"]+)"/', $svg, $m);
    [$word, $sub] = $m[1];
    $start = strpos($word, 'M290.9 54.93');
    $end = strpos($word, 'M101.48');
    $tablet = substr($word, $start, $end - $start);
    $letters = substr($word, 0, $start).substr($word, $end);
@endphp
<div id="intro" class="intro" aria-hidden="true">
    <svg class="intro__logo" viewBox="0 0 540 120">
        <path class="intro__letters" fill="#20a68a" d="{{ $letters }}"/>
        <path class="intro__tablet" fill="#20a68a" d="{{ $tablet }}"/>
        <path class="intro__sub" fill="#123b63" d="{{ $sub }}"/>
    </svg>
</div>
<script>
    try {
        if (sessionStorage.getItem('sx-intro')) document.getElementById('intro').remove();
        else sessionStorage.setItem('sx-intro', '1');
    } catch (e) {}
</script>
