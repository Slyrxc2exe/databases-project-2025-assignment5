<?php
include 'db.php';
include 'partials/header.php';

// Fetch students
$students = $conn->query("SELECT id, name FROM students ORDER BY name");
$teams = $conn->query("SELECT id, name FROM teams ORDER BY name");

// Handle form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $team_id = $_POST['team_id'];
    if (!empty($student_id) && !empty($team_id)) {
        $stmt = $conn->prepare("INSERT INTO student_team (student_id, team_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $student_id, $team_id);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success mt-3'>Student linked to team successfully!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $stmt->error . "</div>";
        }
    }
}
?>

<div class="card p-4 shadow-sm form-narrow mx-auto">
  <h3 class="mb-3 text-center"><i class="bi bi-link-45deg"></i> Link Student to Team</h3>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Select Student</label>
      <select class="form-select" name="student_id" required>
        <option value="">-- Choose Student --</option>
        <?php while ($s = $students->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Select Team</label>
      <select class="form-select" name="team_id" required>
        <option value="">-- Choose Team --</option>
        <?php while ($t = $teams->fetch_assoc()): ?>
          <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <button type="submit" class="btn btn-teal w-100">Link</button>
  </form>
</div>

<?php include 'partials/footer.php'; ?>
