<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/Ticket.php';
require_once '../classes/TicketReply.php';
require_once '../classes/Logger.php'; // استدعاء كلاس التسجيل

// Check if the ticket ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Ticket ID is required.");
}

$database = new Database();
$db = $database->getConnection();

$ticketObj = new Ticket($db);
$replyObj = new TicketReply($db);
$logger = new Logger();

$ticket_id = $_GET['id'];
$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['role']; // 'student' أو 'admin'

// get the ticket details
$ticket = $ticketObj->getById($ticket_id);

if (!$ticket) {
    die("Ticket not found.");
}

// Authorization check: If the user is a student, ensure they own the ticket
if ($current_user_role === 'student' && $ticket['student_id'] != $current_user_id) {
    die("You are not authorized to view this ticket.");
}

//  Handle ticket closure by admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['close_ticket'])) {
    // Only admins can close tickets
    if ($current_user_role !== 'admin') {
        die("You are not authorized to close this ticket.");
    }

    if ($ticket['status'] !== 'closed') {
        if ($ticketObj->close($ticket_id)) {
            // log the closure action
            $logger->log('CLOSED', $ticket_id, $current_user_id);
            
            header("Location: ticket_view.php?id=" . $ticket_id);
            exit();
        }
    }
}

// Handle new reply submission
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    // Check if the ticket is closed before allowing a reply
    if ($ticket['status'] === 'closed') {
        die("This ticket is closed. You cannot add new replies.");
    }

    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        $replyObj->ticket_id = $ticket_id;
        $replyObj->user_id = $current_user_id;
        $replyObj->message = $message;

        if ($replyObj->create()) {
            // log the reply action
            if ($current_user_role === 'admin' && $ticket['status'] === 'open') {
                $ticketObj->updateStatus($ticket_id, 'in_progress');
            }
            
            header("Location: ticket_view.php?id=" . $ticket_id);
            exit();
        } else {
            $error = "حدث خطأ أثناء إرسال الرد.";
        }
    } else {
        $error = "لا يمكن إرسال رد فارغ.";
    }
}

// Fetch all replies for this ticket
$replies = $replyObj->getByTicket($ticket_id);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل التذكرة #<?= htmlspecialchars($ticket['id']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .ticket-header { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .status { padding: 4px 10px; border-radius: 4px; font-size: 14px; background: #e2e8f0; }
        .original-question { background: #f8fafc; padding: 15px; border-right: 4px solid #3b82f6; margin-bottom: 25px; }
        .reply-box { padding: 12px 15px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #e2e8f0; }
        .reply-admin { background: #eff6ff; border-right: 4px solid #2563eb; }
        .reply-student { background: #f9fafb; border-right: 4px solid #9ca3af; }
        .reply-meta { font-size: 12px; color: #666; margin-bottom: 6px; display: flex; justify-content: space-between; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; resize: vertical; box-sizing: border-box; }
        button { background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #1d4ed8; }
        .btn-close { background: #dc2626; margin-top: 0; }
        .btn-close:hover { background: #b91c1c; }
        .closed-notice { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 12px; border-radius: 5px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <!-- رأس التذكرة والسؤال الأصلي -->
    <div class="ticket-header">
        <div>
            <h2><?= htmlspecialchars($ticket['subject']) ?> <span class="status"><?= htmlspecialchars($ticket['status']) ?></span></h2>
            <small>بواسطة: <?= htmlspecialchars($ticket['student_name']) ?> | بتاريخ: <?= $ticket['created_at'] ?></small>
        </div>

        <!-- زر إغلاق التذكرة يظهر للأدمن فقط إذا لم تكن مغلقة -->
        <?php if ($current_user_role === 'admin' && $ticket['status'] !== 'closed'): ?>
            <form method="POST" action="" onsubmit="return confirm('هل أنت متأكد من إغلاق هذه التذكرة؟');">
                <button type="submit" name="close_ticket" class="btn-close">Close Ticket</button>
            </form>
        <?php endif; ?>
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

    <!-- إظهار نموذج الرد فقط إذا لم تكن التذكرة مغلقة -->
    <?php if ($ticket['status'] !== 'closed'): ?>
        <h3>إضافة رد</h3>
        <?php if ($error): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <textarea name="message" rows="4" placeholder="اكتب ردك هنا..." required></textarea>
            <button type="submit">إرسال الرد</button>
        </form>
    <?php else: ?>
        <div class="closed-notice">
            تم إغلاق هذه التذكرة. لا يمكن إضافة ردود جديدة، ولكن يمكنك قراءة المحادثة السابقة.
        </div>
    <?php endif; ?>
</div>

</body>
</html>
