<?php
require_once '../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Welcome Admissions Admin! (User ID: <?= $_SESSION['user_id'] ?>)</h2>
    <p>This is the Admissions staff dashboard.</p>

    <a href="profile.php">My Profile</a> | 
    <a href="logout.php">Logout</a>
</body>
</html>
