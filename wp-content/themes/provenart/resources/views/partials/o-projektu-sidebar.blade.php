@php
  use function App\o_projektu_default_collaborators;
  use function App\o_projektu_default_partners;

  $researchArchiveUrl = esc_url(get_post_type_archive_link('research_result'));
  $zrcPripisLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/zrc-sazu-pripis.svg');
  $zrcMarkLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/zrc-sazu-1.svg');
  $arisLogo = \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/aris-1.svg');

  $collaborators = get_field('o_projektu_collaborators');
  $collaborators = (is_array($collaborators) && $collaborators !== []) ? $collaborators : o_projektu_default_collaborators();
  $contact = is_array(get_field('o_projektu_contact')) ? get_field('o_projektu_contact') : [];
  $leadPartner = is_array(get_field('o_projektu_lead_partner')) ? get_field('o_projektu_lead_partner') : [];
  $partners = get_field('o_projektu_partners');
  $partners = (is_array($partners) && $partners !== []) ? $partners : o_projektu_default_partners();
  $funder = is_array(get_field('o_projektu_funder')) ? get_field('o_projektu_funder') : [];

  $contactInstitute = $contact['institute'] ?? '<p class="m-0"><a href="https://www.zrc-sazu.si/sl" class="font-bold" rel="noopener noreferrer" target="_blank"><strong>ZRC SAZU</strong></a><br />Umetnostnozgodovinski inštitut Franceta Steleta</p>';
  $contactAddress = $contact['address'] ?? "Novi trg 2\n1000 Ljubljana";
  $contactEmail = $contact['email'] ?? 'ProveNArt@zrc-sazu.si';
  $contactLogoLink = $contact['logo_link'] ?? 'https://uifs.zrc-sazu.si/sl';
  $contactLogo = is_array($contact['logo'] ?? null) ? $contact['logo'] : null;

  $leadPartnerLink = $leadPartner['link'] ?? 'https://www.zrc-sazu.si/sl';
  $leadPartnerLogo = is_array($leadPartner['logo'] ?? null) ? $leadPartner['logo'] : null;

  $funderLink = $funder['link'] ?? 'https://www.aris-rs.si/';
  $funderLogo = is_array($funder['logo'] ?? null) ? $funder['logo'] : null;
@endphp

<div class="o-projektu-aside__sections">
  <p class="o-projektu-aside__lead m-0">
    <a href="{{ $researchArchiveUrl }}" class="o-projektu-button">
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
        @php
          $name = is_array($person) ? ($person['name'] ?? '') : '';
          $link = is_array($person) ? ($person['link'] ?? '') : '';
          $role = is_array($person) ? ($person['role'] ?? '') : '';
        @endphp
        @if ($name && $link)
          <li>
            <a href="{{ esc_url($link) }}" class="o-projektu-aside__person-link" rel="noopener noreferrer" target="_blank">
              {{ $name }}
            </a>
            @if ($role)
              <br />
              <span class="text-provenart-ink">{{ $role }}</span>
            @endif
          </li>
        @endif
      @endforeach
    </ul>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Kontakt', 'sage') }}</h2>
    </header>
    <address class="o-projektu-aside__address not-italic text-provenart-ink">
      {!! $contactInstitute !!}
      <p class="mb-0 mt-3">{!! nl2br(e($contactAddress)) !!}</p>
      @if ($contactEmail)
        <p class="mb-0 mt-3">
          <a href="mailto:{{ esc_attr($contactEmail) }}">{{ $contactEmail }}</a>
        </p>
      @endif
      <p class="mb-0 mt-4">
        <a href="{{ esc_url($contactLogoLink) }}" rel="noopener noreferrer" target="_blank">
          <img
            src="{{ esc_url($contactLogo['url'] ?? $zrcPripisLogo) }}"
            @if ($contactLogo)
              width="{{ (int) ($contactLogo['width'] ?? 259) }}"
              height="{{ (int) ($contactLogo['height'] ?? 63) }}"
            @else
              width="259"
              height="63"
            @endif
            class="o-projektu-aside__logo"
            alt="{{ esc_attr($contactLogo['alt'] ?? '') }}"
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
    <a href="{{ esc_url($leadPartnerLink) }}" rel="noopener noreferrer" target="_blank">
      <img
        src="{{ esc_url($leadPartnerLogo['url'] ?? $zrcMarkLogo) }}"
        @if ($leadPartnerLogo)
          width="{{ (int) ($leadPartnerLogo['width'] ?? 166) }}"
          height="{{ (int) ($leadPartnerLogo['height'] ?? 50) }}"
        @else
          width="166"
          height="50"
        @endif
        class="o-projektu-aside__logo o-projektu-aside__logo--zrc-mark"
        alt="{{ esc_attr($leadPartnerLogo['alt'] ?? __('Znanstvenoraziskovalni center Slovenske akademije znanosti in umetnosti', 'sage')) }}"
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
      @foreach ($partners as $partner)
        @php
          $partnerLink = is_array($partner) ? ($partner['link'] ?? '') : '';
          $partnerLogo = is_array($partner) ? ($partner['logo'] ?? '') : '';
          $partnerAlt = is_array($partner) ? ($partner['alt'] ?? '') : '';
          $partnerWidth = is_array($partner) ? (int) ($partner['width'] ?? 0) : 0;
          $partnerHeight = is_array($partner) ? (int) ($partner['height'] ?? 0) : 0;
          if (is_array($partner['logo'] ?? null)) {
            $partnerLogo = $partner['logo']['url'] ?? '';
            $partnerAlt = $partner['logo']['alt'] ?? $partnerAlt;
            $partnerWidth = (int) ($partner['logo']['width'] ?? $partnerWidth);
            $partnerHeight = (int) ($partner['logo']['height'] ?? $partnerHeight);
          }
        @endphp
        @if ($partnerLink && $partnerLogo)
          <li>
            <a href="{{ esc_url($partnerLink) }}" rel="noopener noreferrer" target="_blank">
              <img
                src="{{ esc_url($partnerLogo) }}"
                alt="{{ esc_attr($partnerAlt) }}"
                @if ($partnerWidth && $partnerHeight)
                  width="{{ $partnerWidth }}"
                  height="{{ $partnerHeight }}"
                @endif
                class="o-projektu-aside__logo"
                decoding="async"
                loading="lazy"
              />
            </a>
          </li>
        @endif
      @endforeach
    </ul>
  </section>

  <section class="o-projektu-aside__section">
    <header class="o-projektu-aside__section-header">
      <h2 class="o-projektu-aside__section-title">{{ __('Financer projekta', 'sage') }}</h2>
    </header>
    <a href="{{ esc_url($funderLink) }}" rel="noopener noreferrer" target="_blank">
      <img
        src="{{ esc_url($funderLogo['url'] ?? $arisLogo) }}"
        @if ($funderLogo)
          width="{{ (int) ($funderLogo['width'] ?? 300) }}"
          height="{{ (int) ($funderLogo['height'] ?? 61) }}"
        @else
          width="300"
          height="61"
        @endif
        alt="{{ esc_attr($funderLogo['alt'] ?? __('Javna agencija za znanstvenoraziskovalno in inovacijsko dejavnost Republike Slovenije', 'sage')) }}"
        class="o-projektu-aside__logo"
        decoding="async"
        loading="lazy"
      />
    </a>
  </section>
</div>