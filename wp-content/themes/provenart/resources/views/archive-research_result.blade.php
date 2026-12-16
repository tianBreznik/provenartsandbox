@extends('layouts.app')

@section('content')
  <div class="o-projektu-region">
    <div class="o-projektu-layout" data-direction="rtl">
      <div class="o-projektu-prose">
        <h1 class="o-projektu-prose__title">{{ __('Raziskovalni rezultati', 'sage') }}</h1>

        @if (! have_posts())
          <x-alert type="warning">
            {!! __('Sorry, no results were found.', 'sage') !!}
          </x-alert>
        @else
          <div class="divide-y divide-provenart-muted/30 border-t border-provenart-muted/30">
            @while(have_posts()) @php(the_post())
              @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
            @endwhile
          </div>
        @endif
      </div>

      <aside class="o-projektu-aside" aria-label="{{ esc_attr__('Filtri raziskovalnih rezultatov', 'sage') }}">
        <div class="o-projektu-aside__lead">
          @include('partials.research-category-filter')
        </div>
      </aside>
    </div>
  </div>
@endsection