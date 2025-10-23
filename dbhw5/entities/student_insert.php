<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$first = trim($_POST['first_name'] ?? '');
$last  = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$matno = trim($_POST['matric_no'] ?? '');
$prog  = trim($_POST['study_program'] ?? '');

$ok = false; $err = '';
$mysqli->begin_transaction();
try {
  // Insert into person (assuming AUTO_INCREMENT person_id and a person_type column)
  $stmt = $mysqli->prepare("INSERT INTO person(first_name,last_name,email,person_type) VALUES (?,?,?,'student')");
  $stmt->bind_param('sss', $first, $last, $email);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $person_id = $stmt->insert_id;

  // Insert into student (PK equals person_id)
  $stmt2 = $mysqli->prepare("INSERT INTO student(student_id,matric_no,study_program) VALUES (?,?,?)");
  $stmt2->bind_param('iss', $person_id, $matno, $prog);
  if (!$stmt2->execute()) throw new Exception($stmt2->error);

  $mysqli->commit();
  $ok = true;
} catch (Throwable $e) {
  $mysqli->rollback();
  $err = $e->getMessage();
}
?>
<h2>Student – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Inserted student <?=h($first.' '.$last)?> (<?=h($matno)?>).</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
