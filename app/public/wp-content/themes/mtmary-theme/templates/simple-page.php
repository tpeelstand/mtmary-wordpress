<?php
/**
 * Template Name: Simple Page
 * Template Post Type: page
 */

get_header(); ?>

<main id="main" class="home-page__content" role="main">

    <?php while ( have_posts() ) : the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>