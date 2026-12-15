@php $c = config('site.contact'); @endphp
<x-layout :seo="$seo">
    <x-page-hero :seo="$seo" photo="contact" icon="handshake" kicker="Let's connect" title="Your trusted partner in pharmaceutical business."
        lede="Whether you are looking for product information, distribution opportunities, institutional partnerships or career opportunities, our team is ready to connect with you." />

    <section class="section">
        <div class="wrap grid gap-14 lg:grid-cols-12">
            {{-- Details --}}
            <aside class="lg:col-span-4" aria-label="Contact details">
                <div class="lg:sticky lg:top-28">
                    <h2 class="text-xl tracking-tight">Sanovex Biologicals</h2>
                    <dl class="mt-8 grid gap-7">
                        <div>
                            <dt class="text-sm font-semibold text-ink-3">Enquiries</dt>
                            <dd class="mt-1 text-lg"><a href="mailto:{{ $c['email'] }}" class="font-semibold hover:text-teal">{{ $c['email'] }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-ink-3">Phone</dt>
                            <dd class="mt-1 text-lg"><a href="tel:{{ $c['phone_raw'] }}" class="font-semibold hover:text-teal">{{ $c['phone'] }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-ink-3">Office address</dt>
                            <dd class="mt-1 text-ink-2">
                                <address class="not-italic">{{ $c['address']['street'] }},<br>{{ $c['address']['locality'] }},<br>{{ $c['address']['region'] }}, India {{ $c['address']['postal_code'] }}</address>
                                <a href="{{ $c['maps_url'] }}" target="_blank" rel="noopener" class="mt-2 inline-block font-semibold text-teal underline decoration-teal/30 underline-offset-4 hover:decoration-teal">Open in Google Maps</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-ink-3">Business hours</dt>
                            <dd class="mt-1 text-ink-2">{{ $c['hours'] }}</dd>
                        </div>
                    </dl>
                </div>
            </aside>

            {{-- Form --}}
            <div class="lg:col-span-7 lg:col-start-6" id="enquiry-form">
                @if (session('enquiry_sent'))
                    <div class="rounded bg-mint p-8 md:p-10" role="status" tabindex="-1" autofocus>
                        <svg class="text-teal" width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="19" fill="currentColor" fill-opacity=".14"/><path d="m12 20.5 5.5 5L28 15" stroke="currentColor" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <h2 class="mt-5 text-h3">Thank you, {{ session('enquiry_sent') }}. Your enquiry has been sent.</h2>
                        <p class="mt-3 text-ink-2">Our team will get back to you by email or phone. For anything urgent, call {{ $c['phone'] }}.</p>
                        <a href="{{ route('contact') }}" class="btn btn-ghost mt-6">Send another enquiry</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('contact.store') }}" class="rounded bg-white p-6 ring-1 ring-ink/10 sm:p-10" novalidate>
                        @csrf
                        <h2 class="text-h3">Send us an enquiry</h2>
                        <p class="mt-2 text-ink-3">Fields marked optional can be left blank.</p>

                        @if ($errors->any())
                            <div class="mt-6 rounded bg-[#fdecea] p-4 text-[#8c1d18]" role="alert">
                                <p class="font-semibold">Check {{ $errors->count() === 1 ? 'the highlighted field' : 'the '.$errors->count().' highlighted fields' }} and send again.</p>
                            </div>
                        @endif

                        @php
                            $fields = [
                                ['name', 'Full name', 'text', 'name', true],
                                ['company', 'Company / organisation', 'text', 'organization', false],
                                ['email', 'Email address', 'email', 'email', true],
                                ['phone', 'Contact number', 'tel', 'tel', true],
                            ];
                        @endphp
                        <div class="mt-8 grid gap-6 sm:grid-cols-2">
                            @foreach ($fields as [$field, $label, $type, $auto, $required])
                                <div class="field">
                                    <label for="{{ $field }}">{{ $label }} @unless ($required)<span class="hint">(optional)</span>@endunless</label>
                                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $auto }}" value="{{ old($field) }}" class="input" @if ($required) required @endif
                                        @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                    @error($field)<p id="{{ $field }}-error" class="field-error">{{ $message }}</p>@enderror
                                </div>
                            @endforeach

                            <div class="field">
                                <label for="location">Location <span class="hint">(optional)</span></label>
                                <input id="location" name="location" type="text" autocomplete="address-level2" placeholder="City, state" value="{{ old('location') }}" class="input">
                            </div>

                            <div class="field">
                                <label for="type">Enquiry type</label>
                                @php $selected = old('type', $presetType); @endphp
                                <select id="type" name="type" class="input" required @error('type') aria-invalid="true" aria-describedby="type-error" @enderror>
                                    <option value="" disabled @selected(! $selected)>Choose one</option>
                                    @foreach (config('site.enquiry_types') as $value => $label)
                                        <option value="{{ $value }}" @selected($selected === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('type')<p id="type-error" class="field-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="field sm:col-span-2">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="6" class="input" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message', $presetMessage) }}</textarea>
                                @error('message')<p id="message-error" class="field-error">{{ $message }}</p>@enderror
                            </div>

                            {{-- Honeypot --}}
                            <div class="absolute -left-[9999px]" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm text-ink-3">We use your details only to respond. See our <a href="{{ route('privacy') }}" class="underline underline-offset-4 hover:text-ink">privacy policy</a>.</p>
                            <button type="submit" class="btn btn-primary shrink-0">Send enquiry</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
</x-layout>
