<nav class="research-category-filter rounded-lg px-6 py-8 bg-black w-2xs" aria-label="Vrsta raziskave">
  <ul class="list-none m-0 p-0 space-y-2 text-xl text-white">
    <li>
      <a
        href="{{ esc_url(get_post_type_archive_link('research_result')) }}"
        @class(['font-semibold' => ! request()->query('research_category')])
      >
        Vsi raziskovalni rezultati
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
