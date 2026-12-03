<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';
$result = $conn->query("SELECT matric, name, role FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<p>Logged in as <?php echo htmlspecialchars($_SESSION['name']); ?> | <a href="logout.php">Logout</a></p>
<table>
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th colspan="2">Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['matric']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['role']); ?></td>
        <td><a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a></td>
        <td><a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
               onclick="return confirm('Delete this user?');">Delete</a></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
