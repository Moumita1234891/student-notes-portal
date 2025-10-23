<?php
get_header();
?>
<div class="container" style="margin-top:120px;">
  <div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
      <div class="row">
        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;

        $args = array(
          'post_type' => 'teacher_note',
          'posts_per_page' => 4,
          'paged' => $paged
        );

        if (!empty($search_query)) {
          $args['s'] = $search_query;
        }

        $query = new WP_Query($args);

        if ($query->have_posts()) :
          while ($query->have_posts()) : $query->the_post();
            $author_name = get_the_author_meta('display_name');
            $pdf_url = get_field('pdf_upload');
            ?>
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="note-card">
                <h4><?php the_title(); ?></h4>
                <p><i class="fa-solid fa-chalkboard-user"></i> Teacher: <strong><?php echo esc_html($author_name); ?></strong></p>

                <?php if ($pdf_url): ?>
                  <?php if (is_user_logged_in()): ?>
                    <p><strong><i class="fa-solid fa-file"></i> PDF:</strong> 
                      <a href="<?php echo esc_url($pdf_url); ?>" target="_blank">Click here to download</a>
                    </p>
                  <?php else: ?>
                    <p><strong><i class="fa-solid fa-file"></i> PDF:</strong> 
                      <span style="color:red;">Please 
                        <a href="<?php echo wp_login_url(get_permalink()); ?>">login</a> or 
                        <a href="<?php echo home_url('/student-signup'); ?>">signup</a> to download.
                      </span>
                    </p>
                  <?php endif; ?>
                <?php else: ?>
                  <p><strong><i class="fa-solid fa-file"></i> PDF:</strong> Not available</p>
                <?php endif; ?>

                <a href="<?php the_permalink(); ?>">
                  <input type="button" value="Read More">
                </a>
              </div>
            </div>
            <?php
          endwhile;

          echo '<div class="pagination-wrapper text-center w-100">';
          if (function_exists('wp_pagenavi')) {
            wp_pagenavi(array('query' => $query));
          }
          echo '</div>';
        else :
          echo "<p class='text-center'>No notes found.</p>";
        endif;

        wp_reset_postdata();
        ?>
      </div>
    </div>

    <div class="col-lg-4 Recent_Projects ">
      <h5  class="recent">Recent Post:</h5>
<ul>
  <?php
  $recent_projects = new WP_Query(array(
    'post_type'      => 'teacher_note',
    'posts_per_page' => 5,
    'orderby'        => 'date',
    'order'          => 'DESC'
  ));

  if ($recent_projects->have_posts()) :
    while ($recent_projects->have_posts()) : $recent_projects->the_post();
  ?>
    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
  <?php
    endwhile;
    wp_reset_postdata();
  else :
    echo '<li>No projects found.</li>';
  endif;
  ?>
</ul>

      <?php get_sidebar(); ?>
<div class="col-lg-8">

  

    </div>
  </div>
</div>
  </div>
<?php

get_footer();
?>
