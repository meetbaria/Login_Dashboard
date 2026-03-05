<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['user_id'];
$message = '';

// Handle details update if permitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_self'])) {
    // Double check permission before saving
    $check = $conn->query("SELECT can_edit FROM users WHERE id=$id")->fetch_assoc();
    if ($check['can_edit']) {
        $name = $conn->real_escape_string($_POST['name']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $email = $conn->real_escape_string($_POST['email']);
        
        $conn->query("UPDATE users SET name='$name', gender='$gender', email='$email' WHERE id=$id");
        $message = "Your details have been updated.";
    }
}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout-btn">Logout</a>
        <h2>Welcome, <?= htmlspecialchars($user['username']) ?></h2>
        
        <?php if($message) echo "<div class='alert' style='background:#d4edda;'>$message</div>"; ?>

        <?php if ($user['can_view']): ?>
            <h3>Your Information</h3>
            <table>
                <tr><th>Name</th><td><?= htmlspecialchars($user['name'] ?? 'Not set') ?></td></tr>
                <tr><th>Gender</th><td><?= htmlspecialchars($user['gender'] ?? 'Not set') ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars($user['email'] ?? 'Not set') ?></td></tr>
            </table>
        <?php else: ?>
            <div class="alert" style="background:#f8d7da; color:#721c24;">
                You do not have permission to view your details. Please contact the admin.
            </div>
        <?php endif; ?>

        <?php if ($user['can_edit']): ?>
            <div class="edit-form">
                <h3>Edit Your Information</h3>
                <form method="POST" action="">
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    <select name="gender">
                        <option value="Male" <?= $user['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $user['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    <button type="submit" name="update_self">Update My Details</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>