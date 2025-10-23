<?php
include 'db.php';
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if ($name !== '' && $email !== '') {
    $n = $mysqli->real_escape_string($name);
    $e = $mysqli->real_escape_string($email);
    $ok = $mysqli->query("INSERT INTO students (name,email) VALUES ('$n','$e')");
  } else {
    $ok = false;
  }
}
include 'partials/header.php';
?>

<h2 class="mb-3"><i class="bi bi-person-plus"></i> Add New Student</h2>

<?php if ($ok === true): ?>
  <div class="alert alert-success"><i class="bi bi-check2-circle me-1"></i> Student added successfully.</div>
<?php elseif ($ok === false): ?>
  <div class="alert alert-danger"><i class="bi bi-x-circle me-1"></i> Please enter a valid name and email.</div>
<?php endif; ?>

<div class="card p-4 form-narrow">
  <form method="post" novalidate>
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input class="form-control" type="text" name="name" placeholder="Full name">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" type="email" name="email" placeholder="name@example.com">
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-teal"><i class="bi bi-plus-lg"></i> Add Student</button>
      <a href="students.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to list</a>
    </div>
  </form>
</div>

<?php include 'partials/footer.php'; ?>
