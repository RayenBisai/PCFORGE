<?php
session_start();
require_once 'db_connection.php';

// check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// check password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all password fields.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirm password do not match.';
    } else {
        // check current password 
        $stmt = $pdo->prepare('SELECT password FROM users WHERE id = :id');
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            // update password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
            $update_stmt->bindParam(':password', $new_password_hash, PDO::PARAM_STR);
            $update_stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
            if ($update_stmt->execute()) {
                $message = 'Password changed successfully.';
            } else {
                $error = 'Failed to update password. Please try again.';
            }
        } else {
            $error = 'Current password is incorrect.';
        }
    }
}

$stmt = $pdo->prepare('SELECT username FROM users WHERE id = :id');
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

$username = $user ? htmlspecialchars($user['username']) : 'Unknown';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>User Info</title>
    <style>
    
      body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
      }
     
      .container.mt-5 {
        flex: 1;
      }
      
      .footer {
        margin-top: auto;
      }
    </style>
</head>
<body>
     <?php include 'views/header.php'; ?>
    <div class="container mt-5">
    <h2>User Information</h2>
    <p><strong>Username:</strong> <?php echo $username; ?></p>

    <h3>Purchase History</h3>
    <p>No purchase history available.</p>

    <h3>Change Password</h3>
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="userinfo.php">
        <input type="hidden" name="change_password" value="1" />
        <div class="mb-3">
            <label for="current_password" class="form-label">Current Password</label>
            <input type="password" id="current_password" name="current_password" class="form-control" required />
        </div>
        <div class="mb-3">
            <label for="new_password" class="form-label">New Password</label>
            <input type="password" id="new_password" name="new_password" class="form-control" required />
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
        </div>
        <button type="submit" class="btn btn-primary">Change Password</button>
    </form>
</div>
<div class="footer">
    <p>&copy; 2025 Mijn Website. Alle rechten voorbehouden.</p>
</div>
</body>
</html>
