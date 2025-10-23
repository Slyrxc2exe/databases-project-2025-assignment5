<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$first = trim($_POST['first_name'] ?? '');
$last  = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$office= trim($_POST['office'] ?? '');
$title = trim($_POST['title'] ?? '');

$ok = false; $err = '';
$mysqli->begin_transaction();
try {
  $stmt = $mysqli->prepare("INSERT INTO person(first_name,last_name,email,person_type) VALUES (?,?,?,'instructor')");
  $stmt->bind_param('sss', $first, $last, $email);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $pid = $stmt->insert_id;

  $stmt2 = $mysqli->prepare("INSERT INTO instructor(instructor_id,office,title) VALUES (?,?,?)");
  $stmt2->bind_param('iss', $pid, $office, $title);
  if (!$stmt2->execute()) throw new Exception($stmt2->error);

  $mysqli->commit();
  $ok = true;
} catch (Throwable $e) {
  $mysqli->rollback();
  $err = $e->getMessage();
}
?>
<h2>Instructor – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Inserted instructor <?=h($first.' '.$last)?>.</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
