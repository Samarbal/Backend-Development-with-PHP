<?php
require_once '../includes/auth.php';
requireRole('student');

require_once '../classes/Database.php';
require_once '../classes/Ticket.php';

$error = '';
$success = '';
$newTicketId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = $_POST['category'] ?? '';
    $question = trim($_POST['question'] ?? '');

    // define allowed categories to prevent invalid input
    $allowedCategories = ['registration', 'documents', 'general'];

    if (empty($subject) || empty($category) || empty($question)) {
        $error = "جميع الحقول مطلوبة.";
    } elseif (!in_array($category, $allowedCategories, true)) {
        $error = "التصنيف المختار غير صالح.";
    } else {
        $db = new Database();
        $ticket = new Ticket($db->getConnection());

        $newTicketId = $ticket->open($_SESSION['user_id'], $subject, $category, $question);

        if ($newTicketId) {
            $success = "تم إرسال التذكرة بنجاح! رقم التذكرة الخاص بك هو #" . $newTicketId;
        } else {
            $error = "تعذّر إرسال التذكرة، يرجى المحاولة مرة أخرى.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تذكرة جديدة - نظام استفسارات القبول</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>فتح تذكرة استفسار جديدة</h2>
        <a href="student_dashboard.php" class="btn btn-secondary btn-sm">رجوع لتذاكري</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
            — <a href="ticket_view.php?id=<?= (int) $newTicketId ?>">فتح التذكرة الآن</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="new_ticket.php">
        <div class="form-group">
            <label>الموضوع</label>
            <input type="text" name="subject" required placeholder="مثال: نقص في كشف الدرجات">
        </div>

        <div class="form-group">
            <label>التصنيف</label>
            <select name="category" required>
                <option value="registration">التسجيل</option>
                <option value="documents">الوثائق</option>
                <option value="general">استفسار عام</option>
            </select>
        </div>

        <div class="form-group">
            <label>تفاصيل الاستفسار</label>
            <textarea name="question" rows="5" required placeholder="اكتب سؤالك أو مشكلتك بوضوح..."></textarea>
        </div>

        <button type="submit">إرسال التذكرة</button>
    </form>
</div>

</body>
</html>
