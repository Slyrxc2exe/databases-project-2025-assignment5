<?php require __DIR__ . '/../layout.php'; ?>
<h2>Add Instructor</h2>
<form action="instructor_insert.php" method="post" autocomplete="off">
  <label for="first_name">First Name</label>
  <input id="first_name" name="first_name" required>
  <label for="last_name">Last Name</label>
  <input id="last_name" name="last_name" required>
  <label for="email">Email</label>
  <input id="email" name="email" type="email" required>
  <label for="office">Office</label>
  <input id="office" name="office" placeholder="e.g., Research I, Room 123">
  <label for="title">Title</label>
  <input id="title" name="title" placeholder="e.g., Prof. Dr.">
  <button type="submit">Create Instructor</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
