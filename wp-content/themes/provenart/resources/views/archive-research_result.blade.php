@extends('layouts.app')

@section('content')
  <div class="max-w-3xl mx-auto">
{{--    @include('partials.page-header')--}}
    <h1>Raziskovalni Rezultati</h1>
    @if (! have_posts())
      <x-alert type="warning">
        {!! __('Sorry, no results were found.', 'sage') !!}
      </x-alert>
    @endif

    <div class="divide-y divide-provenart-muted/30 border-t border-provenart-muted/30">
      @while(have_posts()) @php(the_post())
        @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
      @endwhile
    </div>

{{--    {!! get_the_posts_navigation() !!}--}}
  </div>
@endsection

@section('sidebar')
  @include('partials.research-category-filter')
@endsection
