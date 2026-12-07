<?php
$pageTitle = $pageTitle ?? 'Task & Event Manager';
$active    = $active ?? 'index';

// One-time flash message (success/danger) shown on any page
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Task &amp; Event Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-dark app-nav">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">📅 Task &amp; Event Manager</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link <?= $active === 'index' ? 'active' : '' ?>" href="index.php">Records</a>
            <a class="nav-link <?= $active === 'create' ? 'active' : '' ?>" href="create.php">Add New</a>
        </div>
    </div>
</nav>
<main class="container my-4">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
