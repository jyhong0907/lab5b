<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit();
}

$matric = $_GET['matric'];
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head><title>Update User</title></head>
<body>
    <h2>Update User</h2>
    <form method="POST" action="">
        Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" readonly><br>
        Name <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
        Access Level <input type="text" name="role" value="<?php echo htmlspecialchars($user['role']); ?>" required><br>
        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>