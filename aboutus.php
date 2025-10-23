<?php 
// Template Name: About us
get_header();
?>

<div class="container-fluid main_about">
 <img src="<?php echo get_field('about_image')?>" 
           alt="Student Image" 
           class="img-fluid3" 
           >
           <div class="write"> 
          <h3><?php  the_title()?></h3>
          <p><?php echo get_field('header_sub_title')?> <?php  the_title()?> </p>
           </div>
           <div class="row mt-5 about_structure">
          
            <div class="col-12 col-lg-6 mb-4 mb-lg-0"style="">
                <h2 class="text-center"><?php echo get_field('about_title1')?></h2>
           <p> <?php echo get_field('contant_part1')?>
</p>
           </div>
            <div class="col-12 col-lg-6 mb-4 mb-lg-0 text-center " style="margin:auto">
                 <img src="<?php echo get_field('image1')?>" 
           alt="Student Image" 
           class="img-fluid4" 
           >
</div>
 <div class="col-12 col-lg-6 mb-4 mb-lg-0 text-center mt-5 pe-4" style="margin:auto">
                 <img src="<?php echo get_field('image2')?>" 
           alt="Student Image" 
           class="img-fluid3" 
           >
</div>
 <div class="col-12 col-lg-6 mb-4 mb-lg-0 text-right mt-5">
    <h2 class="text-center"> <?php echo get_field('title2')?></h2>
    <p>
   
<?php echo get_field('contant2')?>
</p>
<p>
<?php echo get_field('contact_3')?>
    </p>
</div>
</div>
 <div class="Features">
    <!-- <h2 class="text-center">____Key Features ____</h2> -->
     <h2 class="text-center"><?php echo get_field('key_title')?>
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
  <section class="testimonials py-5">
  <div class="container">
    <h2 class="text-center mb-4">
      <i class="fas fa-quote-left me-2"></i>Team Member
    </h2>

    <div class="owl-carousel owl-theme">
      <div class="item text-center p-4 bg-light rounded">
        <p>Sourav has over 10 years of experience in educational content development
         and academic project management. His vision drives the platform's mission.</p>
        <h5 class="mt-3 text-purple">–Sourav Sen,Founder & Project Director</h5>
      </div>
      <div class="item text-center p-4 bg-light rounded">
         <p>Sourav has over 10 years of experience in educational content development
         and academic project management. His vision drives the platform's mission.</p>
        <h5 class="mt-3 text-purple">–Sourav Sen,Founder & Project Director</h5>
      </div>
      <div class="item text-center p-4 bg-light rounded">
         <p>Sourav has over 10 years of experience in educational content development
         and academic project management. His vision drives the platform's mission.</p>
        <h5 class="mt-3 text-purple">–Sourav Sen,Founder & Project Director</h5>
      </div>
    </div>
  </div>
</section>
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