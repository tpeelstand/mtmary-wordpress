<?php
function mytheme_enqueue_assets() {

    $css_dir = get_stylesheet_directory() . '/dist/';
    $css_uri = get_stylesheet_directory_uri() . '/dist/';

    $js_dir  = get_stylesheet_directory() . '/dist/js/';
    $js_uri  = get_stylesheet_directory_uri() . '/dist/js/';

    // Enqueue the compiled main.css
    $main_css = $css_dir . 'main.css';
    if ( file_exists( $main_css ) ) {
        $version = filemtime( $main_css );
        wp_enqueue_style( 'main-style', $css_uri . 'main.css', array( 'generate-style' ), $version );
    }

    // Get all .min.js files in the dist/js folder
    $scripts = glob( $js_dir . '*.min.js' );

    if ( $scripts ) {
        foreach ( $scripts as $script ) {
            $filename = basename( $script );
            $handle   = 'child-' . str_replace( '.min.js', '', $filename );
            $version  = filemtime( $script );

            wp_enqueue_script( $handle, $js_uri . $filename, array(), $version, true );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_assets' );