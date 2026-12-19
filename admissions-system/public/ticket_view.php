<?php
require_once '../includes/auth.php';
require_once '../classes/Database.php';
require_once '../classes/Ticket.php';
require_once '../classes/TicketReply.php';
require_once '../classes/Logger.php';

//make sure the tekit id 
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("رقم التذكرة مطلوب.");
}

$database = new Database();
$db = $database->getConnection();

$ticketObj = new Ticket($db);
$replyObj  = new TicketReply($db);
$logger    = new Logger();

$ticket_id         = (int) $_GET['id'];
$current_user_id   = $_SESSION['user_id'];
$current_user_role = $_SESSION['role'];

// get the ticket details
$ticket = $ticketObj->getById($ticket_id);

if (!$ticket) {
    die("التذكرة غير موجودة.");
}

// authorization check: students can only view their own tickets
if ($current_user_role === 'student' && $ticket['student_id'] != $current_user_id) {
    die("غير مسموح لك بعرض هذه التذكرة.");
}

//handle ticket closure by admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['close_ticket'])) {
    if ($current_user_role !== 'admin') {
        die("فقط إدارة القبول يمكنها إغلاق التذاكر.");
    }

    if ($ticket['status'] !== 'closed') {
        if ($ticketObj->close($ticket_id)) {
            $logger->log('CLOSED', $ticket_id, $current_user_id);
            header("Location: ticket_view.php?id=" . $ticket_id);
            exit();
        }
    }
}

//handle new reply submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    // منع الرد من السيرفر إذا كانت التذكرة مغلقة
    if ($ticket['status'] === 'closed') {
        die("هذه التذكرة مغلقة ولا يمكن إضافة ردود جديدة.");
    }

    $message = trim($_POST['message']);

    if (!empty($message)) {
        $replyObj->ticket_id = $ticket_id;
        $replyObj->user_id   = $current_user_id;
        $replyObj->message   = $message;

        if ($replyObj->create()) {
            // عند أول رد من الأدمن تتحول الحالة إلى قيد المعالجة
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

// get the replies for this ticket (ordered from oldest to newest)
$replies = $replyObj->getByTicket($ticket_id);

$statusLabels = [
    'open' => 'مفتوحة',
    'in_progress' => 'قيد المعالجة',
    'closed' => 'مغلقة'
];
$backLink = ($current_user_role === 'admin') ? 'admin_dashboard.php' : 'student_dashboard.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل التذكرة #<?= htmlspecialchars($ticket['id']) ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <div>
            <h2>
                #<?= htmlspecialchars($ticket['id']) ?> - <?= htmlspecialchars($ticket['subject']) ?>
                <span class="badge status-<?= htmlspecialchars($ticket['status']) ?>">
                    <?= htmlspecialchars($statusLabels[$ticket['status']] ?? $ticket['status']) ?>
                </span>
            </h2>
            <small class="muted">
                بواسطة: <?= htmlspecialchars($ticket['student_name']) ?> | بتاريخ: <?= htmlspecialchars($ticket['created_at']) ?>
            </small>
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <a href="<?= $backLink ?>" class="btn btn-secondary btn-sm">رجوع</a>

            <!-- close ticket button for admins only if the ticket is not closed -->
            <?php if ($current_user_role === 'admin' && $ticket['status'] !== 'closed'): ?>
                <form method="POST" action="" onsubmit="return confirm('هل أنت متأكد من إغلاق هذه التذكرة؟');" style="margin: 0;">
                    <button type="submit" name="close_ticket" class="btn-danger btn-sm">إغلاق التذكرة</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!--original question-->
    <div class="original-question">
        <strong>السؤال الأصلي:</strong>
        <p style="margin-bottom: 0;"><?= nl2br(htmlspecialchars($ticket['question'])) ?></p>
    </div>

    <!-- list of replies -->
    <h3>المحادثة والردود</h3>
    <?php if (!empty($replies)): ?>
        <?php foreach ($replies as $row): ?>
            <div class="reply-box <?= $row['author_role'] === 'admin' ? 'reply-admin' : 'reply-student' ?>">
                <div class="reply-meta">
                    <strong><?= htmlspecialchars($row['author_name']) ?> (<?= $row['author_role'] === 'admin' ? 'إدارة القبول' : 'طالب' ?>)</strong>
                    <span><?= htmlspecialchars($row['created_at']) ?></span>
                </div>
                <div><?= nl2br(htmlspecialchars($row['message'])) ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="muted">لا توجد ردود حتى الآن.</p>
    <?php endif; ?>

    <hr style="margin: 24px 0; border: none; border-top: 1px solid #e5e7eb;">

    <!-- form for adding a new reply -->
    <?php if ($ticket['status'] !== 'closed'): ?>
        <h3>إضافة رد</h3>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <textarea name="message" rows="4" placeholder="اكتب ردك هنا..." required></textarea>
            </div>
            <button type="submit">إرسال الرد</button>
        </form>
    <?php else: ?>
        <div class="alert alert-error" style="text-align: center;">
            تم إغلاق هذه التذكرة. لا يمكن إضافة ردود جديدة، ولكن يمكنك قراءة المحادثة السابقة.
        </div>
    <?php endif; ?>
</div>

</body>
</html>
