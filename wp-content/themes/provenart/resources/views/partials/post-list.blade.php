<h1 class="font-bold m-0 -ml-52 uppercase text-2xl font-mono">Aktivnosti</h1>

@if (! have_posts())
  <x-alert type="warning">
    {!! __('Sorry, no results were found.', 'sage') !!}
  </x-alert>
@else
  <ul class="post-list m-0 list-none border-b border-provenart-ink pt-12">
    @while (have_posts())
      @php(the_post())
      @include('partials.post-list-item')
    @endwhile
  </ul>

  {!! get_the_posts_navigation() !!}
@endif
