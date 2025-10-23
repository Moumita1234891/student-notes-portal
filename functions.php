<?php
register_nav_menus(
    array('primary-menu'=>'Top menu',
    'footer-menu' => 'Footer menu',
    'footer-part-2-menu' => 'footer-part-2-menu',)
);
add_theme_support('post-thumbnails');
?>
<?php
add_action('init', function() {
    if (!session_id()) {
        session_start();
    }
});

add_action('phpmailer_init', function($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.gmail.com';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = 587;
    $phpmailer->Username   = 'moumitaj434@gmail.com';        
    $phpmailer->Password   = 'rtzd iqhg pdty iwgx';    
    $phpmailer->SMTPSecure = 'tls';
    $phpmailer->From       = 'moumitaj434@gmail.com';        
    $phpmailer->FromName   = 'student_note';            
});
add_filter('wp_mail_from', function($email) {
    return 'moumitaj434@gmail.com';
});
add_filter('wp_mail_from_name', function($name) {
    return 'My WordPress Site';
});

?><?php
function add_custom_student_role() {
    add_role('student', 'Student', array(
        'read' => true, 
    ));
}
add_action('init', 'add_custom_student_role');

?>
<?php

function add_custom_teacher_role() {
    add_role('teacher', 'Teacher', array(
        'read' => true,
        
    ));
}
add_action('init', 'add_custom_teacher_role');

?>


<?php

function  keyfeature() {
    $labels = array(
        'name'   => 'keyfeature',
     
    );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
       
    );
    register_post_type('keyfeature', $args);
}
add_action('init', 'keyfeature');

function  work() {
    $labels = array(
        'name'   => 'work',
     
    );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
       
    );
    register_post_type('work', $args);
}
add_action('init', 'work');

?>
<?php

// register_post_type('all_courses', array(
//   'labels' => array(
//     'name' => __('All Courses'),
//     'singular_name' => __('Course')
//   ),
//   'public' => true,
//   'has_archive' => true,
//   'rewrite' => array('slug' => 'all-courses'),
//   'supports' => array('title', 'editor', 'thumbnail', 'author'),
// ));
// register_sidebar(array('name'=>'Slideber Location','id'=>'sideber'));
// function custom_search_include_post_types($query) {
//   if ($query->is_search && !is_admin()) {
//     $query->set('post_type', array('post', 'page', 'courses', 'notes'));
//   }
//   return $query;
// }
// add_filter('pre_get_posts', 'custom_search_include_post_types');

function all_courses() {
    $labels = array(
        'name'   => 'all_courses',
     
    );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
       
    );
    register_post_type('all_courses', $args);
}
add_action('init', 'all_courses');



add_action('init', function() {
    register_taxonomy('course_category', 'teacher_note', array(
        'label' => 'Course Categories',
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'course-category'),
        'show_admin_column' => true,
    ));
});


?><?php
// Register Teacher Notes CPT
function register_teacher_note_post_type() {
    register_post_type('teacher_note', array(
        'labels' => array(
            'name' => __('Teacher Notes'),
            'singular_name' => __('Teacher Note')
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'teacher-notes'),
        'supports' => array('title', 'editor', 'author', 'thumbnail'),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'menu_icon' => 'dashicons-media-document',
        'show_in_rest' => true,
    ));
}
add_action('init', 'register_teacher_note_post_type');

// Add Teacher role if not exists
function add_teacher_role_custom() {
    if (!get_role('teacher')) {
        add_role('teacher', 'Teacher', ['read' => true]);
    }
}
add_action('init', 'add_teacher_role_custom');
?>


