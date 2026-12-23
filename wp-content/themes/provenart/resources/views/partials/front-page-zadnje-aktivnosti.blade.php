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
  <h2 id="zadnje-aktivnosti-heading" class="post-list__heading--zadnje-aktivnosti">
    {{ __('Zadnje aktivnosti', 'sage') }}
  </h2>

  <ul class="post-list m-0 list-none border-b border-provenart-ink pt-12">
    @while ($postListQuery->have_posts())
      @php($postListQuery->the_post())
      @include('partials.post-list-item')
    @endwhile
  </ul>

  @php(wp_reset_postdata())

  @if ($aktivnostiArchiveUrl)
    <p class="front-zadnje-aktivnosti__more">
      <a href="{{ esc_url($aktivnostiArchiveUrl) }}">{{ __('Vse aktivnosti', 'sage') }}</a>
    </p>
  @endif
</section>
