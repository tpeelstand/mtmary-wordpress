<?php
/**
 * template-parts/footer.php
 */
?>


<?php
// Show Footer CTA unless explicitly hidden on this page
$show_cta = get_field( 'show_footer_cta' );
if ( $show_cta !== false ) : // Default to true if not set
?>
<section class="section">
    <div class="program-callout">
        <div class="grid-container-lg">
            <div class="grid-row">
                <div class="grid-66">
                    <h3>DISCOVER OUR VIBRANT COMMUNITY</h3>
                </div>
                <div class="grid-33">
                    <div class="program-callout__buttons">
                        <a class="btn dark" href="https://apply.mtmary.edu/portal/campus_visits" target="_blank">Schedule Your Visit</a>
                        <a class="btn white" href="/student-experience/student-experience-main.html" target="_self">Explore The Student Experience</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<footer class="site-footer" id="colophon">

    <!-- =================================================================
         MAIN FOOTER
    ================================================================== -->
    <div class="main-footer">
        <div class="container-xxl">

            <!-- ROW 1: Logo + CTA Buttons -->
            <div class="footer-top">

                <div class="footer-logo">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php if ( has_custom_logo() ) :
                            the_custom_logo();
                        else : ?>
                            <span class="site-name"><?php bloginfo( 'name' ); ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <div class="footer-buttons">
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer-cta',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => false,
                    ) ); ?>
                </div>

            </div><!-- /.footer-top -->

            <!-- ROW 2: Address + Nav Columns + Social -->
            <div class="footer-middle">

                <!-- Address — hardcoded -->
                <div class="footer-address">
                    <p>2900 Menomonee River Parkway<br>Milwaukee, WI 53222</p>
                    <ul class="footer-address__links">
                        <li>
                            <a href="https://www.google.com/maps/place/Mount+Mary+University/@43.072484,-88.0334365,16z" target="_blank" rel="noopener">Directions</a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( home_url( '/about/mmu-campus-map' ) ); ?>" target="_blank" rel="noopener">Campus Map</a>
                        </li>
                        <li>
                            <a href="tel:4149303000">(414) 930-3000</a>
                        </li>
                    </ul>
                </div>

                <!-- Nav Column 1 -->
                <nav class="footer-nav" aria-label="Footer navigation column 1">
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer-nav-1',
                        'container'      => false,
                        'items_wrap'     => '<ul class="footer-nav__list">%3$s</ul>',
                        'fallback_cb'    => false,
                    ) ); ?>
                </nav>

                <!-- Nav Column 2 -->
                <nav class="footer-nav" aria-label="Footer navigation column 2">
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer-nav-2',
                        'container'      => false,
                        'items_wrap'     => '<ul class="footer-nav__list">%3$s</ul>',
                        'fallback_cb'    => false,
                    ) ); ?>
                </nav>

                <!-- Social Icons -->
                <div class="footer-social">
                    <?php wp_nav_menu( array(
                        'theme_location' => 'footer-social',
                        'container'      => false,
                        'items_wrap'     => '<ul class="footer-social__list">%3$s</ul>',
                        'fallback_cb'    => false,
                    ) ); ?>
                </div>

            </div><!-- /.footer-middle -->

        </div><!-- /.container-xxl -->
    </div><!-- /.main-footer -->

    <hr>

    <!-- =================================================================
         FOOTER BOTTOM — copyright + legal links — hardcoded
    ================================================================== -->
    <div class="footer-bottom">
        <div class="container-xxl">
            <div class="footer-bottom__inner">

                <p class="footer-copyright">
                    &copy; <span id="copyright-year"></span> Mount Mary University |
                    <a href="<?php echo esc_url( home_url( '/footer/privacy-policy.html' ) ); ?>">Privacy Policy</a>
                </p>

                <nav class="footer-legal" aria-label="Legal navigation">
                    <ul class="footer-legal__list">
                        <li><a href="<?php echo esc_url( home_url( '/footer/policies.html' ) ); ?>">Policies</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/footer/notice-of-disclaimers.html' ) ); ?>">Disclaimer</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/footer/heoa-student-consumer-information.html' ) ); ?>" rel="noopener">Student Consumer Information</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/sitemap.html' ) ); ?>">Sitemap</a></li>
                    </ul>
                </nav>

            </div><!-- /.footer-bottom__inner -->
        </div><!-- /.container-xxl -->
    </div><!-- /.footer-bottom -->

</footer><!-- #colophon -->

<script>
    document.getElementById('copyright-year').textContent = new Date().getFullYear();
</script>