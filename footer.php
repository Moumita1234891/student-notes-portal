<!-- Footer -->
<footer class="site-footer" >
  <div class="container-fluid py-5">
    <div class="row g-4">
      <!-- About -->
      <div class="col-12 col-md-6 col-lg-3">
        <a href="<?php echo home_url(); ?>" class="footer-brand d-inline-flex align-items-center mb-3">
          <!-- small logo text -->
          <span class="logo-icon">📚</span>
          <span class="logo-text">StudyDesk</span>
        </a>
        <p class="footer-about">
          StudyDesk — your quick hub for class notes, PDFs & teacher uploads. Simple, fast and student-friendly.
        </p>
        <div class="socials mt-3">
          <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-6 col-md-6 col-lg-3">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="footer-links">
          <!-- <li><a href="<?php echo home_url('/latest-notes'); ?>">Latest Notes</a></li>
          <li><a href="<?php echo home_url('/course-category'); ?>">Course Categories</a></li>
          <li><a href="<?php echo home_url('/student-signup'); ?>">Student Signup</a></li>
          <li><a href="<?php echo home_url('/teacher-signup'); ?>">Teacher Signup</a></li> -->
          <?php wp_nav_menu(array('theme_location'=>'footer-menu'))?>

        </ul>
      </div>

      <!-- Resources -->
      <div class="col-6 col-md-6 col-lg-3">
        <h5 class="footer-title">Resources</h5>
        <ul class="footer-links">
          <!-- <li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
         
          <li><a href="<?php echo home_url('/terms'); ?>">Terms & Conditions</a></li>
          <li><a href="<?php echo home_url('/faq'); ?>">FAQ</a></li> -->
         <?php wp_nav_menu(array('theme_location'=>'footer-part-2-menu',))?>

        </ul>
      </div>

      <!-- Contact / Newsletter -->
      <div class="col-12 col-md-12 col-lg-3">
        <h5 class="footer-title">Contact & Newsletter</h5>
        <p class="mb-2"><i class="fa-solid fa-envelope"></i> support@studydesk.com</p>
        <p class="mb-3"><i class="fa-solid fa-phone"></i> +91 12345 67890</p>
<!-- 
        <form class="newsletter-form" method="post" action="<?php echo esc_url( home_url('/') ); ?>">
          <label class="visually-hidden" for="footer-email">Email</label>
          <input id="footer-email" type="email" name="newsletter_email" placeholder="Your email" required>
          <button type="submit" class="btn subscribe-btn">Subscribe</button>
        </form> -->
  <?php echo do_shortcode('[contact-form-7 id="8ee0afd" title="Subscribe"]'); ?>

      </div>
    </div>

    <hr class="mt-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3">
      <p class="mb-2 mb-md-0 small">© <?php echo date('Y'); ?> StudyDesk. All rights reserved.</p>
      <div class="small text-muted">Built with ❤️ for students.</div>
    </div>
  </div>

  <!-- Back to top -->
  <button id="backToTop" title="Back to top">↑</button>
</footer>
<?php wp_footer(); ?>
</body>
</html>
