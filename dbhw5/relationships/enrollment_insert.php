<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$student_id = intval($_POST['student_id'] ?? 0);
$course_id  = intval($_POST['course_id'] ?? 0);
$role       = $_POST['enrollment_role'] ?? 'student';
$enrolled   = $_POST['enrolled_on'] ?? null;

$ok=false; $err='';
try {
  $stmt = $mysqli->prepare("INSERT INTO enrollment(student_id, course_id, enrollment_role, enrolled_on) VALUES (?,?,?,?)");
  $stmt->bind_param('iiss', $student_id, $course_id, $role, $enrolled);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $ok=true;
} catch (Throwable $e) { $err = $e->getMessage(); }
?>
<h2>Enrollment – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Linked student #<?=h($student_id)?> to course #<?=h($course_id)?> as <?=h($role)?>.</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
