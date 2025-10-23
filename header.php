
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/bootstrap-5.3.3-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

</head>
<body<?php body_class();?>>

<nav class="navbar navbar-expand-lg navbar-light header">
  <div class="container-fluid">
    <a class="navbar-brand text-white" href="<?php echo home_url(); ?>">StudyDesk</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
      <ul class="navbar-nav ms-auto">

        <!-- WordPress Menu -->
        <li class="nav-item">
          <?php wp_nav_menu([
              'theme_location'=>'primary-menu',
              'container'=>false,
              'items_wrap'=>'%3$s'
          ]); ?>
        </li>

        <?php if (is_user_logged_in()): 
            $user = wp_get_current_user();
            if (in_array('administrator', (array) $user->roles)):
                echo '<li class="nav-item"><a class="nav-link" href="' . admin_url() . '">Admin Dashboard</a></li>';
            elseif (in_array('student', (array) $user->roles)):
                echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/student-dashboard') . '">Student Dashboard</a></li>';
            elseif (in_array('teacher', (array) $user->roles)):
                echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/teacher-dashboard') . '">Teacher Dashboard</a></li>';
            endif;
        else: ?>
          <!-- Signup Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Signup</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo home_url('/student-signup'); ?>">Student Signup</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/teacher-signup'); ?>">Teacher Signup</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?php echo wp_login_url(); ?>">Login</a></li>
        <?php endif; ?>

        <?php if (is_user_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo wp_logout_url(home_url()); ?>">Logout</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- JS Scripts -->
<script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery-3.7.1.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assents/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
</script>

