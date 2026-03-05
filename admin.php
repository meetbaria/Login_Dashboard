<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';

// Handle user updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $id = (int)$_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $email = $conn->real_escape_string($_POST['email']);
    $can_view = isset($_POST['can_view']) ? 1 : 0;
    $can_edit = isset($_POST['can_edit']) ? 1 : 0;

    $sql = "UPDATE users SET name='$name', gender='$gender', email='$email', can_view=$can_view, can_edit=$can_edit WHERE id=$id";
    if ($conn->query($sql)) {
        $message = "User updated successfully!";
    }
}

$users = $conn->query("SELECT * FROM users WHERE role='user'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout-btn">Logout</a>
        <h2>Admin Dashboard</h2>
        <?php if($message) echo "<div class='alert' style='background:#d4edda; color:#155724;'>$message</div>"; ?>
        
        <h3>Manage Users</h3>
        <?php while($row = $users->fetch_assoc()): ?>
            <div class="edit-form">
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    
                    <label>Username: <strong><?= $row['username'] ?></strong></label>
                    <input type="text" name="name" value="<?= $row['name'] ?>" placeholder="Full Name">
                    
                    <select name="gender">
                        <option value="Male" <?= $row['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $row['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                    
                    <input type="email" name="email" value="<?= $row['email'] ?>" placeholder="Email Address">
                    
                    <div class="checkbox-group">
                        <input type="checkbox" name="can_view" id="view_<?= $row['id'] ?>" <?= $row['can_view'] ? 'checked' : '' ?>>
                        <label for="view_<?= $row['id'] ?>">Can View Details</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" name="can_edit" id="edit_<?= $row['id'] ?>" <?= $row['can_edit'] ? 'checked' : '' ?>>
                        <label for="edit_<?= $row['id'] ?>">Can Edit Details</label>
                    </div>
                    
                    <button type="submit" name="update_user">Save Permissions & Details</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>