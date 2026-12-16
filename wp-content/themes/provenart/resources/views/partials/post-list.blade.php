@php
  /** @var WP_Query|null $postListQuery @var string $postListContext archive|front */
  global $wp_query;

  $postListQuery = $postListQuery ?? $wp_query;
  $postListContext = $postListContext ?? 'archive';
  $postListPaged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
  $postListTitle = $postListTitle ?? __('Aktivnosti', 'sage');
  $postListHeadingId = $postListHeadingId ?? null;
  $postListHeadingAttr = $postListHeadingId ? ' id="' . esc_attr($postListHeadingId) . '"' : '';
  $postListPaginate = $postListContext !== 'front';
@endphp

@if ($postListContext === 'front')
  <h2 class="post-list__heading--zadnje-aktivnosti"{!! $postListHeadingAttr !!}>{{ $postListTitle }}</h2>
@else
  <h1 class="post-list__heading--aktivnosti"{!! $postListHeadingAttr !!}>{{ $postListTitle }}</h1>
@endif

@if (! $postListQuery->have_posts())
  <x-alert type="warning">
    {!! __('Sorry, no results were found.', 'sage') !!}
  </x-alert>
@else
  <ul class="post-list m-0 list-none border-b border-provenart-ink pt-12">
    @while ($postListQuery->have_posts())
      @php($postListQuery->the_post())
      @include('partials.post-list-item')
    @endwhile
  </ul>

  @if ($postListPaginate && $postListQuery->max_num_pages > 1)
    @php($postListPaginationBig = 999999999)
    <nav class="mt-8" aria-label="{{ esc_attr__('Navigacija po straneh', 'sage') }}">
      {!! paginate_links([
        'base' => str_replace((string) $postListPaginationBig, '%#%', esc_url(get_pagenum_link($postListPaginationBig))),
        'format' => '',
        'total' => $postListQuery->max_num_pages,
        'current' => $postListPaged,
        'prev_text' => __('Prejšnja', 'sage'),
        'next_text' => __('Naprej', 'sage'),
        'mid_size' => 2,
      ]) !!}
    </nav>
  @endif
@endif

@if ($postListQuery !== $wp_query)
  @php(wp_reset_postdata())
@endif