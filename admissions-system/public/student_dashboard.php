<?php
require_once '../includes/auth.php';
requireRole('student');


require_once '../classes/Database.php';
require_once '../classes/Ticket.php';

$db = new Database();
$ticketObj = new Ticket($db->getConnection());
$myTickets = $ticketObj->getByStudent($_SESSION['user_id']); 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
</head>
<body>
    <h2>My Admissions Tickets</h2>
    <p>
        <a href="new_ticket.php">+ Open New Ticket</a> | 
        <a href="profile.php">My Profile</a> | 
        <a href="logout.php">Logout</a>
    </p>

    <?php if (empty($myTickets)): ?>
        <p>You haven't opened any tickets yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myTickets as $t): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($t['id']) ?></td>
                        <td><?= htmlspecialchars($t['subject']) ?></td>
                        <td><?= htmlspecialchars($t['category']) ?></td>
                        <td><?= htmlspecialchars($t['created_at']) ?></td>
                        <td><strong><?= htmlspecialchars($t['status']) ?></strong></td>
                        <td><a href="view_ticket.php?id=<?= $t['id'] ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </body>
</html>
