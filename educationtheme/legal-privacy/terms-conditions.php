<?php
/**
 * Template Name: Terms & Conditions Page
 */
get_header();
?>

<section class="container">
    <h1 class="legal-title"><?php the_title(); ?></h1>

    <div class="legal-content">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<?php get_footer(); ?>
