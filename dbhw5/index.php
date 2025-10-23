<?php include 'partials/header.php'; ?>
<div class="row g-4">
  <div class="col-md-6">
    <div class="card p-4 h-100">
      <h4><i class="bi bi-people"></i> Manage Students</h4>
      <p class="text-muted mb-4">View, search, sort, edit and remove students in the database.</p>
      <a href="students.php" class="btn btn-teal"><i class="bi bi-list-task"></i> Go to Students</a>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-4 h-100">
      <h4><i class="bi bi-person-plus"></i> Add Student</h4>
      <p class="text-muted mb-4">Add a new record to the students table using a clean form.</p>
      <a href="add_student.php" class="btn btn-outline-secondary"><i class="bi bi-plus-lg"></i> Add New</a>
    </div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
