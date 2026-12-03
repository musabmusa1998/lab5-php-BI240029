<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$matric = $_GET['matric'] ?? '';
// Do not allow deleting the account that is currently logged in
if ($matric !== '' && $matric !== $_SESSION['matric']) {
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();
}
header("Location: users.php");
exit;
