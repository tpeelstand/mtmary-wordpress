<?php
/**
 * Remove GeneratePress registered nav menu locations
 */
function mmu_remove_generatepress_menus() {
    unregister_nav_menu( 'primary' );
    unregister_nav_menu( 'secondary' );
    unregister_nav_menu( 'mobile-menu' );
}
add_action( 'init', 'mmu_remove_generatepress_menus', 20 );

/**
 * Register Navigation Menus
 */
function mmu_register_nav_menus() {
    register_nav_menus( array(
        'utility-nav'    => __( 'Utility Navigation', 'mmu' ),
        'primary-nav'    => __( 'Primary Navigation (Desktop)', 'mmu' ),
        'overlay-nav'    => __( 'Overlay / Mega Menu Navigation', 'mmu' ),
        'overlay-footer' => __( 'Overlay Footer Navigation', 'mmu' ),
        'footer-cta'           => __( 'Footer CTA Buttons',      'mtmary-theme' ),
        'footer-nav-1'         => __( 'Footer Nav Column 1',     'mtmary-theme' ),
        'footer-nav-2'         => __( 'Footer Nav Column 2',     'mtmary-theme' ),
        'footer-social'        => __( 'Footer Social Icons',     'mtmary-theme' ),
    ) );
}
add_action( 'init', 'mmu_register_nav_menus' );

function mytheme_customizer( $wp_customize ) {
    $wp_customize->add_setting( 'footer_address' );
    $wp_customize->add_control( 'footer_address', array(
        'label'   => 'Footer Address',
        'section' => 'title_tagline',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'footer_phone' );
    $wp_customize->add_control( 'footer_phone', array(
        'label'   => 'Footer Phone Number',
        'section' => 'title_tagline',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'mytheme_customizer' );

function mtmary_logo_setup() {
    add_theme_support( 'custom-logo', [
        'height'      => 100,
        'width'       => 100,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
}
add_action( 'after_setup_theme', 'mtmary_logo_setup' );

error_log( 'menus.php is loading' );
?>