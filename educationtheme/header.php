<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Load main stylesheet -->
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">

  <!-- External CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- 🟡 Secondary Monocle header -->
<header class="monocle-header">
  <div class="container">
    <div class="monocle-header_top">
      <div class="monocle-header_section left-img">
        <img src="https://monocle.com/wp-content/uploads/2025/08/Screenshot-2025-08-11-at-17.38.56.png" alt="Open book illustration" />
        <div class="monocle-header_text">Currently being edited<br />in New York</div>
      </div>

      <a href="https://newseducate.com/" class="monocle-header_logo">NEWSEDUCATE</a>

      <a href="https://newseducate.com/" class="monocle-header_section right-img">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/dog-icon.png" alt="Dog illustration" />
        <div class="monocle-header_text">Daily inbox intelligence<br />from NewsEducate</div>
      </a>
    </div>

    <!-- 🟡 Navigation -->
    <section class="monocle-header_nav">
        <div class="nav-content">

          <?php
          // Array of your categories
          $cats = [
            'scholarship-guide' => 'Scholarship Guide',
            'students' => 'Students',
            'study-abroad' => 'Study Abroad',
            'university-rankings' => 'University Rankings',
            'teachers' => 'Teachers',
            'scholarships-international' => 'Scholarships International',
            'schools' => 'Schools',
            'scholarships-grants' => 'Scholarships & Grants'
          ];

          foreach ($cats as $slug => $label) {
              $cat_obj = get_category_by_slug($slug);
              if (!$cat_obj) continue;

              // Determine if this category is active
              $is_active = is_category($slug);
          ?>
              <a
                href="<?php echo get_category_link($cat_obj->term_id); ?>"
                class="<?php echo $is_active ? 'active' : ''; ?>"
              >
                <span><?php echo $label; ?></span>
              </a>
          <?php } ?>

        </div>
    </section>
  </div>
</header>

