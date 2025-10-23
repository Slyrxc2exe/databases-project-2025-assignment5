<?php
// db.php — shared DB connection. Fill in your CLAMV credentials.
const DB_HOST = 'sql103.infinityfree.com';
const DB_USER = 'if0_40240004';
const DB_PASS = 'Web2025db';
const DB_NAME = 'if0_40240004_a5db';

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "<h1>Database connection failed</h1>";
    echo "<pre>" . htmlspecialchars($mysqli->connect_error) . "</pre>";
    exit;
}

$mysqli->set_charset('utf8mb4');

function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($mysqli->connect_errno) {
    echo "❌ Database connection failed: " . $mysqli->connect_error;
} else {
    echo "✅ Connected successfully to database!";
}

?>
