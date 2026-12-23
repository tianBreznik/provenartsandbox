@extends('layouts.app')

@section('content')
  <div class="w-full">
    <h1 class="text-3xl font-semibold text-provenart-ink mb-6 pl-2">Inventar</h1>
    <div class="grid grid-cols-2 pl-2">
      <div class="py-1.5">
        <p>Inventar je seznam slik, ki so bile med letoma 1945 in 1951 hranjene in evidentirane v Federalnem zbirnem centru v Ljubljani.</p>
        <p class="mt-8">
          <a
            href="{{ esc_url(get_post_type_archive_link('research_result')) }}"
            class="provenart-btn-hover-scale inline-flex rounded-lg bg-black px-3 py-1.5 text-sm text-white font-medium"
          >
            Več o inventarju
          </a>
        </p>
      </div>
      <div class="py-1.5">
        <p>V katalogu so posamezne slike na podlagi dosedanjih raziskav in analiz virov natančneje predstavljene.</p>
        <p class="mt-8">
          <a
            href="{{ esc_url(get_post_type_archive_link('research_result')) }}"
            class="provenart-btn-hover-scale inline-flex rounded-lg bg-black px-3 py-1.5 text-sm text-amber-50 font-medium"
          >
            Več o katalogu
          </a>
        </p>
      </div>
    </div>

    @include('partials.artwork-inventar-filters')

    <div id="inventar-results" aria-live="polite">
      @if (! have_posts())
        <x-alert type="warning">
          {!! __('Sorry, no results were found.', 'sage') !!}
        </x-alert>
      @else
        <div class="overflow-x-auto">
          <table class="artwork-archive-table w-full min-w-[48rem] text-sm text-provenart-ink">
            <thead>
              <tr class="text-provenart-ink text-xs uppercase font-mono">
                <th class="font-extrabold" scope="col">{{ get_field_object('inv_nr_fzc')['label'] ?? 'inventarna številka' }}</th>
                <th class="font-extrabold" scope="col">{{ get_field_object('description')['label'] ?? 'opis' }}</th>
                <th class="font-extrabold" scope="col">{{ get_field_object('author')['label'] ?? 'avtor' }}</th>
                <th class="font-extrabold" scope="col">{{ get_field_object('measurements')['label'] ?? 'mere' }}</th>
                <th class="font-extrabold" scope="col">{{ get_field_object('dating')['label'] ?? 'datacija' }}</th>
                <th class="font-extrabold" scope="col">{{ (get_field_object('provenance') ?: [])['label'] ?? 'provenienca' }}</th>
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

      @include('partials.archive-pagination')
    </div>
  </div>
@endsection
