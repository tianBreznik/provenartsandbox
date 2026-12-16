<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Artwork taxonomies used for inventar filters and artwork_search term matching.
 *
 * @return list<string>
 */
function artwork_inventar_filter_taxonomies(): array
{
    return get_object_taxonomies('artwork');
}

/**
 * Inventar taxonomy filters: registered labels + non-empty terms (get_terms).
 *
 * @return list<array{taxonomy: string, label: string, terms: list<\WP_Term>}>
 */
function artwork_inventar_filters(): array
{
    $filters = [];

    foreach (artwork_inventar_filter_taxonomies() as $taxonomy) {
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => true,
            'orderby' => 'name',
        ]);

        if (is_wp_error($terms) || $terms === []) {
            continue;
        }

        $object = get_taxonomy($taxonomy);

        $filters[] = [
            'taxonomy' => $taxonomy,
            'label' => $object->labels->singular_name ?? $taxonomy,
            'terms' => $terms,
        ];
    }

    return $filters;
}

/**
 * Term slugs the visitor chose for one taxonomy, e.g. ?material[]=baker&material[]=papir.
 *
 * @return list<string>
 */
function artwork_inventar_selected_slugs(string $taxonomy): array
{
    $object = get_taxonomy($taxonomy);

    if (! $object instanceof \WP_Taxonomy || ! $object->query_var) {
        return [];
    }

    $key = is_string($object->query_var) ? $object->query_var : $taxonomy;

    if (! isset($_GET[$key])) {
        return [];
    }

    $raw = wp_unslash($_GET[$key]);
    $values = is_array($raw) ? $raw : [$raw];

    return array_values(array_filter(array_map('sanitize_title', $values)));
}

/**
 * Inventar search string from ?artwork_search= (same param as the reference inventar UI).
 */
function artwork_inventar_search_from_request(): string
{
    if (! isset($_GET['artwork_search'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['artwork_search']));
}

/**
 * Core WP_Query meta_query: OR match across inventar ACF meta keys (stored as post meta).
 *
 * @return list<array<string, mixed>>
 */
function artwork_inventar_search_meta_query(string $search): array
{
    $clauses = [];

    foreach (
        [
            'inv_nr_fzc',
            'author',
            'description',
            'measurements',
            'dating',
            'former_owner',
            'provenance',
        ] as $key
    ) {
        $clauses[] = [
            'key' => $key,
            'value' => $search,
            'compare' => 'LIKE',
        ];
    }

    return array_merge(['relation' => 'OR'], $clauses);
}

/**
 * Published artwork IDs matching artwork_search (inventar meta OR assigned filter taxonomy terms).
 *
 * Uses WP_Query + get_terms(); main query uses post__in so meta matches OR term-name matches combine.
 *
 * @return list<int>
 */
function artwork_inventar_search_post_ids(string $search): array
{
    $ids = get_posts([
        'post_type' => 'artwork',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'no_found_rows' => true,
        'meta_query' => artwork_inventar_search_meta_query($search),
    ]);

    $taxonomies = artwork_inventar_filter_taxonomies();

    if ($taxonomies === []) {
        return array_map('intval', $ids);
    }

    $terms = get_terms([
        'taxonomy' => $taxonomies,
        'search' => $search,
        'hide_empty' => true,
    ]);

    if (is_wp_error($terms) || $terms === []) {
        return array_values(array_unique(array_map('intval', $ids)));
    }

    $by_taxonomy = [];

    foreach ($terms as $term) {
        $by_taxonomy[$term->taxonomy][] = (int) $term->term_id;
    }

    $tax_clauses = [];

    foreach ($by_taxonomy as $taxonomy => $term_ids) {
        $tax_clauses[] = [
            'taxonomy' => $taxonomy,
            'field' => 'term_id',
            'terms' => $term_ids,
            'operator' => 'IN',
        ];
    }

    $tax_query = count($tax_clauses) > 1
        ? array_merge(['relation' => 'OR'], $tax_clauses)
        : $tax_clauses;

    $ids_from_terms = get_posts([
        'post_type' => 'artwork',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'no_found_rows' => true,
        'tax_query' => $tax_query,
    ]);

    return array_values(array_unique(array_map('intval', [...$ids, ...$ids_from_terms])));
}

add_filter('query_vars', function (array $vars): array {
    $vars[] = 'artwork_search';

    return $vars;
});

/**
 * Inventar archive: tax filters use core parse_tax_query (taxonomy query_var). Clear is_tax so
 * archive-artwork and inventar body/nav context win over taxonomy template conditionals.
 */
add_action('pre_get_posts', function (\WP_Query $query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if (! $query->is_post_type_archive('artwork')) {
        return;
    }

    $query->is_tax = false;
});

/**
 * Inventar archive: ?artwork_search= narrows the main query (meta + taxonomy term names).
 */
add_action('pre_get_posts', function (\WP_Query $query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if (! $query->is_post_type_archive('artwork')) {
        return;
    }

    $search = artwork_inventar_search_from_request();

    if ($search === '') {
        return;
    }

    $ids = artwork_inventar_search_post_ids($search);
    $query->set('post__in', $ids !== [] ? $ids : [0]);
});

add_filter('body_class', function (array $classes): array {
    if (is_page('o-projektu')) {
        $classes[] = 'o-projektu';
        $classes[] = 'page-o-projektu';
    }

    return $classes;
});

add_action('pre_get_posts', function (\WP_Query $query): void {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if (! $query->is_post_type_archive('research_result')) {
        return;
    }

    $slug = isset($_GET['research_category'])
        ? sanitize_title(wp_unslash((string) $_GET['research_category']))
        : '';

    if ($slug === '') {
        return;
    }

    $query->set('tax_query', [
        [
            'taxonomy' => 'research_category',
            'field' => 'slug',
            'terms' => [$slug],
        ],
    ]);
});
