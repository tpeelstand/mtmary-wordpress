<?php
// Force full-width layout and remove sidebar on all pages
add_filter( 'body_class', function( $classes ) {
    $classes[] = 'full-width-content';
    $classes[] = 'no-sidebar';
    return $classes;
});

// Prevent sidebar from rendering
add_filter( 'generate_show_right_sidebar', '__return_false' );
add_filter( 'generate_show_left_sidebar', '__return_false' );


?>