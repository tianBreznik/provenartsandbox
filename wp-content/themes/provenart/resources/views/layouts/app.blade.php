<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    <div id="app">
      <a class="sr-only focus:not-sr-only" href="#main">
        {{ __('Skip to content', 'sage') }}
      </a>

      @include('sections.header')

      @hasSection('sidebar')
        <div class="site-body max-w-7xl mx-auto px-4 py-8 lg:grid lg:grid-cols-[1fr_minmax(12rem,16rem)] lg:gap-10 lg:items-start">
          <main id="main" class="main font-sans text-provenart-ink bg-white antialiased min-w-0">
            @yield('content')
          </main>
          <aside class="sidebar mt-8 lg:mt-0 border-t border-provenart-muted/30 pt-6 lg:border-t-0 lg:pt-0 lg:border-l lg:pl-8">
            @yield('sidebar')
          </aside>
        </div>
      @else
        <main id="main" class="main font-sans text-provenart-ink bg-white antialiased max-w-7xl mx-auto px-4 py-8">
          @yield('content')
        </main>
      @endif

      @include('sections.footer')
    </div>

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
