<header class="banner border-b border-provenart-muted/30">
  <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
    <a class="brand text-lg font-semibold text-provenart-ink" href="{{ home_url('/') }}">
      {!! $siteName !!}
    </a>

    @if (has_nav_menu('primary_navigation'))
      <nav
        class="nav-primary [&_ul]:list-none [&_ul]:m-0 [&_ul]:p-0 [&_ul]:flex [&_ul]:flex-wrap [&_ul]:gap-2 [&_a]:inline-flex [&_a]:rounded-lg [&_a]:px-3 [&_a]:py-1.5 [&_a]:text-sm [&_a]:font-medium [&_a]:no-underline [&_li.current-menu-item>a]:ring-2 [&_li.current-menu-item>a]:ring-provenart-muted/40"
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
