<?php

namespace App;

add_action('init', function() {

    register_taxonomy('iconography', ['umetnina'], [
        'labels' => [
            'name' => 'ikonografije',
            'singular_name' => 'ikonografija',
            'menu_name' => 'ikonografije',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'ikonografije',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('current_storage', ['umetnina'], [
        'labels' => [
            'name' => 'sedanja hranišča',
            'singular_name' => 'sedanje hranišče',
            'menu_name' => 'sedanja hranišča',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'sedanja_hranisca',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('techniques', ['umetnina'], [
        'labels' => [
            'name' => 'tehnike',
            'singular_name' => 'tehnika',
            'menu_name' => 'tehnike',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'tehnike',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('material', ['umetnina'], [
        'labels' => [
            'name' => 'materiali',
            'singular_name' => 'material',
            'menu_name' => 'materiali',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'material',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('previous_storage', ['umetnina'], [
        'labels' => [
            'name' => 'nekdanja hranišča',
            'singular_name' => 'nekdanje hranišče',
            'menu_name' => 'nekdanja hranišča',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'nekdanja_hranišča',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('research_category', ['raz_rezultat'], [
        'labels' => [
            'name' => 'vrsta raziskave',
            'singular_name' => 'vrsta raziskave',
            'menu_name' => 'vrsta raziskave',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'vrsta raziskave',
            'with_front' => false,
        ],
    ]);

//    register_taxonomy('intended_for', ['umetnina'], [
//        'labels' => [
//            'name' => 'namenjeno za',
//            'singular_name' => 'nekdanja hranišča',
//            'menu_name' => 'nekdanja hranišča',
//        ],
//        'hierarchical' => true,
//        'public' => true,
//        'show_ui' => true,
//        'show_in_rest' => false,
//        'show_in_nav_menus' => false,
//        'query_var' => true,
//        'rewrite' => [
//            'slug' => 'namenjeno_za',
//            'with_front' => false,
//        ],
//    ]);

});
