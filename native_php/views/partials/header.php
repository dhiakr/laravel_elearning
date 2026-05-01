<?php $currentUser = $user ?? Auth::user(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(app_config('app_name')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(url('home')) ?>"><?= e(app_config('app_name')) ?></a>
    <nav class="nav" aria-label="Primary">
        <a href="<?= e(url('courses')) ?>">Courses</a>
        <?php if ($currentUser): ?>
            <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
            <?php if (in_array($currentUser['role'], ['admin', 'instructor'], true)): ?>
                <a href="<?= e(url('admin/courses')) ?>">Manage</a>
            <?php endif; ?>
            <span class="muted"><?= e($currentUser['name']) ?></span>
            <a class="button ghost" href="<?= e(url('logout')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>">Login</a>
            <a class="button" href="<?= e(url('register')) ?>">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if ($message = flash('error')): ?>
        <div class="alert error"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($message = flash('success')): ?>
        <div class="alert success"><?= e($message) ?></div>
    <?php endif; ?>
