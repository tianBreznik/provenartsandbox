@php
  $inventarArchiveUrl = get_post_type_archive_link('artwork');
  $artworkCount = (int) (wp_count_posts('artwork')->publish ?? 0);

  $inventarShortcuts = [
    [
      'label' => __('Umetnine z znanim hraniščem', 'sage'),
      'url' => add_query_arg('artwork_location', 'known', $inventarArchiveUrl),
    ],
    [
      'label' => __('Umetnine z neznanim hraniščem', 'sage'),
      'url' => add_query_arg(['current_storage' => ['unknown']], $inventarArchiveUrl),
    ],
    [
      'label' => __('Vse umetnine', 'sage'),
      'url' => $inventarArchiveUrl,
    ],
  ];
@endphp

<section class="front-page-inventar-shortcuts" aria-labelledby="front-page-inventar-shortcuts-heading">
  <h2 id="front-page-inventar-shortcuts-heading" class="front-page-inventar-shortcuts__title">
    {{ sprintf(
      __('Inventarizirali smo že %s umetnine:', 'sage'),
      number_format_i18n($artworkCount)
    ) }}
  </h2>

  <ul class="front-page-inventar-shortcuts__list" role="list">
    @foreach ($inventarShortcuts as $shortcut)
      <li class="front-page-inventar-shortcut">
        <a class="front-page-inventar-shortcut__link" href="{{ esc_url($shortcut['url']) }}">
          {{ $shortcut['label'] }}
          <span class="front-page-inventar-shortcut__arrow" aria-hidden="true">&rarr;</span>
        </a>
      </li>
    @endforeach
  </ul>
</section>