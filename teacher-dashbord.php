<?php
/* Template Name: Teacher Dashboard */
get_header();

// Redirect non-logged-in users
if (!is_user_logged_in()) {
    wp_redirect(home_url('/login'));
    exit;
}

$current_user = wp_get_current_user();
if (!in_array('teacher', (array)$current_user->roles) && !in_array('administrator', (array)$current_user->roles)) {
    echo '<p>You do not have permission to access this page.</p>';
    get_footer();
    exit;
}

// Fetch Teacher Notes authored by current user
$args = array(
    'post_type' => 'teacher_note',
    'author' => $current_user->ID,
    'posts_per_page' => -1,
    'post_status' => array('publish', 'draft'),
);
$teacher_notes = new WP_Query($args);
?>

<div class="container py-5">
    <h2 class="mb-4">Welcome, <?php echo esc_html($current_user->display_name); ?></h2>

    <div class="row g-4">
        <?php if ($teacher_notes->have_posts()) : ?>
            <?php while ($teacher_notes->have_posts()) : $teacher_notes->the_post(); ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php the_post_thumbnail_url('medium'); ?>" class="card-img-top" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php the_title(); ?></h5>
                            <p>Status: <strong><?php echo get_post_status(); ?></strong></p>

                            <?php
                            // ACF PDF Field (Return Format: File URL)
                            $pdf_url = get_field('pdf_upload', get_the_ID());
                            if ($pdf_url) :
                            ?>
                                <a href="<?php echo esc_url($pdf_url); ?>" class="btn" target="_blank">Download PDF</a>
                   
                            <?php else : ?>
                                <span class="text-muted">PDF: Not available</span>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
            <p>No notes found.</p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
