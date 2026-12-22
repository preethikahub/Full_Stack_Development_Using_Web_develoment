<?php
include "db.php";
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head><title>Student Records</title></head>
<body>
<h2>Registered Students</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th>
</tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo (int)$row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
    <td><?php echo htmlspecialchars($row['department']); ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
