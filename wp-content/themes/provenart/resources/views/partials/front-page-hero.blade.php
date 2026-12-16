@php
  $heroImage = \Illuminate\Support\Facades\Vite::asset('resources/images/zapiski.jpg');
@endphp

<header class="front-hero">
  <div class="front-hero__stage">
    <div class="front-hero__text">
      <div class="front-hero__title-box">
        <h1 class="front-hero__title">{{ __('Provenienca umetnin', 'sage') }}</h1>
      </div>

      <div class="front-hero__subtitle-box">
        <p class="front-hero__subtitle">
          {{ __('Nacionalizacija in muzealizacija umetnostnih zbirk na Slovenskem v luči raziskav provenience', 'sage') }}
        </p>
      </div>
    </div>

    <img
      class="front-hero__image"
      src="{{ $heroImage }}"
      alt="{{ esc_attr__('Zapis v inventarni knjigi', 'sage') }}"
      width="1411"
      height="717"
      decoding="async"
      fetchpriority="high"
    />
  </div>
</header>