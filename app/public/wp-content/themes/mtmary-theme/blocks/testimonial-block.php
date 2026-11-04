<?php
/**
 * Testimonial Block
 *
 * File location: /your-theme/blocks/testimonial-block.php
 * Fields managed via ACF UI — field group location set to block: acf/testimonial-block
 *
 * Requires: Advanced Custom Fields Pro 5.8+
 */

// ──────────────────────────────────────────────
// 1. Register the block with ACF
// ──────────────────────────────────────────────
add_action( 'acf/init', 'register_testimonial_block' );
function register_testimonial_block() {

    if ( ! function_exists( 'acf_register_block_type' ) ) {
        return;
    }

    acf_register_block_type( [
        'name'            => 'testimonial-block',
        'title'           => __( 'Testimonial Carousel', 'mtmary-theme' ),
        'description'     => __( 'Testimonial carousel that auto-rotates every 10 seconds', 'mtmary-theme' ),
        'render_callback' => 'render_testimonial_block',
        'category'        => 'common',
        'icon'            => 'format-quote',
        'keywords'        => [ 'testimonial', 'quote', 'carousel', 'slider' ],
        'mode'            => 'preview',
        'supports'        => [
            'align'  => false,
            'anchor' => true,
        ],
    ] );
}


// ──────────────────────────────────────────────
// 2. Render callback
// ──────────────────────────────────────────────
function render_testimonial_block( $block, $content = '', $is_preview = false ) {

    $testimonials = get_field( 'testimonials' );

    if ( ! $testimonials || empty( $testimonials ) ) {
        echo '<p>' . esc_html__( 'No testimonials added yet.', 'mtmary-theme' ) . '</p>';
        return;
    }

    // Generate unique IDs for this block instance
    $block_id  = 'testimonial-block-' . $block['id'];
    $slides_id = 'testimonial-slides-' . $block['id'];
    $total     = count( $testimonials );

    ?>

    <section class="testimonial-block" id="<?php echo esc_attr( $block_id ); ?>">
        <div class="testimonial-container">

            <!-- Slides Wrapper: the carousel region itself -->
            <div
                class="testimonial-slides"
                id="<?php echo esc_attr( $slides_id ); ?>"
                data-block-id="<?php echo esc_attr( $block_id ); ?>"
                role="region"
                aria-roledescription="carousel"
                aria-label="<?php esc_attr_e( 'Testimonials', 'mtmary-theme' ); ?>"
                aria-live="polite"
            >

                <?php foreach ( $testimonials as $index => $testimonial ) :
                    $image        = $testimonial['image'];
                    $position     = $testimonial['image_position'] ?? 'left';
                    $is_active    = $index === 0;
                    $active_class = $is_active ? 'active' : '';
                    $slide_id     = $slides_id . '-slide-' . $index;
                ?>

                    <article
                        class="testimonial-slide <?php echo esc_attr( $active_class ); ?>"
                        id="<?php echo esc_attr( $slide_id ); ?>"
                        data-slide-index="<?php echo esc_attr( $index ); ?>"
                        role="group"
                        aria-roledescription="<?php esc_attr_e( 'slide', 'mtmary-theme' ); ?>"
                        aria-label="<?php
                            printf(
                                /* translators: 1: current slide number, 2: total number of slides */
                                esc_attr__( 'Testimonial %1$d of %2$d', 'mtmary-theme' ),
                                $index + 1,
                                $total
                            );
                        ?>"
                        aria-hidden="<?php echo $is_active ? 'false' : 'true'; ?>"
                    >

                        <div class="testimonial-content" data-position="<?php echo esc_attr( $position ); ?>">

                            <!-- Image -->
                            <?php if ( $image ) : ?>
                                <figure class="testimonial-image">
                                    <img
                                        src="<?php echo esc_url( $image['url'] ); ?>"
                                        alt="<?php echo esc_attr( $testimonial['name'] ); ?>"
                                        width="<?php echo esc_attr( $image['width'] ); ?>"
                                        height="<?php echo esc_attr( $image['height'] ); ?>"
                                        class="testimonial-img"
                                    >
                                </figure>
                            <?php endif; ?>

                            <!-- Quote Section -->
                            <div class="testimonial-text">

                                <!-- Quote -->
                                <?php if ( $testimonial['quote'] ) : ?>
                                    <blockquote class="testimonial-quote">
                                        <span class="quote-mark quote-mark-open" aria-hidden="true">"</span>
                                        <?php echo wp_kses_post( $testimonial['quote'] ); ?>
                                        <span class="quote-mark quote-mark-close" aria-hidden="true">"</span>
                                    </blockquote>
                                <?php endif; ?>

                                <!-- Author Info -->
                                <div class="testimonial-author">
                                    <?php if ( $testimonial['name'] ) : ?>
                                        <h3 class="author-name"><?php echo esc_html( $testimonial['name'] ); ?></h3>
                                    <?php endif; ?>

                                    <?php if ( $testimonial['program'] ) : ?>
                                        <p class="author-program"><?php echo esc_html( $testimonial['program'] ); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </article>

                <?php endforeach; ?>
            </div>

                        <!-- Navigation -->
            <?php if ( $total > 1 ) : ?>
                <div class="testimonial-nav">
                    <button
                        class="testimonial-nav-btn testimonial-nav-prev"
                        aria-label="<?php esc_attr_e( 'Previous testimonial', 'mtmary-theme' ); ?>"
                        aria-controls="<?php echo esc_attr( $slides_id ); ?>"
                    >
                        <span aria-hidden="true">&lsaquo;</span>
                    </button>
                    <button
                        class="testimonial-nav-btn testimonial-nav-next"
                        aria-label="<?php esc_attr_e( 'Next testimonial', 'mtmary-theme' ); ?>"
                        aria-controls="<?php echo esc_attr( $slides_id ); ?>"
                    >
                        <span aria-hidden="true">&rsaquo;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Indicators (optional) -->
            <?php if ( $total > 1 ) : ?>
                <div
                    class="testimonial-indicators"
                    role="group"
                    aria-label="<?php esc_attr_e( 'Choose testimonial to display', 'mtmary-theme' ); ?>"
                >
                    <?php foreach ( $testimonials as $index => $testimonial ) :
                        $is_active    = $index === 0;
                        $active_class = $is_active ? 'active' : '';
                        $slide_id     = $slides_id . '-slide-' . $index;
                    ?>
                        <button
                            class="indicator <?php echo esc_attr( $active_class ); ?>"
                            data-slide-index="<?php echo esc_attr( $index ); ?>"
                            aria-label="<?php printf( esc_attr__( 'Go to testimonial %d', 'mtmary-theme' ), esc_attr( $index + 1 ) ); ?>"
                            aria-current="<?php echo $is_active ? 'true' : 'false'; ?>"
                            aria-controls="<?php echo esc_attr( $slide_id ); ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php
}