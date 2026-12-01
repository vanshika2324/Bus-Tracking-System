<?php
require_once __DIR__ . '/auth.php';
require_admin();

$page_title = $page_title ?? APP_NAME;
$active_page = $active_page ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="brand">
            <span class="brand-icon"><i class="bi bi-bus-front"></i></span>
            <span>College Bus</span>
        </a>
        <nav class="sidebar-nav">
            <a class="<?php echo $active_page === 'dashboard' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="<?php echo $active_page === 'drivers' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/drivers.php"><i class="bi bi-person-badge"></i> Manage Drivers</a>
            <a class="<?php echo $active_page === 'routes' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/routes.php"><i class="bi bi-signpost-2"></i> Manage Routes</a>
            <a class="<?php echo $active_page === 'buses' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/buses.php"><i class="bi bi-bus-front"></i> Manage Buses</a>
            <a class="<?php echo $active_page === 'student' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/student/index.php" target="_blank"><i class="bi bi-eye"></i> Student Preview</a>
            <a href="<?php echo BASE_URL; ?>/admin/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow mb-1">Admin Panel</p>
                <h1><?php echo e($page_title); ?></h1>
            </div>
            <div class="admin-pill">
                <i class="bi bi-shield-lock"></i>
                <?php echo e($_SESSION['admin_username'] ?? 'admin'); ?>
            </div>
        </header>
        <?php show_flash(); ?>
