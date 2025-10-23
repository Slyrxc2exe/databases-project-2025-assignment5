<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$code = trim($_POST['code'] ?? '');
$name = trim($_POST['name'] ?? '');
$sem  = trim($_POST['semester'] ?? '');

$ok=false; $err='';
try {
  $stmt = $mysqli->prepare("INSERT INTO course(code,name,semester) VALUES (?,?,?)");
  $stmt->bind_param('sss', $code, $name, $sem);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $ok = true;
} catch (Throwable $e) { $err = $e->getMessage(); }
?>
<h2>Course – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Inserted course <?=h($code)?> (<?=h($name)?>).</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
