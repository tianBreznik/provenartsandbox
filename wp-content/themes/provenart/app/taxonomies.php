<?php

namespace App;

add_action('init', function() {

    register_taxonomy('iconography', ['artwork'], [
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

    register_taxonomy('current_storage', ['artwork'], [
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

    register_taxonomy('technique', ['artwork'], [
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

    register_taxonomy('material', ['artwork'], [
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

    register_taxonomy('submited_for', ['artwork'], [
        'labels' => [
            'name' => 'oddano za',
            'singular_name' => 'oddano za',
            'menu_name' => 'oddano za',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'oddano_za',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('meant_for', ['artwork'], [
        'labels' => [
            'name' => 'namenjeno za',
            'singular_name' => 'namenjeno za',
            'menu_name' => 'namenjeno za',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'namenjeno_za',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('fzc_storage', ['artwork'], [
        'labels' => [
            'name' => 'FZC skladišča',
            'singular_name' => 'FZC skladišče',
            'menu_name' => 'FZC skladišča',
        ],
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => false,
        'show_in_nav_menus' => false,
        'query_var' => true,
        'rewrite' => [
            'slug' => 'fzc_skladisce',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('research_category', ['research_result'], [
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
            'slug' => 'vrsta-raziskave',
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
