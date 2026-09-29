@php
    $faqItems = $items ?? config('faq', []);
    $faqHeading = $heading ?? 'Frequently Asked Questions';
    $faqIntro = $intro ?? 'Quick answers about supported platforms, limits, prompts, backup, and pricing.';
@endphp
<!-- Faqs Start -->
<section id="faqs" class="py-20 bg-slate-50/70">
    <div class="container">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">FAQs</span>
            <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">{{ $faqHeading }}</h2>
            <p class="text-base font-medium mt-4 text-muted">
                {{ $faqIntro }}
            </p>
        </div>

        <div id="accordion-faq" data-accordion="collapse" class="mt-14 bg-white rounded-2xl border border-slate-200 shadow-lg overflow-hidden max-w-4xl mx-auto">
            <div class="hs-accordion-group divide-y divide-slate-200">
                @foreach ($faqItems as $faq)
                    @php $faqNumber = $loop->iteration; @endphp
                    <div class="relative overflow-hidden">
                        <h3 class="text-base font-semibold" id="accordion-faq-heading-{{ $faqNumber }}">
                            <button type="button" class="flex justify-between items-center px-6 py-5 w-full font-semibold text-lg text-start text-black" data-accordion-target="#accordion-faq-body-{{ $faqNumber }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="accordion-faq-body-{{ $faqNumber }}">
                                <span>{{ $faq['question'] }}</span>
                                <svg data-accordion-icon class="size-4 {{ $loop->first ? 'rotate-180 ' : '' }}shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </h3>
                        <div id="accordion-faq-body-{{ $faqNumber }}" class="hidden" aria-labelledby="accordion-faq-heading-{{ $faqNumber }}">
                            <div class="px-6 pb-6">
                                <p class="text-muted text-base font-normal">{{ $faq['answer'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- Faqs End -->
