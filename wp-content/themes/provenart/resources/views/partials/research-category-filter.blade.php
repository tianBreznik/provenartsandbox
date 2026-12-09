<nav class="research-category-filter" aria-label="Vrsta raziskave">
  <h2 class="text-sm font-medium text-provenart-muted mb-3">Vrsta raziskave</h2>

  <ul class="list-none m-0 p-0 space-y-2 text-sm text-provenart-ink">
    <li>
      <a
        href="{{ esc_url(get_post_type_archive_link('research_result')) }}"
        @class(['font-semibold' => ! request()->query('research_category')])
      >
        Vse
      </a>
    </li>

    @foreach (get_terms(['taxonomy' => 'research_category', 'hide_empty' => false]) as $term)
      <li>
        <a
          href="{{ esc_url(add_query_arg('research_category', $term->slug, get_post_type_archive_link('research_result'))) }}"
          @class(['font-semibold' => request()->query('research_category') === $term->slug])
        >
          {{ $term->name }}
        </a>
      </li>
    @endforeach
  </ul>
</nav>
