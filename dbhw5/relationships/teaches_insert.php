<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$instructor_id = intval($_POST['instructor_id'] ?? 0);
$course_id     = intval($_POST['course_id'] ?? 0);

$ok=false; $err='';
try {
  $stmt = $mysqli->prepare("INSERT INTO teaches(instructor_id, course_id) VALUES (?,?)");
  $stmt->bind_param('ii', $instructor_id, $course_id);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $ok=true;
} catch (Throwable $e) { $err = $e->getMessage(); }
?>
<h2>Teaches – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Linked instructor #<?=h($instructor_id)?> to course #<?=h($course_id)?>.</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
