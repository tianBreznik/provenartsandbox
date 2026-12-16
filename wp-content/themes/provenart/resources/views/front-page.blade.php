@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    <div class="max-w-3xl mx-auto px-4 py-8">
      @include('partials.content-page')
    </div>
  @endwhile

  @include('partials.front-page-zadnje-aktivnosti')
@endsection