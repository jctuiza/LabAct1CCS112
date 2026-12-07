<?php
require_once 'db.php';

$records = [];
// TODO: $records = $pdo->query('SELECT ... FROM tasks_events ORDER BY ...')->fetchAll();
// TODO: wrap in try/catch; on error set $_SESSION['flash'] = ['type' => 'danger', 'msg' => '...'];

$pageTitle = 'Records';
$active = 'index';
require 'includes/header.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Tasks &amp; Events</h1>
    <a href="create.php" class="btn btn-primary">+ Add New</a>
</div>

<?php if (!$records): ?>
    <!-- TODO: empty-state message: "No records found." -->
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><!-- TODO: column headings --></tr>
            </thead>
            <tbody>
                <?php foreach ($records as $r): ?>
                    <tr><!-- TODO: <td> cells, wrap every value in e() --></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>