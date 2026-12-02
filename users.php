<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
$result = $conn->query("SELECT matric, name, role FROM users");
?>

<!DOCTYPE html>
<html>
<head><title>Users List</title></head>
<body>
    <table border="1">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['matric']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td><a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a></td>
            <td><a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>" onclick="return confirm('Delete this user?');">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="logout.php">Logout</a>
</body>
</html>