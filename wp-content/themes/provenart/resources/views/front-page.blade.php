@extends('layouts.app')

@section('content')
  @include('partials.front-page-hero')

  <section class="front-page-intro" aria-labelledby="front-page-intro-heading">
    <h2 id="front-page-intro-heading" class="front-page-intro__title">
      {{ __('Zakaj raziskujemo izvor umetnin?', 'sage') }}
    </h2>
    <p>
      {{ __('Vsaka umetnina nosi zgodbo o svojem izvoru, lastnikih, poteh in okoliščinah, ki so jo pripeljale do sedanjega hranišča. Z raziskovanjem provenience želimo te zgodbe razkriti, preveriti zgodovino pridobivanja in razumeti, kaj se je z umetninami dogajalo v prelomnih obdobjih 20. stoletja. S tem prispevamo k bolj odgovornemu upravljanju, varovanju in predstavljanju umetnostne dediščine ter k njenemu vračanju v zgodovinski kontekst.', 'sage') }}
    </p>
  </section>

  @include('partials.front-page-inventar-shortcuts')

  @include('partials.front-page-zadnje-aktivnosti')
@endsection
