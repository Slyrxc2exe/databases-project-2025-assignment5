<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../layout.php';

$instructors = $mysqli->query("
  SELECT i.instructor_id AS id,
         CONCAT(p.first_name,' ',p.last_name,' (',p.email,')') AS label
  FROM instructor i JOIN person p ON p.person_id = i.instructor_id
  ORDER BY p.last_name, p.first_name
");
$courses = $mysqli->query("SELECT course_id AS id, code AS label FROM course ORDER BY code");
?>
<h2>Link Teaches</h2>
<form action="teaches_insert.php" method="post">
  <label for="instructor_id">Instructor</label>
  <select id="instructor_id" name="instructor_id" required>
    <option value="" disabled selected>Choose an instructor</option>
    <?php while($r = $instructors->fetch_assoc()): ?>
      <option value="<?=h($r['id'])?>"><?=h($r['label'])?></option>
    <?php endwhile; ?>
  </select>

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id" required>
    <option value="" disabled selected>Choose a course</option>
    <?php while($r = $courses->fetch_assoc()): ?>
      <option value="<?=h($r['id'])?>"><?=h($r['label'])?></option>
    <?php endwhile; ?>
  </select>

  <button type="submit">Create Teaches Link</button>
</form>
<p><a href="/index.php">Back to Maintenance</a></p>
<?php require __DIR__ . '/../footer.php'; ?>
