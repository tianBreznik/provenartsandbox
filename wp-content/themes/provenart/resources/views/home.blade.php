{{-- Posts page (e.g. Aktivnosti) — style via partials and CSS. --}}
@extends('layouts.app')

@section('content')
  <h1 class="post-list__heading--aktivnosti">{{ __('Aktivnosti', 'sage') }}</h1>

  <ul class="post-list m-0 list-none border-b border-provenart-ink pt-12">
    @while (have_posts())
      @php(the_post())
      @include('partials.post-list-item')
    @endwhile
  </ul>

  @if ($pagination = paginate_links([
    'prev_text' => __('Prejšnja', 'sage'),
    'next_text' => __('Naprej', 'sage'),
  ]))
    <nav class="mt-8" aria-label="{{ esc_attr__('Navigacija po straneh', 'sage') }}">
      {!! $pagination !!}
    </nav>
  @endif
@endsection
