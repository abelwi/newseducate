<?php get_header(); ?>

<div class="banner-ads">
    <?php do_action('main-home_ads1'); ?>
</div>


<main class="site-main">
    <section class="container">
        <div class="content">
            <!-- Left column -->
            <?php
            $school_posts = get_posts([
                'post_type'      => 'post',           // hoặc 'blog' nếu bạn dùng custom post type
                'category_name'  => 'schools',        // danh mục bạn muốn
                'posts_per_page' => 1,                // chỉ 1 bài
                'orderby'        => 'rand'            // sắp xếp ngẫu nhiên
            ]);

            if ($school_posts) :
                $post = $school_posts[0];
                setup_postdata($post);
                $thumbnail = get_the_post_thumbnail_url($post->ID, 'large');
                $category  = get_the_category($post->ID);
                $category_name = $category ? strtoupper($category[0]->name) : '';
            ?>
                <a href="<?php the_permalink(); ?>" class="main-article">
                    <div class="main-article-content">
                        <span class="category"><?php echo esc_html($category_name); ?></span>
                        <h4><?php echo get_the_title($post); ?></h4>
                        <p class="summary"><?php echo wp_trim_words(get_the_excerpt($post), 30); ?></p>
                        <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                    </div>
                    <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title($post)); ?>" />
                </a>
            <?php
                wp_reset_postdata();
            endif;
            ?>

            <!-- Right column -->
            <aside class="sidebar">
                <div class="sidebar-small">
                    <?php
                    // --- 2 bài từ "Scholarships & Grants" ---
                    $grants_posts = get_posts([
                        'post_type'      => 'post',
                        'category_name'  => 'scholarships-grants', // dùng slug của category (không có khoảng trắng & ký tự đặc biệt)
                        'posts_per_page' => 2,
                        'orderby'        => 'rand',
                    ]);

                    foreach ($grants_posts as $post) :
                        setup_postdata($post);
                        $thumb = get_the_post_thumbnail_url($post->ID, 'medium');
                        $category = get_the_category($post->ID);
                        $category_name = $category ? strtoupper($category[0]->name) : '';
                    ?>
                        <a href="<?php the_permalink(); ?>" class="side-article">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($category_name); ?>" />
                            <div class="side-article-content">
                                <div>
                                    <span class="category"><?php echo html_entity_decode($category_name); ?></span>
                                    <h3><?php echo get_the_title($post); ?></h3>
                                </div>
                                <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                            </div>
                        </a>
                    <?php endforeach; wp_reset_postdata(); ?>


                    <?php
                    // --- 1 bài từ "Scholarships International" ---
                    $intl_posts = get_posts([
                        'post_type'      => 'post',
                        'category_name'  => 'scholarships-international', // slug category
                        'posts_per_page' => 1,
                        'orderby'        => 'rand',
                    ]);

                    foreach ($intl_posts as $post) :
                        setup_postdata($post);
                        $thumb = get_the_post_thumbnail_url($post->ID, 'medium');
                        $category = get_the_category($post->ID);
                        $category_name = $category ? strtoupper($category[0]->name) : '';
                    ?>
                        <a href="<?php the_permalink(); ?>" class="side-article">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($category_name); ?>" />
                            <div class="side-article-content">
                                <div>
                                    <span class="category"><?php echo esc_html($category_name); ?></span>
                                    <h3><?php echo get_the_title($post); ?></h3>
                                </div>
                                <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                            </div>
                        </a>
                    <?php endforeach; wp_reset_postdata(); ?>
                </div>
                
                <div class="sidebar-small">
                <?php
                // --- 1 bài từ "Scholarships International" ---
                $intl_posts = get_posts([
                    'post_type'      => 'post',
                    'category_name'  => 'scholarships-international', // dùng slug category
                    'posts_per_page' => 1,
                    'orderby'        => 'rand',
                ]);

                foreach ($intl_posts as $post) :
                    setup_postdata($post);
                    $thumb = get_the_post_thumbnail_url($post->ID, 'medium');
                    $category = get_the_category($post->ID);
                    $category_name = $category ? strtoupper($category[0]->name) : '';
                ?>
                    <a href="<?php the_permalink(); ?>" class="side-article">
                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($category_name); ?>" />
                        <div class="side-article-content">
                            <span class="category"><?php echo esc_html($category_name); ?></span>
                            <h3><?php echo get_the_title($post); ?></h3>
                            <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                        </div>
                    </a>
                <?php endforeach; wp_reset_postdata(); ?>


                <?php
                // --- 2 bài từ "Scholarship Guide" ---
                $guide_posts = get_posts([
                    'post_type'      => 'post',
                    'category_name'  => 'scholarship-guide', // dùng slug category (viết thường, không dấu cách)
                    'posts_per_page' => 2,
                    'orderby'        => 'rand',
                ]);

                foreach ($guide_posts as $post) :
                    setup_postdata($post);
                    $thumb = get_the_post_thumbnail_url($post->ID, 'medium');
                    $category = get_the_category($post->ID);
                    $category_name = $category ? strtoupper($category[0]->name) : '';
                ?>
                    <a href="<?php the_permalink(); ?>" class="side-article">
                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($category_name); ?>" />
                        <div class="side-article-content">
                            <span class="category"><?php echo esc_html($category_name); ?></span>
                            <h3><?php echo get_the_title($post); ?></h3>
                            <p class="read-time">📖 | <?php echo human_time_diff(get_the_time('U', $post), current_time('timestamp')); ?> ago</p>
                        </div>
                    </a>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
            </aside>
        </div>
    </section>

    <section class="monocle-latest">
        <div class="container">
            <div class="latest-header">
                <h3>LATEST FROM NEWSEDUCATE</h3>
                <a href="<?php echo get_category_link(get_category_by_slug('category')->term_id); ?>" class="see-all">SEE ALL</a>
            </div>

            <div class="latest-slider">

                <?php
                // Mảng cấu hình: danh mục và số lượng bài
                $categories = [
                    'scholarship-guide' => 1,
                    'study-abroad' => 1,
                    'university-rankings' => 1,
                    'students' => 1
                ];

                $all_posts = [];

                // Lấy bài từ từng danh mục
                foreach ($categories as $slug => $number) {
                    $cat_posts = get_posts([
                        'category_name' => $slug,
                        'posts_per_page' => $number,
                        'orderby' => 'rand',
                        'post_status' => 'publish'
                    ]);
                    $all_posts = array_merge($all_posts, $cat_posts);
                }

                // Trộn ngẫu nhiên tất cả bài lấy được
                shuffle($all_posts);

                // Hiển thị bài viết
                foreach ($all_posts as $post) :
                    setup_postdata($post);
                    $thumbnail = get_the_post_thumbnail_url($post->ID, 'large') ?: 'https://via.placeholder.com/745x420'; // ảnh dự phòng
                    $category = get_the_category($post->ID);
                    $cat_name = $category ? strtoupper($category[0]->name) : '';
                ?>
                    <a href="<?php the_permalink(); ?>" class="latest-item">
                        <div class="img-wrapper">
                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title_attribute(); ?>" />
                        </div>
                        <div class="latest-content">
                            <div>
                                <span class="category"><?php echo html_entity_decode($cat_name); ?></span>
                                <h3><?php the_title(); ?></h3>
                            </div>
                            <p class="meta"><?php echo human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ago'; ?></p>
                        </div>
                    </a>
                <?php endforeach; wp_reset_postdata(); ?>

            </div>
        </div>
    </section>


    <section class="container">
        <div class="latest-features">
            <div class="features-grid">

                <?php
                // Cấu hình danh mục và số lượng bài
                $categories = [
                    'scholarships-international' => 1,
                    'scholarships-grants' => 1,
                    'teachers' => 1,
                    'schools' => 1
                ];

                $all_posts = [];

                // Lấy bài từ từng danh mục
                foreach ($categories as $slug => $number) {
                    $cat_posts = get_posts([
                        'category_name' => $slug,
                        'posts_per_page' => $number,
                        'orderby' => 'rand',
                        'post_status' => 'publish'
                    ]);
                    $all_posts = array_merge($all_posts, $cat_posts);
                }

                // Trộn ngẫu nhiên tất cả bài lấy được
                shuffle($all_posts);

                // Hiển thị bài viết
                foreach ($all_posts as $post) :
                    setup_postdata($post);
                    $thumbnail = get_the_post_thumbnail_url($post->ID, 'large') ?: 'https://via.placeholder.com/745x420';
                    $excerpt = wp_trim_words(get_the_excerpt($post), 25);
                    $time_read = '7 MIN READ'; // Nếu muốn có thể tính dynamic dựa trên content
                ?>
                    <a href="<?php the_permalink(); ?>" class="feature-item">
                        <div class="image-wrapper">
                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title_attribute(); ?>" />
                        </div>
                        <div class="feature-item-content">
                            <div>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html($excerpt); ?></p>
                            </div>
                            <p class="meta">📖 | <?php echo esc_html($time_read); ?></p>
                        </div>
                    </a>

                    <div class="divider"></div>
                <?php endforeach; wp_reset_postdata(); ?>

            </div>
        </div>
    </section>


    <section class="container">
        <div class="newsletter-signup">
            <div class="newsletter-container">
                <div class="newsletter-illustration">
                <img src="https://monocle.com/wp-content/uploads/2025/03/new-magazines-illo.png?w=1063" alt="Newsletter illustration" />
                </div>

                <div class="newsletter-content">
                    <h2>Want more stories <span class="line-break">like these in your inbox?</span></h2>
                    <p>
                        Subscribe to NewsEducate’s email newsletters for in-depth coverage of scholarships, school rankings, student achievements, and teacher insights.
                    </p>

                    <form class="newsletter-form">
                        <input type="email" placeholder="Enter your email address" required />
                        <button type="submit">SUBSCRIBE</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>