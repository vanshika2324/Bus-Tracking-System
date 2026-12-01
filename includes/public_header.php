<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? APP_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="public-body">
<nav class="navbar navbar-expand-lg public-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/student/index.php"><i class="bi bi-bus-front-fill me-2"></i><?php echo APP_NAME; ?></a>
        <a class="btn btn-outline-light btn-sm" href="<?php echo BASE_URL; ?>/admin/login.php">Admin Login</a>
    </div>
</nav>
