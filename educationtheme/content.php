<?php
/**
 * Template part for displaying single posts (Monocle-style)
 *
 * @package yourtheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('container'); ?>>
  <header class="entry-header">
    <?php
    // Category
    $primary_cat = get_the_category();
    $category_name = $primary_cat ? strtoupper($primary_cat[0]->name) : '';

    // Date
    $post_date = strtoupper( get_the_date('F j, Y') );

    $word_count = str_word_count( strip_tags( get_the_content() ) );
    $reading_time = ceil( $word_count / 200 ); 
    ?>

    <div class="top-meta-line">
        <a href="<?php echo get_category_link( get_category_by_slug( $category_name )->term_id ); ?>" class="category-meta">
          <?php if ($category_name) : ?>
              <span class="category-underline"><?php echo html_entity_decode($category_name); ?></span>
          <?php endif; ?>
        </a>

        <span>|</span>

        <span><?php echo esc_html( $post_date ); ?></span>

        <span>|</span>

        <span><?php echo esc_html( $reading_time ); ?> MIN READ</span>
    </div>
    
    <h1 class="entry-title"><?php the_title(); ?></h1>

    <p class="entry-writers">by Olivia</p>

    <div class="entry-share">
      <span>SHARE</span>

      <!-- Facebook -->
      <a target="_blank"
        href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>">
          <i class="fa-brands fa-facebook-f"></i>
      </a>

      <!-- X (Twitter) -->
      <a target="_blank"
        href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>">
          <i class="fa-brands fa-x-twitter"></i>
      </a>

      <!-- WhatsApp -->
      <a target="_blank"
        href="https://api.whatsapp.com/send?text=<?php echo urlencode( get_the_title() . ' ' . get_permalink() ); ?>">
          <i class="fa-brands fa-whatsapp"></i>
      </a>

      <!-- LINE -->
      <a target="_blank"
        href="https://social-plugins.line.me/lineit/share?url=<?php echo urlencode( get_permalink() ); ?>">
          <i class="fa-brands fa-line"></i>
      </a>

      <!-- Copy Link (still no JS, but browser opens URL box) -->
      <a href="<?php echo esc_url( get_permalink() ); ?>">
          <i class="fa-solid fa-share-nodes"></i>
      </a>
  </div>
  </header>

  <!-- ===== CONTENT + SIDEBAR ===== -->
  <div class="content-wrapper">
    <div class="entry-content">
      <?php
      the_content();

      wp_link_pages( array(
        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'yourtheme' ),
        'after'  => '</div>',
      ) );
      ?>
    </div>

    <aside class="related-posts-sidebar">
      <?php
      $categories = wp_get_post_categories( get_the_ID() );
      if ( $categories ) :
        $related_posts = new WP_Query( array(
          'category__in'   => $categories,
          'post__not_in'   => array( get_the_ID() ),
          'posts_per_page' => 3,
        ) );

        if ( $related_posts->have_posts() ) : ?>
          <div class="related-posts-section">
            <h3 class="related-title">RELATED POST</h3>
            <?php while ( $related_posts->have_posts() ) : $related_posts->the_post(); ?>
              <div class="related-item">
                <a href="<?php the_permalink(); ?>">
                  <?php
                  if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'medium', array( 'class' => 'related-thumb' ) );
                  } else {
                    echo '<div class="related-thumb placeholder"></div>';
                  }
                  ?>
                  <h4 class="related-post-title"><?php the_title(); ?></h4>
                  <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                </a>
              </div>
            <?php endwhile; ?>
          </div>
        <?php
        endif;
        wp_reset_postdata();
      endif;
      ?>
    </aside>
  </div>
</article>