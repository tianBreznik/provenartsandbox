@extends('layouts.app')

@section('content')
  <div class="o-projektu-region">
    <div class="o-projektu-layout" data-direction="rtl">
      <div class="o-projektu-prose">
        <nav class="research-archive-back" aria-label="{{ esc_attr__('Navigacija', 'sage') }}">
          <a href="{{ esc_url(home_url('/o-projektu/')) }}" class="o-projektu-button research-archive-back__link">
            <span aria-hidden="true">←</span>
            {{ __('O projektu', 'sage') }}
          </a>
        </nav>

        <h1 class="o-projektu-prose__title">{{ __('Raziskovalni rezultati', 'sage') }}</h1>

        @if (! have_posts())
          <x-alert type="warning">
            {!! __('Sorry, no results were found.', 'sage') !!}
          </x-alert>
        @else
          <ul class="research-output-list" role="list">
            @while(have_posts()) @php(the_post())
              @include('partials.content-research_result')
            @endwhile
          </ul>

          @include('partials.archive-pagination')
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