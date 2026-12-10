<header class="banner border-b border-provenart-muted/30 bg-black h-12">
  <div class="max-w-7xl mx-auto px-4 flex h-12 items-center justify-between gap-4">
    <a class="brand text-lg font-semibold text-white shrink-0" href="{{ home_url('/') }}">
      {!! $siteName !!}
    </a>

    @if (has_nav_menu('primary_navigation'))
      <nav
        class="nav-primary self-stretch flex items-end [&_ul]:list-none [&_ul]:flex [&_ul]:flex-wrap [&_ul]:gap-2 [&_a]:inline-flex [&_a]:rounded-t-xl [&_a]:px-3 [&_a]:text-sm [&_a]:font-medium [&_a]:no-underline"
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
