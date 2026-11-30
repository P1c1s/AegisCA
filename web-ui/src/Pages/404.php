<?php
// src/Pages/404.php
http_response_code(404);
?>

<div class="not-found-body-wrapper">
    <div class="panel not-found-panel">
        
        <div class="login-brand login-brand--compact">
            <div class="logo">
                <img src="assets/img/aegis-ca.svg" alt="AegisCA Logo" class="logo-img logo-img--lg">
            </div>
        </div>

        <h1 class="not-found-code">404</h1>
        <h2 class="not-found-title"><?= __('404_error_title', 'Page Not Found') ?></h2>
        
        <p class="not-found-desc">
            <?= __('404_error_description', 'The page you are looking for does not exist, has been removed, or the URL entered is incorrect.') ?>
        </p>

        <div class="not-found-actions">
            <a href="index.php?page=dashboard" class="btn">
                <?= __('404_btn_back_to_dashboard', 'Back to Dashboard') ?>
            </a>
        </div>
    </div>
</div>