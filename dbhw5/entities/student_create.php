<?php require __DIR__ . '/../layout.php'; ?>
<h2>Add Student</h2>
<form action="student_insert.php" method="post" autocomplete="off">
  <label for="first_name">First Name</label>
  <input id="first_name" name="first_name" required>
  <label for="last_name">Last Name</label>
  <input id="last_name" name="last_name" required>
  <label for="email">Email</label>
  <input id="email" name="email" type="email" required>
  <label for="matric_no">Matriculation No.</label>
  <input id="matric_no" name="matric_no" required>
  <label for="study_program">Study Program</label>
  <input id="study_program" name="study_program" required>
  <button type="submit">Create Student</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
