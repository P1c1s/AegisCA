<?php
// src/Pages/dashboard.php

global $pdo;

// 1. Recuperiamo le metriche principali dal Database
try {
    // Conteggio totale delle Certificate Authorities
    $totalCas = (int)$pdo->query("SELECT COUNT(*) FROM cas")->fetchColumn();

    // Conteggio totale dei certificati SSL emessi
    $totalCerts = (int)$pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn();

    // Calcolo diretto in SQL dei certificati scaduti e attivi
    $stats = $pdo->query("
        SELECT 
            SUM(CASE WHEN valid_to < NOW() THEN 1 ELSE 0 END) AS expired_certs,
            SUM(CASE WHEN valid_to >= NOW() THEN 1 ELSE 0 END) AS active_certs
        FROM certificates
    ")->fetch();

    $expiredCerts = (int)($stats['expired_certs'] ?? 0);
    $activeCerts  = (int)($stats['active_certs'] ?? 0);

} catch (PDOException $e) {
    $totalCas = 0;
    $totalCerts = 0;
    $expiredCerts = 0;
    $activeCerts = 0;
}
?>

<div class="container">
    <div class="welcome-block">
        <h2><?= __('dashboard_welcome_title', 'Welcome to AegisCA Control Panel') ?></h2>
        <p class="text-muted"><?= __('dashboard_welcome_description', 'Centralized and secure management of your local Certificate Authorities and SSL certificates for your HomeLab.') ?></p>
    </div>

    <div class="form-grid stats-grid">
        
        <div class="panel stat-card stat-card--accent">
            <small class="stat-label"><?= __('dashboard_stat_configured_cas', 'Configured Root CAs') ?></small>
            <h3 class="stat-value"><?= $totalCas ?></h3>
        </div>

        <div class="panel stat-card stat-card--info">
            <small class="stat-label"><?= __('dashboard_stat_issued_certs', 'Issued Certificates') ?></small>
            <h3 class="stat-value"><?= $totalCerts ?></h3>
        </div>

        <div class="panel stat-card stat-card--success">
            <small class="stat-label"><?= __('dashboard_stat_active_certs', 'Active Certificates') ?></small>
            <h3 class="stat-value stat-value--success"><?= $activeCerts ?></h3>
        </div>

        <div class="panel stat-card stat-card--danger">
            <small class="stat-label"><?= __('dashboard_stat_expired_certs', 'Expired Certificates') ?></small>
            <h3 class="stat-value stat-value--danger"><?= $expiredCerts ?></h3>
        </div>

    </div>

    <div class="panel">
        <h3><?= __('dashboard_quick_actions_title', 'Quick Actions') ?></h3>
        <p class="text-muted mb-1-5"><?= __('dashboard_quick_actions_desc', 'Select an operation to start managing your Public Key Infrastructure (PKI).') ?></p>
        
        <div class="quick-actions">
            <a href="index.php?page=manage_ca" class="btn">
                <?= __('dashboard_btn_manage_cas', 'Manage Authorities (CA)') ?>
            </a>
            <a href="index.php?page=manage_certs" class="btn btn-info">
                <?= __('dashboard_btn_issue_cert', 'Issue SSL Certificate') ?>
            </a>
            <a href="index.php?page=import" class="btn btn-secondary">
                <?= __('dashboard_btn_import_files', 'Import Existing Files') ?>
            </a>
        </div>
    </div>
</div>