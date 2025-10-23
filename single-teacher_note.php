<?php get_header(); ?>

<div class="container my-5 single_page py-4">

  <?php
  if (have_posts()) :
    while (have_posts()) : the_post();
      $pdf_url = get_field('pdf_upload'); // ACF field
      $teacher = get_the_author_meta('display_name'); // Get teacher name
  ?>
      <h4 class="py-3"><?php the_title(); ?></h4>
     <hr>
      <p><strong>Teacher:</strong> <?php echo esc_html($teacher); ?></p>

      <div class="content mb-4">
        <?php the_content(); ?>
      </div>

      <!-- PDF Section -->
      <?php if ($pdf_url): ?>
        <?php if (is_user_logged_in()) : ?>
          <p><strong><i class="fa-solid fa-file"></i> PDF:</strong>
            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank">Click here to download</a>
          </p>
        <?php else: ?>
          <p><strong><i class="fa-solid fa-file"></i> PDF:</strong>
            <span style="color:red;">
              Please <a href="<?php echo wp_login_url(get_permalink()); ?>">login</a> or 
              <a href="<?php echo home_url('/student-signup'); ?>">signup</a> to download.
            </span>
          </p>
        <?php endif; ?>
      <?php else: ?>
        <p><strong><i class="fa-solid fa-file"></i> PDF:</strong> Not available</p>
      <?php endif; ?>
       <hr class="px-4">
      <!-- Comment Section -->
      <?php
        if (comments_open() || get_comments_number()) :
          comments_template();
          get_comment_author();
        endif;
      ?>
 
  <?php
    endwhile;
  else :
    echo "<p>No note found.</p>";
  endif;
  ?>
</div>

<?php get_footer(); ?>
