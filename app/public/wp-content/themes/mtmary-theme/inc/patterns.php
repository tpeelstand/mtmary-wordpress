<?php
/**
 * Pattern Registration
 * File location: /your-child-theme/inc/patterns.php
 */

// ── Register custom pattern category ────────────────────────
add_action( 'init', function() {
    register_block_pattern_category( 'mtmary', [
        'label' => __( 'Mount Mary', 'mtmary-theme' ),
    ] );
} );

// ── Register patterns ────────────────────────────────────────
add_action( 'init', function() {

    // Full Width Banner
    ob_start();
    include get_stylesheet_directory() . '/patterns/full-width-banner.php';
    $full_width_banner = ob_get_clean();

    register_block_pattern(
        'mtmary/full-width-banner',
        [
            'title'       => __( 'Full Width Banner', 'mtmary-theme' ),
            'description' => __( 'Full-width hero banner with background image, headline, sub-headline, and 2 CTA buttons.', 'mtmary-theme' ),
            'categories'  => [ 'mtmary' ],
            'keywords'    => [ 'banner', 'hero', 'full width', 'image', 'cta', 'buttons' ],
            'content'     => $full_width_banner,
        ]
    );

} );