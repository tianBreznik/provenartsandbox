@php
  $researchArchiveUrl = esc_url(get_post_type_archive_link('research_result'));
  $zrcPripisLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/zrc-sazu-pripis.svg');
  $zrcMarkLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/zrc-sazu-1.svg');
  $collaborators = [
    [
      'name' => 'Dr. Renata Komić Marn',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/renata-komic-marn-sl',
      'role' => 'vodja projekta',
    ],
    [
      'name' => 'Doc. dr. Tina Košak',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/tina-kosak-sl',
    ],
    [
      'name' => 'Izr. prof. dr. Franci Lazarini',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/franci-lazarini-sl',
    ],
    [
      'name' => 'Dr. Barbara Vodopivec',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/barbara-vodopivec-sl',
    ],
    [
      'name' => 'Jure Donša, mag.',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/jure-donsa-sl',
    ],
    [
      'name' => 'Andrea (Andrej) Furlan, mag.',
      'href' => 'https://uifs.zrc-sazu.si/sl/sodelavci/andrea-andrej-furlan-sl',
    ],
    [
      'name' => 'Red. prof. dr. Polonca Vidmar',
      'href' => 'https://ff.um.si/oseba/polonca-vidmar/',
    ],
    [
      'name' => 'Doc. ddr. Mateja Kos Zabel',
      'href' => 'https://www.nms.si/si/muzej/zaposleni/mateja-kos-zabel',
    ],
  ];
  $partnerLogos = [
    [
      'href' => 'https://www.um.si/',
      'src' => \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/univerza-v-mariboru-1.svg'),
      'alt' => 'Univerza v Mariboru',
      'width' => 164,
      'height' => 93,
    ],
    [
      'href' => 'https://www.nms.si/si/',
      'src' => \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/narodni-muzej-slovenije.svg'),
      'alt' => 'Narodni muzej Slovenije',
      'width' => 119,
      'height' => 121,
    ],
  ];
  $arisLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/aris-1.svg');
@endphp

<div class="o-projektu-aside__sections">
  <p class="o-projektu-aside__lead m-0">
    <a
      href="{{ $researchArchiveUrl }}"
      class="o-projektu-button"
    >
      <span>{{ __('Raziskovalni rezultati', 'sage') }}</span>
      <span aria-hidden="true">&rarr;</span>
    </a>
  </p>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Sodelavci', 'sage') }}</h2>
    </header>
    <ul role="list" class="o-projektu-aside__list m-0 list-none p-0">
      @foreach ($collaborators as $person)
        <li>
          <a href="{{ esc_url($person['href']) }}" class="o-projektu-aside__person-link" rel="noopener noreferrer" target="_blank">
            {{ $person['name'] }}
          </a>
          @if (! empty($person['role']))
            <br />
            <span class="text-provenart-ink">{{ $person['role'] }}</span>
          @endif
        </li>
      @endforeach
    </ul>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Kontakt', 'sage') }}</h2>
    </header>
    <address class="o-projektu-aside__address not-italic text-provenart-ink">
      <p class="m-0">
        <a href="https://www.zrc-sazu.si/sl" class="font-bold" rel="noopener noreferrer" target="_blank"><strong>ZRC SAZU</strong></a><br />
        Umetnostnozgodovinski inštitut Franceta Steleta
      </p>
      <p class="mb-0 mt-3">
        Novi trg 2<br />
        1000 Ljubljana
      </p>
      <p class="mb-0 mt-3">
        <a href="mailto:ProveNArt@zrc-sazu.si">ProveNArt@zrc-sazu.si</a>
      </p>
      <p class="mb-0 mt-4">
        <a href="https://uifs.zrc-sazu.si/sl" rel="noopener noreferrer" target="_blank">
          <img
            src="{{ esc_url($zrcPripisLogo) }}"
            width="259"
            height="63"
            class="o-projektu-aside__logo"
            alt=""
            decoding="async"
            loading="lazy"
          />
        </a>
      </p>
    </address>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Vodilni partner', 'sage') }}</h2>
    </header>
    <a href="https://www.zrc-sazu.si/sl" rel="noopener noreferrer" target="_blank">
      <img
        src="{{ esc_url($zrcMarkLogo) }}"
        width="166"
        height="50"
        class="o-projektu-aside__logo o-projektu-aside__logo--zrc-mark"
        alt="Znanstvenoraziskovalni center Slovenske akademije znanosti in umetnosti"
        decoding="async"
        loading="lazy"
      />
    </a>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Partnerji projekta', 'sage') }}</h2>
    </header>
    <ul role="list" class="o-projektu-aside__logos m-0 list-none space-y-6 p-0">
      @foreach ($partnerLogos as $partner)
        <li>
          <a href="{{ esc_url($partner['href']) }}" rel="noopener noreferrer" target="_blank">
            <img
              src="{{ esc_url($partner['src']) }}"
              alt="{{ esc_attr($partner['alt']) }}"
              width="{{ $partner['width'] }}"
              height="{{ $partner['height'] }}"
              class="o-projektu-aside__logo"
              decoding="async"
              loading="lazy"
            />
          </a>
        </li>
      @endforeach
    </ul>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Financer projekta', 'sage') }}</h2>
    </header>
    <a href="https://www.aris-rs.si/" rel="noopener noreferrer" target="_blank">
      <img
        src="{{ esc_url($arisLogo) }}"
        width="300"
        height="61"
        alt="Javna agencija za znanstvenoraziskovalno in inovacijsko dejavnost Republike Slovenije"
        class="o-projektu-aside__logo"
        decoding="async"
        loading="lazy"
      />
    </a>
  </section>
</div>
