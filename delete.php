<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET['matric'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $_GET['matric']);
    $stmt->execute();
    $stmt->close();
}

header("Location: users.php");
exit();
?>