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
 * Filter dropdowns for inventar: ACF taxonomy fields + terms used on published artworks.
 *
 * @return list<array{taxonomy: string, label: string, terms: list<\WP_Term>}>
 */
function artwork_inventar_filter_fields(): array
{
    $artworkIds = get_posts([
        'post_type' => 'artwork',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids',
        'no_found_rows' => true,
    ]);

    $fields = [];

    foreach (acf_get_field_groups(['post_type' => 'artwork']) as $group) {
        foreach (acf_get_fields($group['key']) ?: [] as $field) {
            if (($field['type'] ?? '') !== 'taxonomy') {
                continue;
            }

            $taxonomy = $field['taxonomy'] ?? '';

            if ($taxonomy === '' || ! taxonomy_exists($taxonomy) || isset($fields[$taxonomy])) {
                continue;
            }

            if ($artworkIds === []) {
                continue;
            }

            $terms = wp_get_object_terms($artworkIds, $taxonomy, ['orderby' => 'name']);

            if (is_wp_error($terms) || $terms === []) {
                continue;
            }

            $unique = [];
            foreach ($terms as $term) {
                $unique[$term->term_id] = $term;
            }

            $fields[$taxonomy] = [
                'taxonomy' => $taxonomy,
                'label' => $field['label'] ?? $taxonomy,
                'terms' => array_values($unique),
            ];
        }
    }

    return array_values($fields);
}

/**
 * @return list<string>
 */
function artwork_inventar_filter_taxonomies(): array
{
    return array_column(artwork_inventar_filter_fields(), 'taxonomy');
}

/**
 * Term slugs the visitor chose for one taxonomy, e.g. ?material[]=baker&material[]=papir.
 *
 * @return list<string>
 */
function artwork_inventar_selected_slugs(string $taxonomy): array
{
    if (! isset($_GET[$taxonomy])) {
        return [];
    }

    $raw = wp_unslash($_GET[$taxonomy]);
    $values = is_array($raw) ? $raw : [$raw];

    return array_values(array_filter(array_map('sanitize_title', $values)));
}

/**
 * WP_Query tax_query built from inventar query string.
 *
 * Multiple terms in one taxonomy: OR (IN). Multiple taxonomies: AND (relation)
 *
 * @return list<array<string, mixed>>
 */
function artwork_inventar_tax_query_from_request(): array
{
    $clauses = [];

    foreach (artwork_inventar_filter_taxonomies() as $taxonomy) {
        $slugs = artwork_inventar_selected_slugs($taxonomy);

        if ($slugs === []) {
            continue;
        }

        $clauses[] = [
            'taxonomy' => $taxonomy,
            'field' => 'slug',
            'terms' => $slugs,
            'operator' => 'IN',
        ];
    }

    if ($clauses === []) {
        return [];
    }

    if (count($clauses) > 1) {
        return array_merge(['relation' => 'AND'], $clauses);
    }

    return $clauses;
}

/**
 * On /inventar/, narrow the main artwork query when filter query params are present.
 */
add_action('pre_get_posts', function (\WP_Query $query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if (! $query->is_post_type_archive('artwork')) {
        return;
    }

    $tax_query = artwork_inventar_tax_query_from_request();

    if ($tax_query !== []) {
        $query->set('tax_query', $tax_query);
    }
});
