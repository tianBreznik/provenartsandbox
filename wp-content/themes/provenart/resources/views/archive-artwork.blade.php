@extends('layouts.app')

@section('content')
  <div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-semibold text-provenart-ink mb-6">Inventar</h1>

    @if (! have_posts())
      <x-alert type="warning">
        {!! __('Sorry, no results were found.', 'sage') !!}
      </x-alert>
    @else
      <div class="overflow-x-auto">
        <table class="artwork-archive-table w-full min-w-[48rem] text-sm text-provenart-ink">
          <thead>
            <tr class="text-provenart-muted text-xs sm:text-sm">
              <th scope="col">{{ get_field_object('inv_nr_fzc')['label'] ?? 'inventarna številka' }}</th>
              <th scope="col">{{ get_field_object('description')['label'] ?? 'opis' }}</th>
              <th scope="col">{{ get_field_object('author')['label'] ?? 'avtor' }}</th>
              <th scope="col">{{ get_field_object('measurements')['label'] ?? 'mere' }}</th>
              <th scope="col">{{ get_field_object('dating')['label'] ?? 'datacija' }}</th>
              <th scope="col">{{ (get_field_object('provenance') ?: [])['label'] ?? 'provenienca' }}</th>
            </tr>
          </thead>
          <tbody>
            @while(have_posts()) @php(the_post())
              @include('partials.content-artwork')
            @endwhile
          </tbody>
        </table>
      </div>
    @endif

    {!! get_the_posts_navigation() !!}
  </div>
@endsection
