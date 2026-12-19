<?php
require_once '../includes/auth.php';
requireRole('student');

require_once '../classes/Database.php';
require_once '../classes/Ticket.php';

$db = new Database();
$ticketObj = new Ticket($db->getConnection());
$myTickets = $ticketObj->getByStudent($_SESSION['user_id']);

// translate status and category values to Arabic for display
$statusLabels = [
    'open' => 'مفتوحة',
    'in_progress' => 'قيد المعالجة',
    'closed' => 'مغلقة'
];
$categoryLabels = [
    'registration' => 'التسجيل',
    'documents' => 'الوثائق',
    'general' => 'استفسار عام'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تذاكري - لوحة الطالب</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>تذاكر الاستفسار الخاصة بي (<?= count($myTickets) ?>)</h2>
        <a href="new_ticket.php" class="btn">+ فتح تذكرة جديدة</a>
    </div>

    <?php if (empty($myTickets)): ?>
        <p class="muted">لم تقم بفتح أي تذاكر حتى الآن.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>الموضوع</th>
                    <th>التصنيف</th>
                    <th>تاريخ الإنشاء</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myTickets as $t): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($t['id']) ?></td>
                        <td><?= htmlspecialchars($t['subject']) ?></td>
                        <td><?= htmlspecialchars($categoryLabels[$t['category']] ?? $t['category']) ?></td>
                        <td><?= htmlspecialchars($t['created_at']) ?></td>
                        <td>
                            <span class="badge status-<?= htmlspecialchars($t['status']) ?>">
                                <?= htmlspecialchars($statusLabels[$t['status']] ?? $t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="ticket_view.php?id=<?= (int) $t['id'] ?>" class="btn btn-sm">عرض</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
