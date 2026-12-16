@php
  $postListQuery = new WP_Query([
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'no_found_rows' => true,
    'orderby' => 'date',
    'order' => 'DESC',
  ]);
  $postsPageId = (int) get_option('page_for_posts');
  $aktivnostiArchiveUrl = $postsPageId ? get_permalink($postsPageId) : home_url('/aktivnosti/');
@endphp

<section class="front-zadnje-aktivnosti" aria-labelledby="zadnje-aktivnosti-heading">
  @include('partials.post-list', [
    'postListQuery' => $postListQuery,
    'postListContext' => 'front',
    'postListTitle' => __('Zadnje aktivnosti', 'sage'),
    'postListHeadingId' => 'zadnje-aktivnosti-heading',
  ])

  @if ($aktivnostiArchiveUrl)
    <p class="front-zadnje-aktivnosti__more">
      <a href="{{ esc_url($aktivnostiArchiveUrl) }}">{{ __('Vse aktivnosti', 'sage') }}</a>
    </p>
  @endif
</section>