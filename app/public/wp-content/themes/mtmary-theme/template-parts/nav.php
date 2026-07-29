<?php
/**
 * template-parts/nav.php
 * Layout: logo left | utility top-right / primary nav bottom-right
 */
?>

<!-- =================================================================
         Translate Widget (static — no WP menu needed)
    ================================================================== -->
    <div id="translate_wrapper">
        <div id="translate_tab">
            <span class="translate_text">
                <i class="fa-solid fa-globe"></i>Translate
            </span>
        </div>
        <div id="translate_panel">
            <span class="select_heading">Select your language.</span>
            <div id="google_translate_element"></div>
        </div>
    </div>

    <script>
        document.getElementById('translate_tab').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('translate_panel').classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!document.getElementById('translate_panel').contains(e.target)) {
                document.getElementById('translate_panel').classList.remove('open');
            }
        });
        if (window.location.pathname.indexOf('/es/') !== -1) {
            document.addEventListener('DOMContentLoaded', function() {
                var h1 = document.querySelector('h1');
                if (h1) { h1.classList.add('notranslate'); }
            });
        }
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) { window.location.reload(); }
        });
    </script>


<!-- =================================================================
     OVERLAY — full screen mega menu
================================================================== -->
<div aria-label="Navigation Menu" aria-modal="true" class="overlay" id="myNav" role="dialog">
    <div class="overlay-content">

        <!-- Overlay Header: logo + utility links + close -->
        <nav class="overlay-header" aria-label="Overlay header navigation">
            <div class="overlay-header__inner">

                <a class="nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php if ( has_custom_logo() ) : the_custom_logo();
                    else : ?><span class="site-name"><?php bloginfo( 'name' ); ?></span>
                    <?php endif; ?>
                </a>

                <?php wp_nav_menu( array(
                    'theme_location' => 'utility-nav',
                    'container'      => false,
                    'items_wrap'     => '<ul class="utility-nav__list">%3$s</ul>',
                    'walker'         => new MMU_Utility_Nav_Walker(),
                    'fallback_cb'    => false,
                ) ); ?>

                <button aria-label="Close navigation menu"
                        class="overlay-close"
                        onclick="closeNav()"
                        type="button">Close Menu &#x2715;</button>

            </div>
        </nav>

        <!-- Mobile quick links: Apply / Visit / Give -->
        <ul class="mobile-quick-nav">
            <li><a href="<?php echo esc_url( home_url( '/admissons-and-aid/apply/apply-now.html' ) ); ?>">Apply</a></li>
            <li><a href="<?php echo esc_url( home_url( '/admissons-and-aid/visit/visit-main.html' ) ); ?>">Visit</a></li>
            <li><a href="<?php echo esc_url( home_url( '/alumni/give.html' ) ); ?>">Give</a></li>
        </ul>

        <!-- Mobile search -->
        <div class="search-container-mobile">
            <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
                <label class="sr-only" for="query_mobile">Search</label>
                <input autocomplete="off" id="query_mobile" name="s" placeholder="Search..." type="search" />
                <button aria-label="Submit search" type="submit">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>

        <!-- Mega menu -->
        <nav class="overlay-menu" aria-label="Main overlay navigation">
            <?php wp_nav_menu( array(
                'theme_location' => 'overlay-nav',
                'container'      => false,
                'items_wrap'     => '<ul class="overlay-nav">%3$s</ul>',
                'walker'         => new MMU_Overlay_Nav_Walker(),
                'fallback_cb'    => false,
                'depth'          => 2,
            ) ); ?>
        </nav>

        <!-- Overlay footer -->
        <nav class="overlay-footer" aria-label="Overlay footer navigation">
            <?php wp_nav_menu( array(
                'theme_location' => 'overlay-footer',
                'container'      => false,
                'items_wrap'     => '<ul class="overlay-footer-nav">%3$s</ul>',
                'walker'         => new MMU_Overlay_Footer_Walker(),
                'fallback_cb'    => false,
            ) ); ?>
        </nav>

    </div>
</div>


<!-- =================================================================
     MAIN NAV BAR
     Layout:
       [nav-logo-wrap]  [nav-right]
                           ├── [utility-nav]       ← top row, navy
                           └── [primary-nav-bar]   ← bottom row, blue-mid
================================================================== -->
<div class="main-nav-bar" id="mainNav">
    <div class="main-nav-bar__inner">

        <!-- LEFT: Logo -->
        <div class="nav-logo-wrap">
            <a class="nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php if ( has_custom_logo() ) : the_custom_logo();
                else : ?><span class="site-name"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>
        </div>

        <!-- RIGHT: stacked utility + primary -->
        <div class="nav-right">

            <!-- TOP ROW: utility links + search -->
            <div class="utility-nav">
                <?php wp_nav_menu( array(
                    'theme_location' => 'utility-nav',
                    'container'      => false,
                    'items_wrap'     => '<ul class="utility-nav__list">%3$s
                                             <li class="utility-nav__item search-item">
                                                 <div class="search-container" id="searchblock">
                                                     <button aria-label="Toggle search"
                                                             class="search-toggle-btn"
                                                             id="search-toggle" type="button">
                                                         <i class="fa fa-search search-icon"></i>
                                                         <i class="fa fa-times close-icon"></i>
                                                     </button>
                                                     <form action="' . esc_url( home_url( '/' ) ) . '"
                                                           class="search-form" method="get">
                                                         <label class="sr-only" for="query">Search</label>
                                                         <input autocomplete="off" id="query" name="s"
                                                                placeholder="Search..." type="search" />
                                                         <button aria-label="Submit search" type="submit" class="search-submit-btn">
                                                             <i class="fa fa-search"></i>
                                                         </button>
                                                     </form>
                                                 </div>
                                             </li>
                                         </ul>',
                    'walker'         => new MMU_Utility_Nav_Walker(),
                    'fallback_cb'    => false,
                ) ); ?>
            </div><!-- /.utility-nav -->

            <!-- BOTTOM ROW: primary links + hamburger -->
            <div class="primary-nav-bar">
                <?php wp_nav_menu( array(
                    'theme_location' => 'primary-nav',
                    'container'      => false,
                    'items_wrap'     => '<ul class="primary-nav__list">%3$s</ul>',
                    'walker'         => new MMU_Primary_Nav_Walker(),
                    'fallback_cb'    => false,
                ) ); ?>

                <button aria-label="Open navigation menu"
                        class="nav-hamburger"
                        onclick="openNav()"
                        type="button">
                    <i aria-hidden="true" class="fa fa-bars"></i>
                </button>
            </div><!-- /.primary-nav-bar -->

        </div><!-- /.nav-right -->

    </div><!-- /.main-nav-bar__inner -->
</div><!-- /.main-nav-bar -->