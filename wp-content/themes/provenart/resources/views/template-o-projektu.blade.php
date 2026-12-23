{{--
  Template Name: O projektu
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    @include('partials.o-projektu-main')
  @endwhile
@endsection