@php
  $footerLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/footer/zrc-sazu.svg');
  $partnerLogos = [
    [
      'href' => 'https://www.nms.si/si/',
      'src' => \Illuminate\Support\Facades\Vite::asset('resources/images/footer/narodni-muzej.svg'),
      'alt' => 'Narodni muzej Slovenije',
    ],
    [
      'href' => 'https://www.um.si/',
      'src' => \Illuminate\Support\Facades\Vite::asset('resources/images/footer/univerza-v-mariboru.svg'),
      'alt' => 'Univerza v Mariboru',
    ],
    [
      'href' => 'https://www.aris-rs.si/',
      'src' => \Illuminate\Support\Facades\Vite::asset('resources/images/footer/aris.svg'),
      'alt' => 'Javna agencija za znanstvenoraziskovalno in inovacijsko dejavnost Republike Slovenije',
    ],
  ];
  $footerMenuClass = 'list-none m-0 p-0 space-y-2';
@endphp

<footer class="content-info bg-black text-white text-sm leading-relaxed selection:bg-white selection:text-black [&_a]:text-inherit">
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div
      class="grid grid-cols-1 gap-6 min-[450px]:grid-cols-2 min-[450px]:grid-rows-[auto_auto_1fr] min-[630px]:grid-cols-3 min-[630px]:grid-rows-2 lg:grid-cols-4 lg:grid-rows-1 lg:gap-x-16"
    >
      <div class="min-[450px]:col-span-2 min-[630px]:col-span-1 min-[630px]:row-span-2 lg:row-span-1">
        <a href="https://www.zrc-sazu.si/sl" rel="noopener noreferrer" target="_blank" class="inline-block max-w-full">
          <img
            src="{{ esc_url($footerLogo) }}"
            width="259"
            height="63"
            class="block h-auto w-[259px] max-w-full"
            alt="Znanstvenoraziskovalni center Slovenske akademije znanosti in umetnosti"
            decoding="async"
            loading="lazy"
          />
        </a>
      </div>

      <div class="min-[630px]:row-span-2 lg:row-span-1">
        <h2 class="sr-only">{{ __('Kontakt', 'sage') }}</h2>
        <address class="not-italic">
          <p class="m-0 font-bold uppercase">PROVENART</p>
          <p class="mt-2 mb-0">
            Novi trg 2<br />
            1000 Ljubljana<br />
            <a href="mailto:ProveNArt@zrc-sazu.si" class="hover:underline">ProveNArt@zrc-sazu.si</a>
          </p>
        </address>
      </div>

      <nav class="uppercase [&_a:hover]:underline" aria-label="{{ esc_attr__('Noga strani', 'sage') }}">
        @if (has_nav_menu('footer_navigation'))
          {!! wp_nav_menu([
            'theme_location' => 'footer_navigation',
            'container' => false,
            'menu_class' => $footerMenuClass,
            'items_wrap' => '<ul role="list" class="'.$footerMenuClass.'">%3$s</ul>',
            'fallback_cb' => false,
            'depth' => 1,
          ]) !!}
        @else
          <ul role="list" class="{{ $footerMenuClass }}">
            <li><a href="{{ esc_url(get_post_type_archive_link('artwork')) }}">{{ __('Inventar', 'sage') }}</a></li>
            <li><a href="{{ esc_url(home_url('/aktivnosti/')) }}">{{ __('Aktivnosti', 'sage') }}</a></li>
            <li><a href="{{ esc_url(home_url('/o-projektu/')) }}">{{ __('O projektu', 'sage') }}</a></li>
            <li><a href="{{ esc_url(get_post_type_archive_link('research_result')) }}">{{ __('Raziskovalni rezultati', 'sage') }}</a></li>
          </ul>
        @endif
      </nav>

      <nav
        class="font-mono text-provenart-muted uppercase [&_a]:underline [&_a:hover]:no-underline"
        aria-label="{{ esc_attr__('Pravni dokumenti', 'sage') }}"
      >
        @if (has_nav_menu('footer_legal'))
          {!! wp_nav_menu([
            'theme_location' => 'footer_legal',
            'container' => false,
            'menu_class' => $footerMenuClass,
            'items_wrap' => '<ul role="list" class="'.$footerMenuClass.'">%3$s</ul>',
            'fallback_cb' => false,
            'depth' => 1,
          ]) !!}
        @else
          <ul role="list" class="{{ $footerMenuClass }}">
            <li><a href="{{ esc_url(home_url('/izjava-o-dostopnosti/')) }}">{{ __('Izjava o dostopnosti', 'sage') }}</a></li>
          </ul>
        @endif
      </nav>
    </div>

    <ul
      class="mt-10 flex list-none flex-wrap items-center gap-x-12 gap-y-6 border-t border-provenart-muted/45 pt-10 m-0 p-0 lg:gap-x-24"
      role="list"
    >
      @foreach ($partnerLogos as $partner)
        <li>
          <a href="{{ esc_url($partner['href']) }}" rel="noopener noreferrer" target="_blank">
            <img
              src="{{ esc_url($partner['src']) }}"
              alt="{{ esc_attr($partner['alt']) }}"
              class="block h-10 w-auto max-w-64"
              decoding="async"
              loading="lazy"
            />
          </a>
        </li>
      @endforeach
    </ul>
  </div>
</footer>