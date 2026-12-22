<?php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "student_db"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

echo "Database Connected Successfully!";
?>
