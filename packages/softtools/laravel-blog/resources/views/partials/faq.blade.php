<section class="blog-faq" aria-labelledby="blog-faq-title">
    <h2 id="blog-faq-title" class="blog-section-title">{{ __('blog::blog.faq') }}</h2>
    @foreach ($items as $item)
        <details class="blog-faq__item" @if ($loop->first) open @endif>
            <summary>{{ $item['question'] }}</summary>
            <div class="blog-faq__answer">{!! nl2br(e($item['answer'])) !!}</div>
        </details>
    @endforeach
</section>
