<?php
/**
 * Content Cards Block
 *
 * File location: /mtmary-theme/blocks/content-cards-block.php
 * Fields managed via ACF UI — field group location set to block: acf/content-cards
 *
 * Requires: Advanced Custom Fields Pro 5.8+
 */

// ──────────────────────────────────────────────
// 1. Register the block with ACF
// ──────────────────────────────────────────────
add_action( 'acf/init', 'register_content_cards_block' );
function register_content_cards_block() {

    if ( ! function_exists( 'acf_register_block_type' ) ) {
        return;
    }

    acf_register_block_type( [
        'name'            => 'content-cards',
        'title'           => __( 'Content Cards', 'mtmary-theme' ),
        'description'     => __( 'A grid of image cards with text overlay and CTA button. 2 or 3 columns.', 'mtmary-theme' ),
        'render_callback' => 'render_content_cards_block',
        'category'        => 'media',
        'icon'            => 'grid-view',
        'keywords'        => [ 'cards', 'grid', 'image', 'content', 'promo' ],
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
function render_content_cards_block( $block, $content = '', $is_preview = false ) {

    // ── Pull ACF fields ─────────────────────────────────────────────────────
    $columns = get_field( 'columns' ) ?: '2';
    $cards   = get_field( 'cards' );

    if ( empty( $cards ) || ! is_array( $cards ) ) {
        if ( $is_preview ) {
            echo '<p style="padding:2rem;text-align:center;color:#666;">Add cards to get started.</p>';
        }
        return;
    }

    $block_classes = [
        'content-cards-block',
        'content-cards-block--cols-' . sanitize_html_class( $columns ),
    ];

    $block_id = 'content-cards-' . $block['id'];

    // ── Build inline styles for all card background images ──────────────────
    // Collecting all styles into one <style> block outside the loop is cleaner
    // and avoids repeated <style> tags which can confuse validators.
    $style_output = '';
    foreach ( $cards as $index => $card ) {
        if ( ! is_array( $card ) ) continue;
        $image   = $card['card_image'] ?? null;
        $img_url = '';
        if ( is_array( $image ) && ! empty( $image['url'] ) ) {
            $img_url = esc_url( $image['url'] );
        } elseif ( is_int( $image ) && $image > 0 ) {
            $img_url = esc_url( wp_get_attachment_url( $image ) );
        }
        if ( $img_url ) {
            $card_id       = $block_id . '-card-' . $index;
            $style_output .= '#' . esc_attr( $card_id ) . ' { background-image: url("' . $img_url . '"); }' . "\n";
        }
    }

    ?>
    <?php if ( $style_output ) : ?>
    <style><?php echo $style_output; ?></style>
    <?php endif; ?>

    <section class="<?php echo esc_attr( implode( ' ', $block_classes ) ); ?>"
             id="<?php echo esc_attr( $block_id ); ?>"
             aria-label="<?php esc_attr_e( 'Content Cards', 'mtmary-theme' ); ?>">

        <div class="content-cards-grid" role="list">

            <?php foreach ( $cards as $index => $card ) :

                if ( ! is_array( $card ) ) continue;

                // Card fields
                $image     = $card['card_image'] ?? null;
                $heading   = $card['card_heading'] ?? '';
                $text      = $card['card_text'] ?? '';
                $btn_label = $card['button_label'] ?? '';
                $btn_link  = $card['button_link'] ?? [];
                $overlay   = $card['overlay_color'] ?? 'navy';

                // Resolve image alt
                $img_alt = '';
                if ( is_array( $image ) && ! empty( $image['alt'] ) ) {
                    $img_alt = esc_attr( $image['alt'] );
                } elseif ( is_int( $image ) && $image > 0 ) {
                    $img_alt = esc_attr( get_post_meta( $image, '_wp_attachment_image_alt', true ) );
                }
                // If no alt text, use heading as fallback description for the image
                if ( empty( $img_alt ) && $heading ) {
                    $img_alt = esc_attr( $heading );
                }

                // Resolve button URL
                $btn_url    = '';
                $btn_target = '_self';
                $btn_rel    = '';
                if ( is_array( $btn_link ) && ! empty( $btn_link['url'] ) ) {
                    $btn_url    = esc_url( $btn_link['url'] );
                    $btn_target = ! empty( $btn_link['target'] ) ? esc_attr( $btn_link['target'] ) : '_self';
                    $btn_rel    = $btn_target === '_blank' ? 'noopener noreferrer' : '';
                }

                // Overlay color class
                $overlay_class = $overlay === 'blue' ? 'overlay--blue' : 'overlay--navy';

                // Card ID for bg image style
                $card_id      = $block_id . '-card-' . $index;

                // Accessible button label — appends heading to generic labels
                // e.g. "Get the Story" becomes "Get the Story: Women Who Lead"
                $btn_aria_label = $btn_label;
                if ( $heading ) {
                    $btn_aria_label = $btn_label . ': ' . $heading;
                }

            ?>
            <article class="content-card <?php echo esc_attr( $overlay_class ); ?>" role="listitem">

                <?php // Background image div — decorative, described by card heading ?>
                <div class="content-card__bg"
                     id="<?php echo esc_attr( $card_id ); ?>"
                     aria-hidden="true"></div>

                <div class="content-card__overlay">
                    <div class="content-card__body">

                        <?php if ( $heading ) : ?>
                            <h3 class="content-card__heading display-heading">
                                <?php echo esc_html( $heading ); ?>
                            </h3>
                        <?php endif; ?>

                        <?php if ( $text ) : ?>
                            <p class="content-card__text">
                                <?php echo esc_html( $text ); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( $btn_url && $btn_label ) : ?>
                            <a class="btn gold content-card__btn"
                               href="<?php echo $btn_url; ?>"
                               target="<?php echo $btn_target; ?>"
                               aria-label="<?php echo esc_attr( $btn_aria_label ); ?>"
                               <?php if ( $btn_rel ) : ?>rel="<?php echo esc_attr( $btn_rel ); ?>"<?php endif; ?>>
                                <?php echo esc_html( $btn_label ); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            </article><!-- /.content-card -->
            <?php endforeach; ?>

        </div><!-- /.content-cards-grid -->
    </section><!-- /.content-cards-block -->
    <?php
}