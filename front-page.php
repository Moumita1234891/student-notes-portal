
<?php
// Template Name: Home
get_header();
?>

<div class="container-fluid mt-4">
  <div>
  <div class="row align-items-center main_part-1">
    <div class="col-12 col-lg-6 mb-4 mb-lg-0 text-center">
      <img src="<?php echo get_field('home_image')?>" 
           alt="Student Image" 
           class="img-fluid" 
           style="max-height: 500px;margin-top:80px;">
    </div>

    <div class="col-12 col-lg-6 text-center text-lg-start">
    <h1 class="fw-bold mb-3"><?php echo get_field('title')?>l</h1>
      <p class="lead"><?php echo get_field('sub_title')?></p>
    <a href="<?php echo get_field('button')?>"><button class="Get">Get sterted</button></a>
    </div>

  </div>
  <!-- hero section end -->
   <!-- About section -->
  <div class="about_us">
 <div class="row align-items-center">
    <div class="col-12 col-lg-6 mb-4 mb-lg-0 text-center part-2">
      <!-- <h2>____About US____</h2> -->
       <h2><?php echo get_field('about_title')?> </h2>

 <p>
 <?php echo get_field('about_contant')?>
 </p>
 <a href="<?php echo get_field('about_button')?>"><button class="Get">Read More..</button></a>
    </div>

    <div class="col-12 col-lg-6 text-center text-lg-start image">
        <img src="<?php echo get_field('about_image')?>" 
           alt="Student Image" 
           class="img-fluid2" 
           >
    </div>
  </div>
</div>
   <!-- About section  End-->
   <!-- Features section -->

 <div class="Features py-5">
  <div class="container">
    <h2 class="text-center mb-5 section-title">
      <?php echo get_field('features_title') ?>
    </h2>
    
    <div class="row g-4">
      <?php
        $custom_query = new WP_Query(array(
            'post_type' => 'keyfeature',
            'posts_per_page' => 6,
            'order' => 'ASC'
        ));
        if($custom_query->have_posts()):
            while($custom_query->have_posts()): $custom_query->the_post(); ?>
            
            <div class="col-6 col-lg-4 mb-4 mb-lg-0 text-center">
              <div class="box text-center feature-box">
                <i class="<?php echo get_field('icon')?> feature-icon"></i>
                <h3 class="feature-title"><?php echo get_field('features_title')?></h3>
                <p class="feature-text"><?php echo get_field('features_contant')?></p>
              </div>
            </div>

      <?php endwhile;
            wp_reset_postdata();
        else:
            echo "<p class='text-center'>No Features found</p>";
        endif;
      ?>
    </div>
  </div>
</div>
   <!-- Features section End -->
   <!-- Work section -->

  <div class="Work">
        <h2 class="text-center pt-5"><?php echo get_field('work_title') ?></h2>
  <div class="row">
    <?php
        $custom_query = new WP_Query(array(
            'post_type' => 'work',
            'posts_per_page' => 3,
            'order' => 'ASC'
        ));
        if($custom_query->have_posts()):
            while($custom_query->have_posts()): $custom_query->the_post(); ?>
            <div  class="col-12 col-lg-4 mb-4 mb-lg-0 text-center">
    <div class="sub_box">
      <i class="<?php echo get_field('icon')?>"></i>
   <h3><?php echo get_field('title')?></h3>
   <p>
    <?php echo get_field('contant')?>
   </p>
    </div>
    </div>
    
      <?php endwhile;
            wp_reset_postdata();
        else:
            echo "<p class='text-center'>No Features found</p>";
        endif;
      ?>
  </div>
  </div>
   <!-- Work section End -->
   <!-- Notes section -->

<section class="latest-notes py-5">
  <h2 class="section-title text-center mb-4">
    <!-- <i class="fas fa-file-alt text-pink me-2"></i> Latest Notes -->
     <i class="<?php echo get_field('note_icon')?> text-pink me-2"></i> <?php echo get_field('note_title')?>
  </h2>
  <ul class="list-unstyled">
    <div class="row">
      <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;

        $args = array(
          'post_type' => 'teacher_note',
          'posts_per_page' => 3,
          'paged' => $paged
        );

        // if (!empty($search_query)) {
        //   $args['s'] = $search_query;
        // }

        $query = new WP_Query($args);

        if ($query->have_posts()) :
          while ($query->have_posts()) : $query->the_post();
            $author_name = get_the_author_meta('display_name');
            $pdf_url = get_field('pdf_upload');
            ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="note-card h-100">
              <h4><?php the_title(); ?></h4>
             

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
            </div>
          </div>
          <?php
        endwhile;
      else :
        echo "<p class='text-center'>No notes found.</p>";
      endif;
      wp_reset_postdata();
      ?>
    </div>
  </ul>
</section>

   <!-- testimonials section -->

<section class="testimonials py-5">
  <div class="container">
    <h2 class="text-center mb-4">
      <!-- <i class="fas fa-quote-left me-2"></i>Student Testimonials -->
          <i class="<?php echo get_field('note_icon')?> text-pink me-2"></i> <?php echo get_field('testimonials_title')?>
    </h2>

    <div class="owl-carousel owl-theme">
      <div class="item text-center p-4 bg-light rounded">
        <p>“This portal really helped me during my exams!”</p>
        <h5 class="mt-3 text-purple">– Sima, Class 11</h5>
      </div>
      <div class="item text-center p-4 bg-light rounded">
        <p>“Finding notes here is super easy!”</p>
        <h5 class="mt-3 text-purple">– Rahul, Class 10</h5>
      </div>
      <div class="item text-center p-4 bg-light rounded">
        <p>“The login and dashboard are very simple to use.”</p>
        <h5 class="mt-3 text-purple">– Priya, Class 12</h5>
      </div>
    </div>
  </div>
</section>
   <!-- testimonials section End -->
   <!-- Contact section -->

<div class="continer-fluid home_contact">
     <!-- <h2 class="text-center pt-5">____Contact Us ____</h2> -->
     <h2 class="text-center pt-5"><?php echo get_field('contact_title')?></h2>
  <?php echo do_shortcode('[contact-form-7 id="85f35da" title="contact"]'); ?>

</div>
    </div>
    </div>
    </div>
<?php get_footer()?>
<!-- jQuery (required for Owl Carousel) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  jQuery(document).ready(function($){
    $(".owl-carousel").owlCarousel({
      loop: true,
      margin: 15,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 3000,
      responsive:{
        0: { items: 1 },
        768: { items: 1 },
        1000: { items: 2 }
      }
    });
  });
</script>