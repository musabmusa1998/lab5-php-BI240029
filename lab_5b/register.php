<?php
require 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST['matric']);
    $name     = trim($_POST['name']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "Please fill in all fields.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hash, $role);
        try {
            $stmt->execute();
            $message = "Registration successful. You can now <a href='login.php'>login</a>.";
        } catch (mysqli_sql_exception $e) {
            $message = "Matric already registered or data is invalid.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="post" action="register.php">
    <label>Matric: <input type="text" name="matric" maxlength="10" required></label><br>
    <label>Name: <input type="text" name="name" maxlength="100" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <label>Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="lecturer">lecturer</option>
            <option value="student">student</option>
        </select>
    </label><br>
    <input type="submit" value="Submit">
</form>
<p><?php echo $message; ?></p>
</body>
</html>
