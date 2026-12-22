<?php
include "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) exit("Invalid student ID.");

$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo $stmt->affected_rows > 0
        ? "Student deleted successfully!"
        : "Student record not found.";
} else {
    echo "Unable to delete student.";
}
$stmt->close();
?>
