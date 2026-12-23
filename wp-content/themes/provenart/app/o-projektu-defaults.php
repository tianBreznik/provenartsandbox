<?php

namespace App;

/**
 * Default sidebar content for O projektu when ACF rows are empty (first install / before sync).
 *
 * @return list<array{name: string, link: string, role?: string}>
 */
function o_projektu_default_collaborators(): array
{
    return [
        [
            'name' => 'Dr. Renata Komić Marn',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/renata-komic-marn-sl',
            'role' => 'vodja projekta',
        ],
        [
            'name' => 'Doc. dr. Tina Košak',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/tina-kosak-sl',
        ],
        [
            'name' => 'Izr. prof. dr. Franci Lazarini',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/franci-lazarini-sl',
        ],
        [
            'name' => 'Dr. Barbara Vodopivec',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/barbara-vodopivec-sl',
        ],
        [
            'name' => 'Jure Donša, mag.',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/jure-donsa-sl',
        ],
        [
            'name' => 'Andrea (Andrej) Furlan, mag.',
            'link' => 'https://uifs.zrc-sazu.si/sl/sodelavci/andrea-andrej-furlan-sl',
        ],
        [
            'name' => 'Red. prof. dr. Polonca Vidmar',
            'link' => 'https://ff.um.si/oseba/polonca-vidmar/',
        ],
        [
            'name' => 'Doc. ddr. Mateja Kos Zabel',
            'link' => 'https://www.nms.si/si/muzej/zaposleni/mateja-kos-zabel',
        ],
    ];
}

/**
 * @return list<array{link: string, logo: string, alt: string, width?: int, height?: int}>
 */
function o_projektu_default_partners(): array
{
    return [
        [
            'link' => 'https://www.um.si/',
            'logo' => \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/univerza-v-mariboru-1.svg'),
            'alt' => 'Univerza v Mariboru',
            'width' => 164,
            'height' => 93,
        ],
        [
            'link' => 'https://www.nms.si/si/',
            'logo' => \Illuminate\Support\Facades\Vite::asset('resources/images/o-projektu/narodni-muzej-slovenije.svg'),
            'alt' => 'Narodni muzej Slovenije',
            'width' => 119,
            'height' => 121,
        ],
    ];
}