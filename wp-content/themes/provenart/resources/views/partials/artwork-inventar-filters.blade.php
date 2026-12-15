<form
  method="get"
  role="search"
  class="inventar-filters flex flex-wrap items-center gap-3 mb-8 pt-6 pl-2"
  aria-label="{{ esc_attr__('Filtri inventarja', 'sage') }}"
  action="{{ esc_url(get_post_type_archive_link('artwork')) }}"
>
  <label class="inventar-filter-search">
    <span class="sr-only">{{ esc_html_x('Poišči ...', 'label', 'sage') }}</span>
    <input
      type="search"
      name="artwork_search"
      class="inventar-filter-search-input"
      placeholder="{{ esc_attr_x('Poišči …', 'placeholder', 'sage') }}"
      value="{{ esc_attr(\App\artwork_inventar_search_from_request()) }}"
      autocomplete="off"
    />
  </label>

  @foreach (\App\artwork_inventar_filters() as $field)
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
          <label class="inventar-filter-option bg-black text-filter-archive font-bold">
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
</form>
