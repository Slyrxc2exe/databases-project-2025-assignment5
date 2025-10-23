<?php require __DIR__ . '/../layout.php'; ?>
<h2>Add Team</h2>
<form action="team_insert.php" method="post" autocomplete="off">
  <label for="name">Team Name</label>
  <input id="name" name="name" required>
  <label for="formed_on">Formed On</label>
  <input id="formed_on" name="formed_on" type="date">
  <button type="submit">Create Team</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
