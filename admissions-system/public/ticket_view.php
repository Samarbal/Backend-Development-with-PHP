<?php 

session_start();

//  sure a succsful login 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

//  call the connection files and classes 
require_once '../classes/Database.php';
require_once '../classes/Ticket.php';   
require_once '../classes/TicketReply.php';

// sure the ticket id is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Ticket ID is required.");
}

// 
$database = new Database(); 
$db = $database->getConnection(); 

$ticketObj = new Ticket($db); 
$replyObj = new TicketReply($db);

$ticket_id = $_GET['id'];
$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['role'];

// get the ticket details
$ticket = $ticketObj->getById($ticket_id);

if (!$ticket) {
    die("Ticket not found.");
}

// Authorization: Students can only view their own tickets (Admins can view all)

if ($current_user_role === 'student' && $ticket['student_id'] != $current_user_id) {
    die("You are not authorized to view this ticket.");
}

//  Handle new reply submission 
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);            

    if (empty($message)) {
        $error = "Reply message cannot be empty.";
    } else {
        $replyObj->ticket_id = $ticket_id;
        $replyObj->user_id = $current_user_id;
        $replyObj->message = $message;

        if ($replyObj->create()) {
            if ($current_user_role === 'admin' && $ticket['status'] === 'open') {
                $ticketObj->updateStatus($ticket_id, 'in_progress');
            }
            // Redirect to the same page to avoid form resubmission
            header("Location: ticket_view.php?id=" . $ticket_id);
            exit();
        } else {
            $error = "Failed to submit reply. Please try again.";
        }
    }


}

//get all replies for this ticket
$replies = $replyObj->getByTicket($ticket_id);


?>

<!--  HTML PAGE -->


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل التذكرة #<?= htmlspecialchars($ticket['id']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .ticket-header { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .status { padding: 4px 10px; border-radius: 4px; font-size: 14px; background: #e2e8f0; }
        .original-question { background: #f8fafc; padding: 15px; border-right: 4px solid #3b82f6; margin-bottom: 25px; }
        .reply-box { padding: 12px 15px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #e2e8f0; }
        .reply-admin { background: #eff6ff; border-right: 4px solid #2563eb; }
        .reply-student { background: #f9fafb; border-right: 4px solid #9ca3af; }
        .reply-meta { font-size: 12px; color: #666; margin-bottom: 6px; display: flex; justify-content: space-between; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; resize: vertical; box-sizing: border-box; }
        button { background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>

<div class="container">
    <!-- رأس التذكرة والسؤال الأصلي -->
    <div class="ticket-header">
        <h2><?= htmlspecialchars($ticket['subject']) ?> <span class="status"><?= htmlspecialchars($ticket['status']) ?></span></h2>
        <small>بواسطة: <?= htmlspecialchars($ticket['student_name']) ?> | بتاريخ: <?= $ticket['created_at'] ?></small>
    </div>

    <div class="original-question">
        <strong>السؤال الأصلي:</strong>
        <p><?= nl2br(htmlspecialchars($ticket['question'])) ?></p>
    </div>

    <!-- قائمة الردود من الأقدم للأحدث -->
    <h3>المحادثة والردود</h3>
    <?php if (!empty($replies)): ?>
        <?php foreach ($replies as $row): ?>
            <div class="reply-box <?= $row['author_role'] === 'admin' ? 'reply-admin' : 'reply-student' ?>">
                <div class="reply-meta">
                    <strong><?= htmlspecialchars($row['author_name']) ?> (<?= $row['author_role'] === 'admin' ? 'الدعم الفني' : 'طالب' ?>)</strong>
                    <span><?= $row['created_at'] ?></span>
                </div>
                <div><?= nl2br(htmlspecialchars($row['message'])) ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color: #777;">لا توجد ردود حتى الآن.</p>
    <?php endif; ?>

    <hr style="margin: 25px 0;">

    <!-- نموذج إضافة رد -->
    <h3>إضافة رد</h3>
    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <textarea name="message" rows="4" placeholder="اكتب ردك هنا..." required></textarea>
        <button type="submit">إرسال الرد</button>
    </form>
</div>

</body>
</html>
