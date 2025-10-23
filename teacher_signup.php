<?php
/**
 * Template Name: Teacher Signup
 */
session_start();
ob_start();
get_header();

// Prevent logged-in users from accessing signup
$current_user = wp_get_current_user();
if (is_user_logged_in()) {
    wp_redirect(home_url());
    exit;
}

$show_form = true;

// ----- SEND OTP -----
if (isset($_POST['send_otp'])) {
    $username = sanitize_text_field($_POST['username']);
    $email    = sanitize_email($_POST['email']);
    $password = $_POST['password'];

    // Check if username or email already exists
    if (username_exists($username) || email_exists($email)) {
        echo "<p class='text-danger'>Username or Email already exists!</p>";
        unset($_SESSION['signup_otp']);
        unset($_SESSION['signup_data']);
    } else {
        $otp = rand(100000, 999999);
        $_SESSION['signup_otp'] = $otp;
        $_SESSION['signup_data'] = [
            'username' => $username,
            'email' => $email,
            'password' => $password
        ];

        $subject = "Teacher Signup OTP";
        $message = "Your OTP is: <strong>$otp</strong>";
        $headers = ['Content-Type: text/html; charset=UTF-8'];

        if (wp_mail($email, $subject, $message, $headers)) {
            echo "<p class='text-success'>OTP sent to $email</p>";
            $show_form = false;
        } else {
            echo "<p class='text-danger'>Failed to send OTP. Try again later.</p>";
        }
    }
}

// ----- VERIFY OTP -----
if (isset($_POST['verify_otp'])) {
    $entered = $_POST['otp'];
    if (isset($_SESSION['signup_otp']) && $entered == $_SESSION['signup_otp']) {
        $data = $_SESSION['signup_data'];
        $user_id = wp_create_user($data['username'], $data['password'], $data['email']);

        if (!is_wp_error($user_id)) {
            $user = new WP_User($user_id);
            $user->set_role('teacher'); // Assign teacher role

            // Auto login
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            do_action('wp_login', $data['username'], $user);

            // Clear session OTP
            unset($_SESSION['signup_otp']);
            unset($_SESSION['signup_data']);

            // Redirect to teacher dashboard
            wp_redirect(home_url('/teacher-dashboard'));
            exit;
        } else {
            echo "<p class='text-danger'>Error creating user.</p>";
        }
    } else {
        echo "<p class='text-danger'>Incorrect OTP. Please try again.</p>";
    }
}
?>

<div class="container" style="max-width: 600px; margin-top:120px;">
    <h2 class="text-center">Teacher Signup</h2>
    <div class="signup-form-container">
        <?php if (!isset($_SESSION['signup_otp']) || $show_form): ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required class="form-control my-2" value="<?php echo $_POST['username'] ?? ''; ?>">
            <input type="email" name="email" placeholder="Email" required class="form-control my-2" value="<?php echo $_POST['email'] ?? ''; ?>">
            <input type="password" name="password" placeholder="Password" required class="form-control my-2">
            <input type="submit" name="send_otp" value="Send OTP" class="btn btn-primary w-100">
        </form>
        <?php else: ?>
        <form method="post">
            <input type="text" name="otp" placeholder="Enter OTP" required class="form-control my-2">
            <input type="submit" name="verify_otp" value="Verify OTP & Signup" class="btn btn-success w-100">
        </form>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ob_end_flush(); ?>
