<?php
include 'db.php'; // Connect to database

// Insert sample students
$sql_insert = "
INSERT INTO students (name, email)
VALUES
('Alice Johnson', 'alice@example.com'),
('Bob Smith', 'bob@example.com')
";

if ($mysqli->query($sql_insert)) {
    echo "✅ Sample students inserted successfully!<br>";
} else {
    echo "⚠️ Error inserting data: " . $mysqli->error . "<br>";
}

// Retrieve all students
$result = $mysqli->query("SELECT * FROM students");

if ($result->num_rows > 0) {
    echo "<h3>📋 Student List:</h3>";
    echo "<table border='1' cellpadding='6'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
    }

    echo "</table>";
} else {
    echo "No students found.";
}

$mysqli->close();
?>
