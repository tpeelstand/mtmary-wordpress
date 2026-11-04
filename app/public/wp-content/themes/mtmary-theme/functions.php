<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

// END ENQUEUE PARENT ACTION

/**
 * Load all theme function files from /inc
 */
foreach ( glob( get_stylesheet_directory() . '/inc/*.php' ) as $file ) {
    require_once $file;
}

//** 
// Set the default template
// 
//  */
function set_default_page_template( $template ) {
    if ( get_post_type() == 'page' && empty( $template ) ) {
        $template = 'templates/simple-page.php'; 
    }
    return $template;
}
add_filter( 'default_page_template', 'set_default_page_template' );

add_filter( 'Yoast\WP\SEO\should_index_indexables', '__return_true' );
