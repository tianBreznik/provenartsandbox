<article @php(post_class('h-entry max-w-3xl mx-auto px-4 py-8'))>
  <header class="mb-8 pb-6">
    <p class="text-xl tracking-wide text-provenart-muted mb-2">Katalog</p>
    <h1 class="p-name text-3xl font-semibold text-provenart-ink">
      {!! get_field('description') ?: $title !!}
    </h1>
    <ul class="mt-4 inline-flex flex-row flex-wrap items-center gap-2 list-none m-0 p-0">
      @if ($url = get_field('notes_url'))
        <li class="inline-flex">
          <a
            href="{{ esc_url($url) }}"
            class="inline-flex shrink-0 rounded-lg border-2 border-artwork-link-border bg-artwork-link-bg px-3 py-1.5 text-sm font-medium text-green-950"
            target="_blank"
            rel="noopener noreferrer"
          >
            {{ get_field_object('notes_url')['label'] ?? 'notes_url' }}
          </a>
        </li>
      @endif
      @if ($url = get_field('check_url'))
        <li class="inline-flex">
          <a
            href="{{ esc_url($url) }}"
            class="inline-flex shrink-0 rounded-lg border-2 border-artwork-link-border bg-artwork-link-bg px-3 py-1.5 text-sm font-medium text-green-950"
            target="_blank"
            rel="noopener noreferrer"
          >
            {{ get_field_object('check_url')['label'] ?? 'check_url' }}
          </a>
        </li>
      @endif
    </ul>
  </header>

  <section class="artwork-fzc-fields mt-8" aria-labelledby="artwork-fzc-heading">

    <ul class="list-none m-0 p-0 divide-y divide-provenart-muted/30 border-t border-provenart-muted/30 [&_li>span:last-child]:font-semibold">

      @if (filled(get_field('inv_nr_fzc')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('inv_nr_fzc')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('inv_nr_fzc') }}</span>
        </li>
      @endif

      @if (filled(get_field('zap_nr')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('zap_nr')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('zap_nr') }}</span>
        </li>
      @endif

      @if (filled(get_field('description_keywords')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('description_keywords')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('description_keywords') }}</span>
        </li>
      @endif

      @if (filled(get_field('author')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('author')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('author') }}</span>
        </li>
      @endif

      @if (filled(get_field('dating')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('dating')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('dating') }}</span>
        </li>
      @endif

      @if (filled(get_field('source_measurements')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('source_measurements')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('source_measurements') }}</span>
        </li>
      @endif

      @if (filled(get_field('actual_measurements')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('actual_measurements')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('actual_measurements') }}</span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('technique') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('technique')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('material') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('material')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('iconography') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('iconography')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @if (filled($value = get_field('condition_during_storage')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('condition_during_storage')['label'] }}</span>
          <span class="text-provenart-ink">{!! nl2br(e($value)) !!}</span>
        </li>
      @endif

      @if (filled(get_field('former_owners')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('former_owners')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('former_owners') }}</span>
        </li>
      @endif

      @if (filled(get_field('former_storage')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('former_storage')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('former_storage') }}</span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('fzc_storage') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('fzc_storage')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('meant_for') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('meant_for')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('submitted_for') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('submitted_for')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @if (filled(get_field('intention_after_ww')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('intention_after_ww')['label'] }}</span>
          <span class="text-provenart-ink">{{ get_field('intention_after_ww') }}</span>
        </li>
      @endif

      @php($termIds = array_values(array_filter((array) (get_field('current_storage') ?: []))))
      @if ($termIds !== [])
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('current_storage')['label'] }}</span>
          <span class="text-provenart-ink">
            @foreach ($termIds as $termId)
              @php($term = get_term((int) $termId))
              @if ($term && ! is_wp_error($term))
                {{ $term->name }}@if (! $loop->last), @endif
              @endif
            @endforeach
          </span>
        </li>
      @endif

      @if (filled($value = get_field('literature')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('literature')['label'] }}</span>
          <span class="text-provenart-ink">{!! nl2br(e($value)) !!}</span>
        </li>
      @endif

      @if (filled($value = get_field('sources')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('sources')['label'] }}</span>
          <span class="text-provenart-ink">{!! nl2br(e($value)) !!}</span>
        </li>
      @endif

      @if (filled($value = get_field('online_sources')))
        <li class="py-4 grid gap-1 sm:grid-cols-[minmax(8rem,12rem)_1fr] sm:gap-6">
          <span class="text-sm font-medium text-provenart-muted">{{ get_field_object('online_sources')['label'] }}</span>
          <span class="text-provenart-ink">{!! nl2br(e($value)) !!}</span>
        </li>
      @endif
    </ul>
  </section>

  @if (get_the_content())
    <div class="e-content mt-8 pt-8">
      @php(the_content())
    </div>
  @endif
</article>
