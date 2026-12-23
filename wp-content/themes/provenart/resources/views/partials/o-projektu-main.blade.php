<div class="o-projektu-region">
  <div class="o-projektu-layout" data-direction="rtl">
    <div class="o-projektu-prose">
      <h1 class="o-projektu-prose__title">{{ get_the_title() }}</h1>

      @if ($prose = get_field('o_projektu_prose'))
        <div class="o-projektu-prose__body">
          {!! $prose !!}
        </div>
      @elseif (get_the_content())
        <div class="o-projektu-prose__body">
          @php(the_content())
        </div>
      @endif
    </div>

    <aside class="o-projektu-aside" aria-label="{{ esc_attr__('Informacije o projektu', 'sage') }}">
      @include('partials.o-projektu-sidebar')
    </aside>
  </div>
</div>