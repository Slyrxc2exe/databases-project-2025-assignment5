<?php
include 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = $mysqli->query("SELECT * FROM students WHERE id = $id")->fetch_assoc();
$ok = null;

if (!$student) {
  header("Location: students.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if ($name !== '' && $email !== '') {
    $n = $mysqli->real_escape_string($name);
    $e = $mysqli->real_escape_string($email);
    $ok = $mysqli->query("UPDATE students SET name='$n', email='$e' WHERE id=$id");
    if ($ok) $student = ['id'=>$id, 'name'=>$name, 'email'=>$email];
  } else {
    $ok = false;
  }
}
include 'partials/header.php';
?>

<h2 class="mb-3"><i class="bi bi-pencil-square"></i> Edit Student</h2>

<?php if ($ok === true): ?>
  <div class="alert alert-success"><i class="bi bi-check2-circle me-1"></i> Student updated successfully.</div>
<?php elseif ($ok === false): ?>
  <div class="alert alert-danger"><i class="bi bi-x-circle me-1"></i> Please enter a valid name and email.</div>
<?php endif; ?>

<div class="card p-4 form-narrow">
  <form method="post" novalidate>
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input class="form-control" type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-warning"><i class="bi bi-save"></i> Save Changes</button>
      <a href="students.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to list</a>
    </div>
  </form>
</div>

<?php include 'partials/footer.php'; ?>
