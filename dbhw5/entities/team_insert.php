<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$name = trim($_POST['name'] ?? '');
$dt   = $_POST['formed_on'] ?? null;
if ($dt === '') $dt = null;

$ok=false; $err='';
try {
  $stmt = $mysqli->prepare("INSERT INTO team(name, formed_on) VALUES (?, ?)");
  $stmt->bind_param('ss', $name, $dt);
  if (!$stmt->execute()) throw new Exception($stmt->error);
  $ok = true;
} catch (Throwable $e) { $err = $e->getMessage(); }
?>
<h2>Team – Insert result</h2>
<?php if ($ok): ?>
  <p class="ok">✅ Inserted team <?=h($name)?>.</p>
<?php else: ?>
  <p class="err">❌ Failed: <?=h($err)?></p>
<?php endif; ?>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
