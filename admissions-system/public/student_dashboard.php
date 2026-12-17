<?php
require_once '../includes/auth.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
</head>
<body>
    <h2>Welcome Student! (User ID: <?= $_SESSION['user_id'] ?>)</h2>
    <p>This is your student dashboard.</p>

    <a href="profile.php">My Profile</a> | 
    <a href="logout.php">Logout</a>
</body>
</html>
