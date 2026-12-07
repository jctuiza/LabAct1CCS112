<?php
require_once 'db.php';

$errors = [];
$old = ['title' => ''];   // TODO: add the other fields (category, event_date, event_time, location, priority, description, status)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['title'] = trim($_POST['title'] ?? '');

    // TODO: server-side validation (required fields, valid date/time, allowed dropdown values, max lengths)
    //       push messages into $errors[]

    if (!$errors) {
        // TODO: prepared INSERT with named placeholders, then $stmt->execute([...])
        // TODO: on success -> $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Entry added successfully!'];
        //                      header('Location: index.php'); exit;
    }
}

$pageTitle = 'Add Entry';
$active = 'create';
require 'includes/header.php';
?>
<h1 class="h3">Add New Entry</h1>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" action="create.php" novalidate>
    <label for="title" class="form-label">Title *</label>
    <input type="text" id="title" name="title" class="form-control" value="<?= e($old['title']) ?>">

    <!-- TODO: category (select), event_date (date), event_time (time), location (text),
               priority (select), status (select), description (textarea) -->

    <button type="submit" class="btn btn-primary mt-3">Save Entry</button>
    <a href="index.php" class="btn btn-outline-secondary mt-3">Cancel</a>
</form>

<?php require 'includes/footer.php'; ?>