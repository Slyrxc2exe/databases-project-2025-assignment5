<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Manager</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-teal shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/students.php"><i class="bi bi-mortarboard"></i> Student Manager</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
		<li class="nav-item"><a class="nav-link <?= $current==='add_student_team.php'?'active':'' ?>" href="/add_student_team.php"><i class="bi bi-link-45deg"></i> Add Student-		Team</a></li>

        <li class="nav-item"><a class="nav-link <?= $current==='students.php'?'active':'' ?>" href="/students.php"><i class="bi bi-people"></i> Students</a></li>
        <li class="nav-item"><a class="nav-link <?= $current==='add_student.php'?'active':'' ?>" href="/add_student.php"><i class="bi bi-person-plus"></i> Add Student</a></li>
        <li class="nav-item"><a class="nav-link <?= $current==='index.php'?'active':'' ?>" href="/index.php"><i class="bi bi-house"></i> Home</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="py-4">
  <div class="container">
