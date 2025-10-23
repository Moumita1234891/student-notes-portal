<?php
/* Template Name: Add Teacher Note */
get_header();

if (!is_user_logged_in() || !in_array('teacher', (array) wp_get_current_user()->roles)) {
    wp_redirect(home_url('/login'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['teacher_note_title'])) {
    $new_post = array(
        'post_title' => sanitize_text_field($_POST['teacher_note_title']),
        'post_content' => sanitize_textarea_field($_POST['teacher_note_content']),
        'post_status' => 'publish',
        'post_type' => 'teacher_note',
        'post_author' => get_current_user_id(),
    );

    $post_id = wp_insert_post($new_post);

    if ($post_id) {
        echo '<div class="alert alert-success">Note added successfully!</div>';
    }
}
?>

<div class="container py-5">
    <h2>Add New Teacher Note</h2>
    <form method="post">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="teacher_note_title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="teacher_note_content" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Note</button>
    </form>
</div>

<?php get_footer(); ?>
