<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric     = trim($_POST['matric']);
    $name       = trim($_POST['name']);
    $role       = trim($_POST['role']);

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $old_matric);
    try {
        $stmt->execute();
        if ($old_matric === $_SESSION['matric']) {
            $_SESSION['matric'] = $matric;
            $_SESSION['name']   = $name;
            $_SESSION['role']   = $role;
        }
        header("Location: users.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        die("Update failed: matric already exists or data is invalid. <a href='users.php'>Back</a>");
    }
}

$matric = $_GET['matric'] ?? '';
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$user) {
    die("User not found. <a href='users.php'>Back</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Update User</h1>
<form method="post" action="update.php">
    <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($user['matric']); ?>">
    <label>Matric <input type="text" name="matric" maxlength="10" value="<?php echo htmlspecialchars($user['matric']); ?>" required></label><br>
    <label>Name <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($user['name']); ?>" required></label><br>
    <label>Access Level <input type="text" name="role" maxlength="10" value="<?php echo htmlspecialchars($user['role']); ?>" required></label><br>
    <input type="submit" value="Update"> <a href="users.php">Cancel</a>
</form>
</body>
</html>
