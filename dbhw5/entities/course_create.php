<?php require __DIR__ . '/../layout.php'; ?>
<h2>Add Course</h2>
<form action="course_insert.php" method="post" autocomplete="off">
  <label for="code">Course Code</label>
  <input id="code" name="code" required>
  <label for="name">Course Name</label>
  <input id="name" name="name" required>
  <label for="semester">Semester</label>
  <input id="semester" name="semester" placeholder="e.g., Fall 2025">
  <button type="submit">Create Course</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
