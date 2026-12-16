@extends('layouts.app')

@section('content')
  <div class="max-w-3xl mx-auto px-4 py-8">
    @while (have_posts())
      @php(the_post())
      @include('partials.content-page')
    @endwhile
  </div>
@endsection