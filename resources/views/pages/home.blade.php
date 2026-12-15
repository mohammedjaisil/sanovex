<x-layout :seo="$seo">
    @php
        $all = collect(\App\Support\Catalog::brands())->values();
        $pillars = [
            ['quality', 'Quality at the core', 'A strong commitment to product quality and applicable pharmaceutical standards.'],
            ['portfolio', 'Growing portfolio', 'Our own brands, expanding across relevant therapeutic segments.'],
            ['experience', 'Industry experience', 'More than a decade of collective pharmaceutical industry experience.'],
            ['excellence', 'Professional excellence', 'Responsible business practices and lasting customer relationships.'],
            ['growth', 'A vision for growth', 'A sustainable organisation with an expanding market presence.'],
        ];
        $routes = [
            ['distributor', 'Distributors & stockists', 'Associate with our growing range of medicine brands.', route('contact', ['type' => 'distributor']), 'Become a partner'],
            ['hospital', 'Hospitals & institutions', 'Enquire about institutional supply partnerships.', route('contact', ['type' => 'institutional']), 'Make an enquiry'],
            ['doctor', 'Healthcare professionals', 'Browse compositions across our seven segments.', route('products'), 'Browse products'],
            ['handshake', 'Careers', 'Grow with an emerging pharmaceutical organisation.', route('careers'), 'See open roles'],
        ];
        $first = $all->first();
        $readout = json_encode($all->map(fn ($b) => [$b['name'], $b['composition'], $b['segment_name'], $b['hue']])->all(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
    @endphp

    {{-- ============ Hero: the lab at night ============ --}}
    <section class="lab on-ink" data-lab aria-labelledby="hero-heading">
        <canvas class="lab__canvas" data-capsule aria-hidden="true"></canvas>
        <div class="lab__grid" aria-hidden="true"></div>

        <div class="wrap lab__inner">
            <div class="lab__copy hero-rise">
                <p class="lab__tag"><span class="lab__pulse" aria-hidden="true"></span>Sanovex Biologicals, Bengaluru</p>
                <h1 id="hero-heading" class="lab__title">Advancing healthcare.<br>Enriching lives.</h1>
                <p class="lab__lede">Building a healthier tomorrow through quality medicines, pharmaceutical expertise and a commitment to better healthcare.</p>
                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ route('products') }}" class="btn btn-light">Explore our products</a>
                    <a href="{{ route('about') }}" class="btn btn-on-ink">About Sanovex</a>
                </div>
            </div>

            {{-- Rotating formulation readout --}}
            <div class="readout" data-readout>
                <p class="readout__label">In the portfolio</p>
                <div class="readout__row">
                    <span class="readout__dot" data-readout-dot style="background: {{ $first['hue'] }}"></span>
                    <p>
                        <span class="readout__name" data-readout-name>{{ $first['name'] }}</span>
                        <span class="readout__comp" data-readout-comp>{{ $first['composition'] }}</span>
                    </p>
                </div>
                <p class="readout__seg" data-readout-seg>{{ $first['segment_name'] }}</p>
                <span class="readout__bar" aria-hidden="true"><span data-readout-bar></span></span>
                <script type="application/json" data-readout-data>{!! $readout !!}</script>
            </div>
        </div>

        <div class="wrap relative">
            <dl class="lab__facts">
                <div><dt>Brands in our portfolio</dt><dd data-count="{{ $brandCount }}">{{ $brandCount }}</dd></div>
                <div><dt>Therapeutic segments</dt><dd data-count="{{ count($segments) }}">{{ count($segments) }}</dd></div>
                <div><dt>Years of collective experience</dt><dd>10+</dd></div>
                <div><dt>Headquarters</dt><dd>Bengaluru</dd></div>
            </dl>
        </div>
    </section>

    {{-- ============ Seven segments: vertical scroll drives a sideways journey ============ --}}
    <section class="segs" data-shelf aria-labelledby="segs-heading">
        <div class="segs__sticky">
            <div class="wrap segs__head">
                <div>
                    <p class="kicker">Key therapeutic areas</p>
                    <h2 id="segs-heading" class="mt-3 text-h2">Quality medicines across seven segments.</h2>
                </div>
                <ol class="segs__progress" aria-hidden="true">
                    @foreach ($segments as $slug => $segment)
                        <li style="--hue: {{ $segment['hue'] }}; --i: {{ $loop->index }}"><span>{{ $segment['name'] }}</span></li>
                    @endforeach
                </ol>
            </div>

            <ul class="segs__track" data-shelf-track>
                @foreach ($segments as $slug => $segment)
                    @php $segBrands = $all->where('segment', $slug)->values(); @endphp
                    <li class="seg-panel" style="--hue: {{ $segment['hue'] }}">
                        <x-still-life :brands="$segBrands->take(3)->all()" :hue="$segment['hue']" class="seg-panel__still" />
                        <div class="seg-panel__body">
                            <p class="seg-panel__meta"><x-icon :name="$slug" :size="20" />{{ count($segment['brands']) }} {{ \Illuminate\Support\Str::plural('brand', count($segment['brands'])) }}</p>
                            <h3 class="seg-panel__title"><a href="{{ route('segment', $slug) }}">{{ $segment['name'] }}</a></h3>
                            <p class="seg-panel__summary">{{ $segment['summary'] }}</p>
                            <ul class="seg-panel__brands">
                                @foreach ($segBrands->take(4) as $b)
                                    <li><strong>{{ $b['name'] }}</strong><span>{{ $b['composition'] }}</span></li>
                                @endforeach
                            </ul>
                            <a href="{{ route('segment', $slug) }}" class="link-arrow mt-auto pt-6">View all {{ count($segment['brands']) }} {{ \Illuminate\Support\Str::plural('brand', count($segment['brands'])) }}</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============ Statement + welcome ============ --}}
    <section class="section" aria-labelledby="statement-heading">
        <div class="wrap">
            <div data-words>
                <h2 id="statement-heading" class="statement">
                    @foreach (explode(' ', 'Quality is not an option. It is our responsibility.') as $word)<span class="word">{{ $word }}</span> @endforeach
                </h2>
            </div>
            <div class="mt-16 grid gap-10 border-t border-line pt-10 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <p class="kicker">Welcome to Sanovex Biologicals</p>
                    <p class="mt-4 text-h3">We believe quality healthcare begins with quality medicines.</p>
                </div>
                <div class="prose-sx lg:col-span-7 lg:col-start-6 lg:columns-2 lg:gap-10 [&>p]:break-inside-avoid">
                    <p>We are an ambitious pharmaceutical company established with a vision to create a strong presence in the Indian pharmaceutical industry through a carefully developed portfolio of branded pharmaceutical formulations.</p>
                    <p>Driven by experienced professionals with more than a decade of collective industry experience, we combine market understanding, professional expertise and a quality-focused approach to build brands that healthcare professionals and partners can trust.</p>
                    <p>Our focus extends beyond individual products. We are building an organisation founded on quality, integrity, innovation and long-term relationships.</p>
                </div>
                <div class="lg:col-span-7 lg:col-start-6"><a href="{{ route('about') }}" class="link-arrow">More about who we are</a></div>
            </div>
        </div>
    </section>

    {{-- ============ Brand index with live preview ============ --}}
    <section class="section bg-mist" aria-labelledby="index-heading" data-index>
        <div class="wrap">
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="kicker">The brand register</p>
                    <h2 id="index-heading" class="mt-3 text-h2">Every Sanovex brand, in one index.</h2>
                </div>
                <p class="text-ink-2 lg:col-span-4 lg:col-start-9">Point at a brand to see its pack. Select it to open the full product details.</p>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-12">
                <ol class="bindex lg:col-span-7">
                    @foreach ($all as $i => $b)
                        <li>
                            <a href="{{ route('products') }}#{{ \App\Support\Catalog::anchor($b['name']) }}" class="bindex__row" data-index-row="{{ $i }}" style="--hue: {{ $b['hue'] }}">
                                <span class="bindex__dot" aria-hidden="true"></span>
                                <span class="bindex__name">{{ $b['name'] }}</span>
                                <span class="bindex__comp">{{ $b['composition'] }}</span>
                                <span class="bindex__seg">{{ $b['segment_name'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>

                <div class="hidden lg:col-span-5 lg:block" aria-hidden="true">
                    <div class="bpreview" data-index-preview style="--hue: {{ $first['hue'] }}">
                        <div class="bpreview__stage">
                            <span class="bpreview__ring"></span>
                            @foreach ($all as $i => $b)
                                <div class="bpreview__pack {{ $i === 0 ? 'is-active' : '' }}" data-index-pack="{{ $i }}">
                                    <x-pack :brand="$b" :hue="$b['hue']" size="xl" />
                                </div>
                            @endforeach
                        </div>
                        <div class="bpreview__info">
                            <p class="bpreview__seg" data-index-seg>{{ $first['segment_name'] }}</p>
                            <p class="bpreview__name" data-index-name>{{ $first['name'] }}</p>
                            <p class="bpreview__comp" data-index-comp>{{ $first['composition'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ Advantage + network ============ --}}
    <section class="night on-ink" aria-labelledby="why-heading">
        <div class="wrap section">
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="kicker">Why Sanovex Biologicals?</p>
                    <h2 id="why-heading" class="mt-3 text-h2">Built on quality, experience and a long view.</h2>
                </div>
                <div class="lg:col-span-4 lg:col-start-9">
                    <a href="{{ route('why') }}" class="link-arrow">Read the Sanovex advantage</a>
                </div>
            </div>

            <dl class="pillars mt-14">
                @foreach ($pillars as [$icon, $term, $desc])
                    <div class="pillar" data-reveal>
                        <x-icon :name="$icon" :size="26" />
                        <dt>{{ $term }}</dt>
                        <dd>{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-28 grid gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="kicker">Connecting healthcare. Expanding our reach.</p>
                    <h2 class="mt-3 text-h2">Building a strong pharmaceutical presence across India.</h2>
                </div>
                <p class="lede lg:col-span-4 lg:col-start-9">Our growth strategy focuses on strengthening our distribution network and building meaningful relationships across the healthcare ecosystem.</p>
            </div>
            <x-network />
            <a href="{{ route('market') }}" class="link-arrow mt-12">Our market presence</a>
        </div>
    </section>

    {{-- ============ Audience routes ============ --}}
    <section class="section" aria-labelledby="routes-heading">
        <div class="wrap">
            <h2 id="routes-heading" class="text-h2">How can we work together?</h2>
            <ul class="routes mt-10">
                @foreach ($routes as [$icon, $title, $desc, $href, $action])
                    <li class="route group" data-reveal>
                        <x-icon :name="$icon" :size="28" />
                        <h3 class="mt-8 text-h3"><a href="{{ $href }}" class="after:absolute after:inset-0">{{ $title }}</a></h3>
                        <p class="mt-2 text-[0.95rem] text-ink-2">{{ $desc }}</p>
                        <span class="link-arrow" aria-hidden="true">{{ $action }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-cta />
</x-layout>
