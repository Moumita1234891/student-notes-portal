<?php
/**
 * Template Name: Student Dashboard
 */
get_header();
?>
<div class="container student-dashboard mt-5">
    <h2 class="text-center mb-4"><i class="fa-solid fa-book"></i> Student Dashboard</h2>
    <hr class="mb-5">

    <div class="row">
        <?php
        $args = array(
            'post_type' => 'teacher_note',
            'posts_per_page' => -1
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $author_name = get_the_author_meta('display_name');
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="note-card h-100">
                        <h4><?php the_title(); ?></h4>
                        <p><i class="fa-solid fa-chalkboard-user"></i> Teacher: <strong><?php echo esc_html($author_name); ?></strong></p>

                        <?php
                        $pdf_url = get_field('pdf_upload');
                        if ($pdf_url) {
                            echo '<p><strong><i class="fa-solid fa-file"></i> PDF:</strong> <a href="' . esc_url($pdf_url) . '" target="_blank">Click here to download</a></p>';
                        } else {
                            echo '<p><strong><i class="fa-solid fa-file"></i> 📄 PDF:</strong> Not available</p>';
                        }
                        ?>
                    </div>
                </div>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p class="text-center">No notes found.</p>';
        endif;
        ?>
    </div>
</div>
<?php
$terms = get_the_terms(get_the_ID(), 'course_category');
if ($terms && !is_wp_error($terms)) {
    echo '<ul class="course-categorie">';
    foreach ($terms as $term) {
        echo '<li>' . esc_html($term->name) . '</li>';
    }
    echo '</ul>';
}
?>

<?php get_footer(); ?>
