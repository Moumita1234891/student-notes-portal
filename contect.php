<?php
//Template name:contact
get_header();
?>
<div class="continer-fluid home_contact mt-5 my-5">
     <!-- <h2 class="text-center pt-5">____Contact Us ____</h2>
  <form action="">
    <div class="row">
      <div  class="col-12 col-lg-6 mb-4 mb-lg-0">
  <input type="text" placeholder="Enter Your Name..."required>
</div>
  <div  class="col-12 col-lg-6 mb-4 mb-lg-0">
  <input type="email" placeholder="Enter Your Email..."required>
</div>
  <div  class="col-12 col-lg-6 mb-4 mb-lg-0">
  <input type="Number" placeholder="Enter Your Phone number..."required>
</div>
  <div  class="col-12 col-lg-6 mb-4 mb-lg-0">
  <input type="text" placeholder="Enter Your Subject..."required>
</div>
  <div  class="col-12 col-lg-12 mb-4 mb-lg-0 ">
   <textarea placeholder="Your Message..." id="textarea" cols="30" rows="5" required></textarea>
      <div>
         <div class="col-lg-6 text-center">
                <button type="submit" class="button ">SEND MESSAGE</button>
            </div>
    </div>
  </form>
</div> -->
<h2 class="text-center pt-5"><?php echo get_field('title')?></h2>
  <?php echo do_shortcode('[contact-form-7 id="85f35da" title="contact"]'); ?>

</div>
<?php get_footer();?>