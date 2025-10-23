<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$students = $mysqli->query("
  SELECT s.student_id AS id,
         CONCAT(s.matric_no, ' – ', p.first_name, ' ', p.last_name) AS label
  FROM student s JOIN person p ON p.person_id = s.student_id
  ORDER BY s.matric_no
");

$courses = $mysqli->query("SELECT course_id AS id, code AS label FROM course ORDER BY code");
?>
<h2>Create Enrollment</h2>
<form action="enrollment_insert.php" method="post">
  <label for="student_id">Student</label>
  <select id="student_id" name="student_id" required>
    <option value="" disabled selected>Choose a student</option>
    <?php while($row = $students->fetch_assoc()): ?>
      <option value="<?=h($row['id'])?>"><?=h($row['label'])?></option>
    <?php endwhile; ?>
  </select>

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id" required>
    <option value="" disabled selected>Choose a course</option>
    <?php while($row = $courses->fetch_assoc()): ?>
      <option value="<?=h($row['id'])?>"><?=h($row['label'])?></option>
    <?php endwhile; ?>
  </select>

  <label for="enrollment_role">Role</label>
  <select id="enrollment_role" name="enrollment_role" required>
    <option value="student">student</option>
    <option value="tutor">tutor</option>
  </select>

  <label for="enrolled_on">Enrolled On</label>
  <input id="enrolled_on" name="enrolled_on" type="date" required>

  <button type="submit">Create Enrollment</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
