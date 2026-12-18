<?php
require_once '../includes/auth.php';
requireRole('student');

require_once '../classes/Database.php';
require_once '../classes/Ticket.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject']);
    $category = $_POST['category'];
    $question = trim($_POST['question']);

    if (empty($subject) || empty($category) || empty($question)) {
        $error = "All fields are required.";
    } else {
        $db = new Database();
        $ticket = new Ticket($db->getConnection());

        $newTicketId = $ticket->open($_SESSION['user_id'], $subject, $category, $question);

        if ($newTicketId) {
            $success = "Your ticket ID is #" . $newTicketId;
        } else {
            $error = "Failed to submit ticket. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Ticket - Admissions Inquiry</title>
</head>
<body>
    <h2>Open a New Inquiry Ticket</h2>

    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="POST" action="new_ticket.php">
        <label>Subject:</label><br>
        <input type="text" name="subject" required placeholder="e.g., Missing transcript"><br><br>

        <label>Category:</label><br>
        <select name="category" required>
            <option value="registration">Registration</option>
            <option value="documents">Documents</option>
            <option value="general">General Inquiry</option>
        </select><br><br>

        <label>Question / Details:</label><br>
        <textarea name="question" rows="5" cols="40" required></textarea><br><br>

        <button type="submit">Submit Ticket</button>
    </form>

    <br>
    <a href="student_dashboard.php">Back to My Tickets</a>
</body>
</html>
