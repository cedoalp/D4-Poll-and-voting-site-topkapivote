<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
$pageTitle = $pageTitle ?? 'TopkapıVote';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — TopkapıVote</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-badge">TV</span>
            <span>TopkapıVote</span>
        </a>
        <nav class="main-nav" aria-label="Ana Menu">
            <a href="index.php">Anketler</a>
            <?php if ($user): ?>
                <a href="create_poll.php">Anket Olustur</a>
                <a href="my_polls.php">Anketlerim</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin.php">Yonetim</a>
                <?php endif; ?>
                <span class="nav-user"><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
                <a class="btn-link" href="logout.php">Cikis</a>
            <?php else: ?>
                <a href="login.php">Giris Yap</a>
                <a class="btn-link" href="register.php">Kayit Ol</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container page-main">