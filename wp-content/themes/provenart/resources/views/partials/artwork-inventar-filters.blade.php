<div
  class="inventar-filters flex flex-wrap gap-3 mb-8 pt-6"
  aria-label="Filtri inventarja"
  data-inventar-url="{{ esc_url(get_post_type_archive_link('artwork')) }}"
>
  @foreach (\App\artwork_inventar_filter_fields() as $field)
    @php
      $selected = \App\artwork_inventar_selected_slugs($field['taxonomy']);
    @endphp

    <details class="inventar-filter">
      <summary class="inventar-filter-trigger">
        {{ $field['label'] }}
        <span aria-hidden="true">↓</span>
      </summary>

      <div class="inventar-filter-panel bg-black">
        @foreach ($field['terms'] as $term)
          <label class="inventar-filter-option bg-black text-filter-archive">
            <input
              type="checkbox"
              name="{{ $field['taxonomy'] }}[]"
              value="{{ esc_attr($term->slug) }}"
              @checked(in_array($term->slug, $selected, true))
            />
            {{ $term->name }}
          </label>
        @endforeach
      </div>
    </details>
  @endforeach
</div>
