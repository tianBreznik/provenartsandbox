<?php

namespace App;

add_action('init', function () {
    register_post_type('artwork', [
        'labels' => [
            'name' => 'Artworks',
            'singular_name' => 'Artwork',
            'add_new' => 'Dodaj novo',
            'add_new_item' => 'Dodaj novo umetnino',
            'edit_item' => 'Uredi umetnino',
            'new_item' => 'Nova umetnina',
            'view_item' => 'Poglej umetnino',
            'menu_name' => 'Umetnine',
        ],
        'public' => true,
        'has_archive' => 'inventar',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'umetnina', 'with_front' => false],
    ]);

    register_post_type('research_result', [
        'labels' => [
            'name' => 'Research Results',
            'singular_name' => 'Research Result',
            'add_new' => 'Dodaj nov',
            'add_new_item' => 'Dodaj nov raziskovalni rezultat',
            'edit_item' => 'Uredi raziskovalni rezultat',
            'new_item' => 'Nov raziskovalni rezultat',
            'view_item' => 'Poglej raziskovalni rezultat',
            'menu_name' => 'Raziskovalni Rezultati',
        ],
        'public' => true,
        'has_archive' => 'raziskovalni-rezultati',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'raziskovalni-rezultat', 'with_front' => false],
    ]);
});
