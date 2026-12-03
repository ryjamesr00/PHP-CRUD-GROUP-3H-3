<<<<< HEAD
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';
require_once 'functions.php';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM students";
$params = [];

if ($q !== '') {
    $sql .= " WHERE student_number LIKE :q OR first_name LIKE :q OR last_name LIKE :q
              OR email LIKE :q OR course LIKE :q";
    $params['q'] = '%' . $q . '%';
}
$sql .= " ORDER BY created_at DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
$flash = flash_message();
$pageTitle = 'Students';
require 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="h2 mb-1">Student Records</h1>
    <p class="text-secondary mb-0">Create, view, update, and delete student information.</p>
  </div>
  <a href="create.php" class="btn btn-primary">+ Add Student</a>
</div>

<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<form class="row g-2 mb-3" method="get" action="index.php">
  <div class="col-sm-9 col-md-10">
    <label for="q" class="visually-hidden">Search students</label>
    <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>"
      placeholder="Search by student number, name, email, or course">
  </div>
  <div class="col-sm-3 col-md-2 d-grid">
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </div>
  <?php if ($q !== ''): ?><div class="col-12"><a href="index.php" class="small">Clear search</a></div><?php endif; ?>
</form>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Student No.</th><th>Full Name</th><th>Email</th><th>Course</th><th>Year</th><th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$students): ?>
        <tr><td colspan="6" class="text-center text-secondary py-4">No student records found.</td></tr>
      <?php else: foreach ($students as $student): ?>
        <tr>
          <td><?= e($student['student_number']) ?></td>
          <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
          <td><?= e($student['email']) ?></td>
          <td><?= e($student['course']) ?></td>
          <td><?= e($student['year_level']) ?></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="read.php?id=<?= (int)$student['id'] ?>">View</a>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$student['id'] ?>">Edit</a>
            <form class="d-inline" method="post" action="delete.php" onsubmit="return confirmDelete();">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<p class="text-secondary small mt-2">Records found: <?= count($students) ?></p>
<?php require 'footer.php'; ?>