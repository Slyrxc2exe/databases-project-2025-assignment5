<?php
include 'db.php';

// delete
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $mysqli->query("DELETE FROM students WHERE id = $id");
  header("Location: students.php");
  exit;
}

// search + sort
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$order = (isset($_GET['order']) && in_array($_GET['order'], ['ASC','DESC'])) ? $_GET['order'] : 'ASC';
$sort_by = (isset($_GET['sort_by']) && in_array($_GET['sort_by'], ['id','name','email'])) ? $_GET['sort_by'] : 'id';

$like = $mysqli->real_escape_string($search);
$sql = "SELECT * FROM students
        WHERE name LIKE '%$like%' OR email LIKE '%$like%'
        ORDER BY $sort_by $order";
$result = $mysqli->query($sql);

// for connection flash
$connected = !$mysqli->connect_errno;

include 'partials/header.php';
?>

<?php if ($connected): ?>
  <div class="alert alert-success d-flex align-items-center" role="alert">
    <i class="bi bi-check2-circle me-2"></i> Connected successfully to database!
  </div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
  <h2 class="m-0"><i class="bi bi-people"></i> Students</h2>
  <a href="add_student.php" class="btn btn-teal"><i class="bi bi-person-plus"></i> Add New Student</a>
</div>

<div class="card p-3 mb-3">
  <form class="row g-2 align-items-end">
    <div class="col-sm-6 col-md-5">
      <label class="form-label">Search</label>
      <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search name or email...">
    </div>
    <div class="col-sm-3 col-md-2">
      <label class="form-label">Sort by</label>
      <select class="form-select" name="sort_by">
        <option value="id"    <?= $sort_by==='id'?'selected':'' ?>>ID</option>
        <option value="name"  <?= $sort_by==='name'?'selected':'' ?>>Name</option>
        <option value="email" <?= $sort_by==='email'?'selected':'' ?>>Email</option>
      </select>
    </div>
    <div class="col-sm-3 col-md-2">
      <label class="form-label">Order</label>
      <select class="form-select" name="order">
        <option value="ASC"  <?= $order==='ASC'?'selected':'' ?>>Ascending</option>
        <option value="DESC" <?= $order==='DESC'?'selected':'' ?>>Descending</option>
      </select>
    </div>
    <div class="col-sm-12 col-md-3">
      <button class="btn btn-teal w-100"><i class="bi bi-sort-alpha-down"></i> Apply</button>
    </div>
  </form>
</div>

<div class="card p-0">
  <div class="table-responsive">
    <table class="table align-middle m-0">
      <thead>
        <tr>
          <th style="width: 80px;">ID</th>
          <th>Name</th>
          <th>Email</th>
          <th style="width: 210px;">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($result && $result->num_rows): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><span class="badge rounded-pill badge-id"><?= (int)$row['id'] ?></span></td>
            <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
            <td><i class="bi bi-envelope text-muted me-1"></i><?= htmlspecialchars($row['email']) ?></td>
            <td>
              <a class="btn btn-sm btn-warning me-2" href="edit_student.php?id=<?= (int)$row['id'] ?>">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a class="btn btn-sm btn-danger"
                 href="?delete=<?= (int)$row['id'] ?>"
                 onclick="return confirm('Delete this student?');">
                <i class="bi bi-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4" class="text-center py-4 text-muted">No students found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
