<?php

use App\Providers\ThemeServiceProvider;
use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
            );
        }
    });

add_action('init', function () {
    register_post_type('umetnina', [
        'labels' => [
            'name' => 'Umetnine',
            'singular_name' =>'Umetnina',
            'add_new' => 'Dodaj novo',
            'add_new_item' => 'Dodaj novo umetnino',
            'edit_item' => 'Uredi umetnino',
            'new_item' => 'Nova umetnina',
            'view_item' => 'Poglej umetnino',
            'menu_name' => 'Umetnine',
        ],
        'public' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'rewrite' => ['slug' => 'umetnine'],
    ]);
});

add_action('init', function () {
    register_post_type('raziskovalni rezultat', [
        'labels' => [
            'name' => 'Raziskovalni Rezultati',
            'singular_name' =>'Raziskovalni Rezultat',
            'add_new' => 'Dodaj nov',
            'add_new_item' => 'Dodaj nov raziskovalni rezultat',
            'edit_item' => 'Uredi raziskovalni rezultat',
            'new_item' => 'Nov raziskovalni rezultat',
            'view_item' => 'Poglej raziskovalni rezultat',
            'menu_name' => 'Raziskovalni Rezultati',
        ],
        'public' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'rewrite' => ['slug' => 'raziskovalni rezultat'],
    ]);
});



