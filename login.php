<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            header("Location: users.php");
            exit();
        }
    }
    $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php else: ?>
        <form method="POST" action="">
            Matric: <input type="text" name="matric" required><br>
            Password: <input type="password" name="password" required><br>
            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>