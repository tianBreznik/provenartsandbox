<article @php(post_class('h-entry w-full max-w-3xl mx-auto px-4 py-8'))>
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
            class="provenart-btn-hover-scale inline-flex shrink-0 rounded-lg border-2 border-artwork-link-border bg-artwork-link-bg px-3 py-1.5 text-sm font-medium text-white"
            target="_blank"
            rel="noopener noreferrer"
          >
            zapiski
          </a>
        </li>
      @endif
      @if ($url = get_field('check_url'))
        <li class="inline-flex">
          <a
            href="{{ esc_url($url) }}"
            class="provenart-btn-hover-scale inline-flex shrink-0 rounded-lg border-2 border-artwork-link-border bg-artwork-link-bg px-3 py-1.5 text-sm font-medium text-white"
            target="_blank"
            rel="noopener noreferrer"
          >
            poglej url
          </a>
        </li>
      @endif
    </ul>
  </header>

  <section class="artwork-fzc-fields mt-8" aria-labelledby="artwork-fzc-heading">
    <ul class="list-none m-0 p-0 divide-y divide-provenart-muted/30 border-t border-provenart-muted/30 [&_li>span:last-child]:font-semibold">

      @if (filled($value = get_field('inv_nr_fzc')))
        @include('partials.artwork-fzc-field-row', ['label' => 'inventarna številka', 'value' => $value])
      @endif

      @if (filled($value = get_field('zap_nr')))
        @include('partials.artwork-fzc-field-row', ['label' => 'zap. št. Stele', 'value' => $value])
      @endif

      @if (filled($value = get_field('description_keywords')))
        @include('partials.artwork-fzc-field-row', ['label' => 'opis - ključne besede', 'value' => $value])
      @endif

      @if (filled($value = get_field('author')))
        @include('partials.artwork-fzc-field-row', ['label' => 'avtor', 'value' => $value])
      @endif

      @if (filled($value = get_field('dating')))
        @include('partials.artwork-fzc-field-row', ['label' => 'datacija', 'value' => $value])
      @endif

      @if (filled($value = get_field('source_measurements')))
        @include('partials.artwork-fzc-field-row', ['label' => 'mere v virih', 'value' => $value])
      @endif

      @if (filled($value = get_field('actual_measurements')))
        @include('partials.artwork-fzc-field-row', ['label' => 'dejanske mere', 'value' => $value])
      @endif

      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'technique', 'label' => 'tehnika'])
      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'material', 'label' => 'material'])
      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'iconography', 'label' => 'ikonografija'])

      @if (filled($value = get_field('condition_during_storage')))
        @include('partials.artwork-fzc-field-row', [
          'label' => 'stanje ohranjenosti v času hrambe v FZC',
          'value' => $value,
          'multiline' => true,
        ])
      @endif

      @if (filled($value = get_field('former_owners')))
        @include('partials.artwork-fzc-field-row', ['label' => 'nekdanji lastniki', 'value' => $value])
      @endif

      @if (filled($value = get_field('former_storage')))
        @include('partials.artwork-fzc-field-row', ['label' => 'nekdanje hranišče', 'value' => $value])
      @endif

      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'fzc_storage', 'label' => 'FZC skladišče'])
      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'meant_for', 'label' => 'namenjeno za'])
      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'submitted_for', 'label' => 'oddano za'])

      @if (filled($value = get_field('intention_after_ww')))
        @include('partials.artwork-fzc-field-row', ['label' => 'namembnost po 1945', 'value' => $value])
      @endif

      @include('partials.artwork-fzc-term-row', ['fieldKey' => 'current_storage', 'label' => 'sedanje hranišče'])

      @if (filled($value = get_field('literature')))
        @include('partials.artwork-fzc-field-row', ['label' => 'literatura', 'value' => $value, 'multiline' => true])
      @endif

      @if (filled($value = get_field('sources')))
        @include('partials.artwork-fzc-field-row', ['label' => 'viri', 'value' => $value, 'multiline' => true])
      @endif

      @if (filled($value = get_field('online_sources')))
        @include('partials.artwork-fzc-field-row', ['label' => 'spletni viri', 'value' => $value, 'multiline' => true])
      @endif
    </ul>
  </section>

  @if (get_the_content())
    <div class="e-content mt-8 pt-8">
      @php(the_content())
    </div>
  @endif
</article>
