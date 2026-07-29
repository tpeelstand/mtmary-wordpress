<?php
/**
 * MMU Navigation Walker Classes
 * Classes updated to match nav.css selectors.
 */


/* -----------------------------------------------------------------------
 * 1. Utility Nav Walker
 *    CSS targets: .utility-nav__list a
 * ----------------------------------------------------------------------- */
class MMU_Utility_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes    = empty( $item->classes ) ? array() : (array) $item->classes;
        $li_class   = 'utility-nav__item';

        // Add lang-link class for En Español (set "lang-link" in WP menu editor CSS Classes field)
        if ( in_array( 'lang-link', $classes, true ) ) {
            $li_class .= ' lang-link';
        }

        $atts           = array();
        $atts['href']   = ! empty( $item->url ) ? $item->url : '#';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }
        }

        $output .= '<li class="' . esc_attr( $li_class ) . '">';
        $output .= '<a' . $attributes . '>';
        $output .= apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '</a></li>';
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}


/* -----------------------------------------------------------------------
 * 2. Primary Nav Walker
 *    CSS targets: .primary-nav__list a
 * ----------------------------------------------------------------------- */
class MMU_Primary_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $atts           = array();
        $atts['href']   = ! empty( $item->url ) ? $item->url : '#';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }
        }

        $output .= '<li class="primary-nav__item">';
        $output .= '<a' . $attributes . '>';
        $output .= apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '</a></li>';
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}


/* -----------------------------------------------------------------------
 * 3. Overlay Nav Walker
 *    CSS targets:
 *      .overlay-nav                 — grid container (ul)
 *      .overlay-nav__column         — top-level li
 *      .overlay-nav__heading        — h3
 *      .overlay-nav__heading a      — h3 link
 *      .overlay-nav__list           — child ul
 *      .overlay-nav__item           — child li
 *      .overlay-nav__link           — child a
 * ----------------------------------------------------------------------- */
class MMU_Overlay_Nav_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        if ( $depth === 0 ) {
            // Top-level: column wrapper + heading
            $output .= '<li class="overlay-nav__column">';
            $output .= '<h3 class="overlay-nav__heading">';

            if ( ! empty( $item->url ) && '#' !== $item->url ) {
                $output .= '<a href="' . esc_url( $item->url ) . '">';
                $output .= esc_html( $item->title );
                $output .= '</a>';
            } else {
                $output .= esc_html( $item->title );
            }

            $output .= '</h3>';
            $output .= '<ul class="overlay-nav__list">';

        } else {
            // Child link
            $atts           = array();
            $atts['href']   = ! empty( $item->url ) ? $item->url : '#';
            $atts['class']  = 'overlay-nav__link';

            if ( ! empty( $item->target ) ) {
                $atts['target'] = $item->target;
            }
            if ( ! empty( $item->xfn ) ) {
                $atts['rel'] = $item->xfn;
            }

            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }

            $output .= '<li class="overlay-nav__item">';
            $output .= '<a' . $attributes . '>';
            $output .= apply_filters( 'the_title', $item->title, $item->ID );
            $output .= '</a>';
            $output .= '</li>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= '</ul>';  // close .overlay-nav__list
            $output .= '</li>'; // close .overlay-nav__column
        }
    }

    // Suppress — we open/close child <ul> manually
    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
}


/* -----------------------------------------------------------------------
 * 4. Overlay Footer Walker
 *    CSS targets: .overlay-footer-nav a, .overlay-footer-nav .lang-link a
 * ----------------------------------------------------------------------- */
class MMU_Overlay_Footer_Walker extends Walker_Nav_Menu {

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes  = empty( $item->classes ) ? array() : (array) $item->classes;
        $li_class = 'overlay-footer-nav__item';

        if ( in_array( 'lang-link', $classes, true ) ) {
            $li_class .= ' lang-link';
        }

        $atts           = array();
        $atts['href']   = ! empty( $item->url ) ? $item->url : '#';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
            }
        }

        $output .= '<li class="' . esc_attr( $li_class ) . '">';
        $output .= '<a' . $attributes . '>';
        $output .= apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '</a></li>';
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}