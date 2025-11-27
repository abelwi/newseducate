<?php
/**
 * Template for Scholarship Guide category
 */
get_header();
?>
<div class="banner-ads">
    <?php do_action('main-home_ads1'); ?>
</div>

<section class="container">
    <div class="list-page">

        <a href="https://newseducate.com/">Home</a>
        <h1 class="category-title">University Rankings</h1>

        <?php 
        $post_index = 0;
        $opened_grid = false;

        if ( have_posts() ) : 
            while ( have_posts() ) : the_post(); 
                $post_index++;

                $cats = get_the_category();
                $cat_name = $cats ? $cats[0]->name : '';
                $cat_link = $cats ? get_category_link($cats[0]->term_id) : '';

                // get excerpt-only subtitle
                $subtitle = wp_strip_all_tags( get_the_excerpt(), true );

                $time_ago = human_time_diff( get_the_time('U'), current_time('timestamp') );
        ?>

                <?php if ( $post_index === 1 ) : ?>

                    <!-- FIRST POST -->
                    <article <?php post_class('first-post'); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <div class="first-content">
                                <div class="big-title">
                                    <h2 class="post-title"><?php the_title(); ?></h2>

                                    <?php if ( ! empty( $subtitle ) ) : ?>
                                        <p class="post-subtitle"><?php echo esc_html( $subtitle ); ?></p>
                                    <?php endif; ?>
                                </div>

                                <p class="read-time">📖 | <?php echo $time_ago; ?> ago</p>
                            </div>

                            <div class="first-thumb">
                                <?php 
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail('large');
                                } else {
                                    echo '<div class="thumb-placeholder"></div>';
                                }
                                ?>
                            </div>
                        </a>
                    </article>

                    <!-- Open grid -->
                    <div class="category-grid">
                    <?php $opened_grid = true; ?>
                <?php else : ?>

                    <!-- GRID POSTS -->
                    <article <?php post_class('grid-item'); ?>>
                        <a href="<?php the_permalink(); ?>">

                            <div class="thumb-wrap">
                                <?php 
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail('medium_large');
                                } else {
                                    echo '<div class="thumb-placeholder"></div>';
                                }
                                ?>
                            </div>

                            <div class="other-posts">
                                <h2 class="post-title"><?php the_title(); ?></h2>
                                <p class="read-time">📖 | <?php echo $time_ago; ?> ago</p>
                            </div>
                        </a>
                    </article>

                    <div class="divider"></div>
                <?php endif; ?>
        <?php 
            endwhile;

            // Only close grid if it was opened
            if ( $opened_grid ) echo '</div>';

        endif;
        ?>

    </div>
</section>

<?php get_footer(); ?>
