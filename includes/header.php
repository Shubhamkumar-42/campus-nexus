<?php

declare(strict_types=1);

$page_title = $page_title ?? APP_NAME;
$active_page = $active_page ?? 'home';
$user = cn_current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo cn_e($page_title); ?> | <?php echo cn_e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo cn_e(cn_asset('assets/css/style.css')); ?>">
</head>
<body class="site-body">
    <header class="site-header">
        <div class="top-strip">
            <div class="container top-strip-inner">
                <span>CampusNexus Institutional Portal</span>
                <span>Admin | Faculty | Student</span>
            </div>
        </div>
        <div class="container nav-wrap">
            <a class="brand" href="<?php echo cn_e(cn_url('index.php')); ?>">
                <span class="brand-mark">CN</span>
                <span class="brand-text">CampusNexus</span>
            </a>
            <nav class="site-nav" aria-label="Primary navigation">
                <a class="<?php echo $active_page === 'home' ? 'active' : ''; ?>" href="<?php echo cn_e(cn_url('index.php')); ?>">Home</a>
                <a class="<?php echo $active_page === 'about' ? 'active' : ''; ?>" href="<?php echo cn_e(cn_url('about.php')); ?>">About</a>
                <a class="<?php echo $active_page === 'features' ? 'active' : ''; ?>" href="<?php echo cn_e(cn_url('features.php')); ?>">Features</a>
                <a class="<?php echo $active_page === 'contact' ? 'active' : ''; ?>" href="<?php echo cn_e(cn_url('contact.php')); ?>">Contact</a>
                <?php if ($user): ?>
                    <a class="<?php echo str_contains($active_page, 'dashboard') ? 'active' : ''; ?>" href="<?php echo cn_e(cn_dashboard_url($user['role'])); ?>">Dashboard</a>
                    <a href="<?php echo cn_e(cn_url('logout.php')); ?>">Logout</a>
                <?php else: ?>
                    <a class="<?php echo $active_page === 'login' ? 'active' : ''; ?>" href="<?php echo cn_e(cn_url('login.php')); ?>">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="site-main">
        <div class="container">
            <?php echo cn_render_flash(); ?>
