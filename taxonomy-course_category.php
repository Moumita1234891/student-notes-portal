<?php get_header(); ?>

<div class="container course" style="margin-top:80px;">
    <?php
    $term = get_queried_object();

    echo "<h2>" . esc_html($term->name) . "</h2>";
    echo "<p>" . esc_html($term->description) . "</p>";

    $child_terms = get_terms([
        'taxonomy' => 'course_category',
        'parent'   => $term->term_id,
        'hide_empty' => false,
    ]);

    if (!empty($child_terms)) {
      
        echo "<div class='row' >";
        foreach ($child_terms as $child) {
            echo "<div class='col-md-4 mb-4'>";
            echo "<div class='card p-3 shadow-sm'>";
            echo "<h4>" . esc_html($child->name) . "</h4>";
            echo "<a href='" . esc_url(get_term_link($child)) . "' class='btn btn-primary btn-sm mt-2'>View</a>";
            echo "</div></div>";
        }
        echo "</div>";
    } else {
       
        $args = [
            'post_type' => 'teacher_note', 
            'tax_query' => [
                [
                    'taxonomy' => 'course_category',
                    'field'    => 'term_id',
                    'terms'    => $term->term_id,
                ],
            ],
            'posts_per_page' => 10
        ];
        $query = new WP_Query($args);

        if ($query->have_posts()) {
            echo "<div class='row'>";
            while ($query->have_posts()) {
                $query->the_post();
                echo "<div class='col-md-4 mb-4'>";
                echo "<div class='card p-3 shadow-sm'>";
                echo "<h4>" . get_the_title() . "</h4>";
                echo "<a href='" . get_permalink() . "' class='btn btn-success btn-sm mt-2'>Read More</a>";
                echo "</div></div>";
            }
            echo "</div>";
        } else {
            echo "<p>No content found in this category.</p>";
        }
        wp_reset_postdata();
    }
    ?>
</div>

<?php get_footer(); ?>
