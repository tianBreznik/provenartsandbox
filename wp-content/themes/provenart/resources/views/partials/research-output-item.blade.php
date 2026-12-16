@php
  $title = get_the_title();
  $author = get_field('author');
  $quote = get_field('quote');
  $pdfUrl = get_field('pdf_url');
  $pdfUpload = get_field('pdf_upload');
  $viewUrl = $pdfUrl ?: (is_array($pdfUpload) ? ($pdfUpload['url'] ?? null) : null);
  $cobissUrl = get_field('source_url');
@endphp

<article class="research-output-item__article">
  @if (has_post_thumbnail())
    {!! get_the_post_thumbnail(null, 'medium', [
      'class' => 'research-output-item__image',
      'decoding' => 'async',
    ]) !!}
  @endif

  <header class="research-output-item__header">
    <div class="research-output-item__intro">
      @if ($author)
        <p class="research-output-item__author">{{ $author }}</p>
      @endif

      <h2 class="research-output-item__title">{{ $title }}</h2>
    </div>
  </header>

  @if ($quote)
    <details class="research-output-item__quote">
      <summary>{{ __('Navedek', 'sage') }}</summary>
      <p>{{ $quote }}</p>
    </details>
  @endif

  @if ($viewUrl || $cobissUrl)
    <div class="research-output-item__actions">
      @if ($viewUrl)
        <a
          href="{{ esc_url($viewUrl) }}"
          class="research-output-button research-output-button--primary"
          target="_blank"
          rel="noopener noreferrer"
        >
          {{ __('Poglej', 'sage') }}
          <span class="sr-only">: {{ $title }}</span>
          <svg class="research-output-button__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
          </svg>
        </a>
      @endif

      @if ($cobissUrl)
        <a
          href="{{ esc_url($cobissUrl) }}"
          class="research-output-button research-output-button--secondary"
          target="_blank"
          rel="noopener noreferrer"
        >
          {{ __('Cobiss', 'sage') }}
          <span class="sr-only">: {{ $title }}</span>
          <svg class="research-output-button__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
          </svg>
        </a>
      @endif
    </div>
  @endif
</article>