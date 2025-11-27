<?php get_header(); ?>

<section class="container">
  <div id="primary" class="content-area">
    <main id="main" class="site-main">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/content', get_post_type() );
      endwhile;
      ?>

      <!-- 🔹 Recent Posts Section -->
      <div class="recent-posts-section">
        <h3 class="sidebar-title">Recent Posts</h3>
        <ul class="recent-posts-list">
          <?php
          $recent_posts = wp_get_recent_posts( array(
            'numberposts' => 3,
            'post_status' => 'publish',
            'post__not_in' => array( get_the_ID() ),
          ) );

          foreach ( $recent_posts as $post_item ) : ?>
            <?php
              // Get categories of this recent post
              $categories = get_the_category( $post_item['ID'] );
              $category_name = $categories ? $categories[0]->name : '';
              $category_link = $categories ? get_category_link( $categories[0]->term_id ) : '';
            ?>
            <li class="recent-post-item">
              <a href="<?php echo esc_url( get_permalink( $post_item['ID'] ) ); ?>">
                <div class="thumb-wrapper">
                  <?php
                  echo get_the_post_thumbnail(
                    $post_item['ID'],
                    'medium',
                    array( 'class' => 'recent-thumb' )
                  );
                  ?>
                </div>

                <div class="recent-content">
                  <?php if ( $category_name ) : ?>
                    <p 
                      class="recent-category"
                      href="<?php echo esc_url( $category_link ); ?>">
                      <?php echo esc_html( $category_name ); ?>
                    </p>
                  <?php endif; ?>
                  <span class="recent-title"><?php echo esc_html( $post_item['post_title'] ); ?></span>
                  <p class="read-time"><span>📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</span></p>
                </div>
              </a>
            </li>

            <div class="divider"></div>
          <?php endforeach;
          wp_reset_query();
          ?>
        </ul>
      </div>
    </main>

    
  </div>
</section>

<?php get_footer(); ?>