<header class="banner border-b border-provenart-muted/30 bg-black h-18">
  <div class="max-w-7xl mx-auto px-4 flex h-18 items-center justify-between gap-4">
    <a class="brand inline-flex shrink-0 items-center" href="{{ home_url('/') }}">
      <img
        src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/provenart-logo.png') }}"
        alt="{{ esc_attr($siteName) }}"
        width="186"
        height="32"
        class="block h-8 w-auto"
      />
    </a>

    @if (has_nav_menu('primary_navigation'))
      <nav
        class="nav-primary self-stretch flex items-end uppercase font-mono [&_ul]:list-none [&_ul]:flex [&_ul]:flex-wrap [&_ul]:gap-2 [&_a]:inline-flex [&_a]:rounded-t-xl [&_a]:px-3 [&_a]:text-sm [&_a]:font-medium [&_a]:no-underline"
        aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}"
      >
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'menu_class' => 'nav',
          'echo' => false,
          'container' => false,
        ]) !!}
      </nav>
    @endif
  </div>
</header>
