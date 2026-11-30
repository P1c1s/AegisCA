<?php
// src/Pages/signup.php
// Nota: Auth, $pdo e il layout sono gestiti centralmente dal PageController.

$msg = ''; 
$type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica CSRF
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = __('signup_error_csrf_invalid', 'Invalid request or session expired.');
        $type = 'danger';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!empty($username) && !empty($password)) {
            if (Auth::signup($username, $password)) {
                $msg = __('signup_msg_success', 'Registration completed. You can now log in.'); 
                $type = 'success';
            } else {
                $msg = __('signup_msg_error_exists', 'Registration error (Username already exists).'); 
                $type = 'danger';
            }
        } else {
            $msg = __('signup_msg_required_fields', 'All fields are required.');
            $type = 'danger';
        }
    }
}
?>

<div class="login-body-wrapper">
    <div class="panel auth-panel">
        
        <div class="login-brand">
            <div class="logo">
                <img src="assets/img/aegis-ca.svg" alt="AegisCA Logo" class="logo-img">
            </div>
        </div>

        <h2 class="auth-heading"><?= __('signup_title', 'Sign up to AegisCA') ?></h2>
        
        <?php if ($msg): ?>
            <div class="alert alert-<?= $type ?>"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <!-- Campo Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">

            <div class="form-group mb-1">
                <label><?= __('signup_label_username', 'Username') ?></label>
                <input type="text" name="username" placeholder="<?= __('signup_ph_username', 'Enter username') ?>" required>
            </div>
            <div class="form-group mb-1-5">
                <label><?= __('signup_label_password', 'Password') ?></label>
                <input type="password" name="password" placeholder="<?= __('signup_ph_password', 'Enter password') ?>" required>
            </div>
            <button type="submit" class="btn btn-block"><?= __('signup_btn_submit', 'Sign Up') ?></button>
        </form>
        
        <p class="auth-footer-link">
            <a href="index.php?page=login"><?= __('signup_back_to_login', 'Back to Login') ?></a>
        </p>
    </div>
</div>