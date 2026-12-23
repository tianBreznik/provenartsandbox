@php
  global $wp_query;

  $addArgs = [];

  foreach ($_GET as $key => $value) {
    if (in_array($key, ['paged', 'page'], true)) {
      continue;
    }

    $addArgs[$key] = wp_unslash($value);
  }

  $pagination = paginate_links([
    'total' => max(1, (int) $wp_query->max_num_pages),
    'current' => max(1, (int) (get_query_var('paged') ?: get_query_var('page'))),
    'prev_text' => __('Nazaj', 'sage'),
    'next_text' => __('Naprej', 'sage'),
    'add_args' => $addArgs,
  ]);
@endphp

@if ($pagination)
  <nav class="archive-pagination mt-8" aria-label="{{ esc_attr__('Navigacija po straneh', 'sage') }}">
    {!! $pagination !!}
  </nav>
@endif
