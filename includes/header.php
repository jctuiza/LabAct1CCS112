<?php
$pageTitle = $pageTitle ?? 'Task & Event Manager';
$active    = $active ?? 'index';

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
<!-- TODO: build a styled navbar with links to index.php and create.php; highlight the $active page -->
<nav>
    <a href="index.php">Records</a> | <a href="create.php">Add New</a>
</nav>

<main class="container my-4">
<!-- TODO: style the flash alert (success/danger, dismissible) -->
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>