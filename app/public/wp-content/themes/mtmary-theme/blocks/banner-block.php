<?php
/**
 * Banner Block
 *
 * File location: /mtmary-theme/blocks/banner-block.php
 * Fields managed via ACF UI — field group location set to block: acf/banner
 *
 * Requires: Advanced Custom Fields Pro 5.8+
 */

// ──────────────────────────────────────────────
// 1. Register the block with ACF
// ──────────────────────────────────────────────
add_action( 'acf/init', 'register_banner_block' );
function register_banner_block() {

    if ( ! function_exists( 'acf_register_block_type' ) ) {
        return;
    }

    acf_register_block_type( [
        'name'            => 'banner',
        'title'           => __( 'Banner', 'mtmary-theme' ),
        'description'     => __( 'Flexible banner block: Hero, Secondary Hero, or Interior page banner.', 'mtmary-theme' ),
        'render_callback' => 'render_banner_block',
        'category'        => 'media',
        'icon'            => 'cover-image',
        'keywords'        => [ 'banner', 'hero', 'header', 'image' ],
        'mode'            => 'edit',
        'supports'        => [
            'align'  => false,
            'anchor' => true,
        ],
    ] );
}

// ──────────────────────────────────────────────
// 2. Render callback
// ──────────────────────────────────────────────
function render_banner_block( $block, $content = '', $is_preview = false ) {

    // ── Pull ACF fields ─────────────────────────────────────────────────────
    $style        = get_field( 'banner_style' )         ?: 'hero';
    $desktop_img  = get_field( 'desktop_image' );
    $mobile_img   = get_field( 'mobile_image' );
    $custom_alt   = get_field( 'image_alt_text' );
    $add_gradient = get_field( 'add_bottom_gradient' );
    $headline     = get_field( 'headline' );
    $subheader    = get_field( 'sub-headline' );
    $text_side    = get_field( 'text_side' )             ?: 'left';
    $add_cta      = get_field( 'add_cta_buttons' );
    $cta_buttons  = get_field( 'cta_buttons' );

    // ── Resolve image URLs ──────────────────────────────────────────────────
    $desktop_url = '';
    $mobile_url  = '';

    if ( is_array( $desktop_img ) && ! empty( $desktop_img['url'] ) ) {
        $desktop_url = esc_url( $desktop_img['url'] );
    } elseif ( is_int( $desktop_img ) && $desktop_img > 0 ) {
        $desktop_url = esc_url( wp_get_attachment_url( $desktop_img ) );
    }

    if ( is_array( $mobile_img ) && ! empty( $mobile_img['url'] ) ) {
        $mobile_url = esc_url( $mobile_img['url'] );
    } elseif ( is_int( $mobile_img ) && $mobile_img > 0 ) {
        $mobile_url = esc_url( wp_get_attachment_url( $mobile_img ) );
    }

    if ( empty( $mobile_url ) ) {
        $mobile_url = $desktop_url;
    }

    // ── Resolve alt text ────────────────────────────────────────────────────
    $alt = '';
    if ( ! empty( $custom_alt ) ) {
        $alt = esc_attr( $custom_alt );
    } elseif ( is_array( $desktop_img ) && ! empty( $desktop_img['alt'] ) ) {
        $alt = esc_attr( $desktop_img['alt'] );
    } elseif ( $headline ) {
        $alt = esc_attr( $headline );
    }

    // ── Build CSS classes ───────────────────────────────────────────────────
    $block_classes = [
        'banner-block',
        'banner-block--' . sanitize_html_class( $style ),
    ];

    $copy_classes = [ 'banner-copy' ];
    $cta_classes  = [ 'tall-hero-cta' ];

    if ( $text_side === 'right' ) {
        $copy_classes[] = 'right';
        $cta_classes[]  = 'right';
    }

    if ( $add_gradient ) {
        $block_classes[] = 'banner-block--gradient';
    } 

    $block_id = 'banner-bg-' . $block['id'];

    // ── Section accessible name ─────────────────────────────────────────────
    $style_labels = [
        'hero'           => __( 'Hero Banner', 'mtmary-theme' ),
        'secondary_hero' => __( 'Secondary Banner', 'mtmary-theme' ),
        'interior'       => __( 'Page Banner', 'mtmary-theme' ),
    ];
    $section_label = $headline
        ? esc_attr( $headline )
        : esc_attr( $style_labels[ $style ] ?? __( 'Banner', 'mtmary-theme' ) );

    // ── EDITOR PREVIEW: Show simplified version ─────────────────────────────
    if ( $is_preview ) {
        echo '<div style="border: 2px solid #0073aa; padding: 20px; background: #f0f0f0; text-align: center;">';
        echo '<p><strong>Banner Preview:</strong> ' . esc_html( $style_labels[ $style ] ?? $style ) . '</p>';
        if ( $headline ) {
            echo '<h3>' . esc_html( $headline ) . '</h3>';
        }
        if ( $desktop_url ) {
            echo '<img src="' . esc_url( $desktop_url ) . '" style="max-width: 100%; height: auto; max-height: 300px;" alt="' . $alt . '" />';
        }
        echo '</div>';
        return;
    }

    ?>
    <?php if ( $desktop_url ) : ?>
    <style>
        #<?php echo esc_attr( $block_id ); ?> {
            background-image: url('<?php echo $mobile_url; ?>');
        }
        @media screen and (min-width: 992px) {
            #<?php echo esc_attr( $block_id ); ?> {
                background-image: url('<?php echo $desktop_url; ?>');
            }
        }
    </style>
    <?php endif; ?>

    <section class="<?php echo esc_attr( implode( ' ', $block_classes ) ); ?>"
             aria-label="<?php echo $section_label; ?>">

        <div class="banner-inner"
             id="<?php echo esc_attr( $block_id ); ?>"
             role="img"
             aria-label="<?php echo $alt; ?>">

            <?php if ( $style !== 'interior' ) : ?>
            <div class="banner-container">
                <div class="banner-row">

                    <?php if ( $headline ) : ?>
                    <div class="banner-copy-wrap">
                        <div class="<?php echo esc_attr( implode( ' ', $copy_classes ) ); ?>">
                            <h2 class="banner-block-header display-heading">
                                <?php echo esc_html( $headline ); ?>
                            </h2>
                            <?php if ( $subheader ) : ?>
                                <p><?php echo esc_html( $subheader ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $add_cta && is_array( $cta_buttons ) && ! empty( $cta_buttons ) ) : ?>
                    <div class="home-cta-row">
                        <div class="<?php echo esc_attr( implode( ' ', $cta_classes ) ); ?>">
                            <ul class="tall-hero-cta-list" aria-label="<?php esc_attr_e( 'Call to action buttons', 'mtmary-theme' ); ?>">
                                <?php foreach ( $cta_buttons as $btn ) :

                                    if ( ! is_array( $btn ) ) continue;

                                    $label   = esc_html( $btn['button_label'] ?? '' );
                                    $btn_cls = esc_attr( $btn['button_style'] ?? 'ghost' );
                                    $new_tab = ! empty( $btn['open_in_new_tab'] );
                                    $target  = $new_tab ? '_blank' : '_self';
                                    $rel     = $new_tab ? 'noopener noreferrer' : '';

                                    $internal = $btn['internal_link'] ?? [];
                                    $external = $btn['external_link'] ?? '';

                                    if ( is_array( $internal ) && ! empty( $internal['url'] ) ) {
                                        $url = esc_url( $internal['url'] );
                                        if ( ! empty( $internal['target'] ) ) {
                                            $target = esc_attr( $internal['target'] );
                                            $rel    = '_blank' === $target ? 'noopener noreferrer' : '';
                                        }
                                    } else {
                                        $url = esc_url( $external );
                                    }

                                    if ( ! $url || ! $label ) continue;
                                ?>
                                <li>
                                    <a class="btn <?php echo $btn_cls; ?>"
                                       href="<?php echo $url; ?>"
                                       target="<?php echo $target; ?>"
                                       <?php if ( $new_tab ) : ?>aria-label="<?php echo esc_attr( $label ); ?> <?php esc_attr_e( '(opens in new tab)', 'mtmary-theme' ); ?>"<?php endif; ?>
                                       <?php if ( $rel ) : ?>rel="<?php echo esc_attr( $rel ); ?>"<?php endif; ?>>
                                        <?php echo $label; ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>

                </div><!-- /.banner-row -->
            </div><!-- /.banner-container -->
            <?php endif; ?>

        </div><!-- /.banner-inner -->

    </section><!-- /.banner-block -->
    <?php
}