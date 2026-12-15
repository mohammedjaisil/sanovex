{{-- Single shared product dialog; populated from the clicked card by app.js. --}}
<dialog class="quickview" data-quickview-dialog aria-labelledby="qv-name" data-lenis-prevent>
    <div class="quickview__inner">
        <button type="button" class="quickview__close" data-quickview-close aria-label="Close product details">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3 3 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
        <div class="quickview__stage" data-qv-stage></div>
        <div class="quickview__info">
            <a class="product-card__seg" data-qv-segment href="#"><span class="chip-dot" aria-hidden="true"></span><span data-qv-segment-name></span></a>
            <h2 id="qv-name" class="mt-3 font-sans text-[clamp(1.75rem,1.4rem+1.4vw,2.5rem)] font-semibold tracking-[0.01em]" data-qv-name></h2>
            <dl class="mt-6 border-t border-ink/10 pt-5">
                <dt class="text-sm font-semibold text-ink-3">Composition</dt>
                <dd class="mt-1 text-lg text-ink" data-qv-composition></dd>
            </dl>
            <p class="mt-6 text-sm text-ink-3">Indications, pack sizes and prescribing information will be published in accordance with approved product information and applicable regulations. Medicines should be used only under the guidance of a qualified healthcare professional.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#" class="btn btn-primary" data-qv-enquire>Ask about this product</a>
                <a href="#" class="btn btn-ghost" data-qv-segment-btn>See segment</a>
            </div>
        </div>
    </div>
</dialog>
