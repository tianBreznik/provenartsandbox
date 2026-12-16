@php
  $activeCategory = request()->query('research_category');
  $archiveUrl = get_post_type_archive_link('research_result');
@endphp

<nav class="research-category-filter" aria-label="{{ esc_attr__('Vrsta raziskave', 'sage') }}">
  <ul role="list" class="list-none m-0 p-0">
    <li>
      <a
        href="{{ esc_url($archiveUrl) }}"
        @class(['font-semibold' => ! $activeCategory])
        @if (! $activeCategory) aria-current="page" @endif
      >
        {{ __('Vsi raziskovalni rezultati', 'sage') }}
      </a>
    </li>

    @foreach (get_terms(['taxonomy' => 'research_category', 'hide_empty' => false]) as $term)
      <li>
        <a
          href="{{ esc_url(add_query_arg('research_category', $term->slug, $archiveUrl)) }}"
          @class(['font-semibold' => $activeCategory === $term->slug])
          @if ($activeCategory === $term->slug) aria-current="page" @endif
        >
          {{ $term->name }}
        </a>
      </li>
    @endforeach
  </ul>
</nav>
