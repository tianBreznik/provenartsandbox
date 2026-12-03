<?php

namespace App;

add_action('init', function () {
    register_post_type('umetnina', [
        'labels' => [
            'name' => 'Umetnine',
            'singular_name' => 'Umetnina',
            'add_new' => 'Dodaj novo',
            'add_new_item' => 'Dodaj novo umetnino',
            'edit_item' => 'Uredi umetnino',
            'new_item' => 'Nova umetnina',
            'view_item' => 'Poglej umetnino',
            'menu_name' => 'Umetnine',
        ],
        'public' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'umetnine'],
    ]);

    register_post_type('raz_rezultat', [
        'labels' => [
            'name' => 'Raziskovalni Rezultati',
            'singular_name' => 'Raziskovalni Rezultat',
            'add_new' => 'Dodaj nov',
            'add_new_item' => 'Dodaj nov raziskovalni rezultat',
            'edit_item' => 'Uredi raziskovalni rezultat',
            'new_item' => 'Nov raziskovalni rezultat',
            'view_item' => 'Poglej raziskovalni rezultat',
            'menu_name' => 'Raziskovalni Rezultati',
        ],
        'public' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'rewrite' => ['slug' => 'raziskovalni-rezultati'],
    ]);
});