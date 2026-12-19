<?php
require_once '../includes/auth.php';
requireRole('admin');

require_once '../classes/Database.php';
require_once '../classes/Ticket.php';

// get filter parameters from the query string
$statusFilter   = $_GET['status'] ?? '';
$categoryFilter = $_GET['category'] ?? '';

$database = new Database();
$ticketObj = new Ticket($database->getConnection());
$tickets = $ticketObj->getFiltered($statusFilter, $categoryFilter);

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
    <title>لوحة تحكم الإدارة - جميع التذاكر</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>لوحة تحكم إدارة القبول (<?= count($tickets) ?> تذكرة)</h2>
    </div>

    <!-- filter form -->
    <form method="GET" action="admin_dashboard.php" class="filter-bar">
        <div class="filter-item">
            <label>تصفية حسب الحالة</label>
            <select name="status">
                <option value="">الكل</option>
                <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>مفتوحة</option>
                <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>قيد المعالجة</option>
                <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>مغلقة</option>
            </select>
        </div>

        <div class="filter-item">
            <label>تصفية حسب التصنيف</label>
            <select name="category">
                <option value="">الكل</option>
                <option value="registration" <?= $categoryFilter === 'registration' ? 'selected' : '' ?>>التسجيل</option>
                <option value="documents" <?= $categoryFilter === 'documents' ? 'selected' : '' ?>>الوثائق</option>
                <option value="general" <?= $categoryFilter === 'general' ? 'selected' : '' ?>>استفسار عام</option>
            </select>
        </div>

        <div>
            <button type="submit">تطبيق الفلتر</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">إعادة ضبط</a>
        </div>
    </form>

    <?php if (!empty($tickets)): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الطالب</th>
                    <th>الموضوع</th>
                    <th>التصنيف</th>
                    <th>تاريخ الإنشاء</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($t['id']) ?></td>
                        <td><?= htmlspecialchars($t['student_name']) ?></td>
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
    <?php else: ?>
        <p class="muted">لا توجد تذاكر مطابقة للعرض حالياً.</p>
    <?php endif; ?>
</div>

</body>
</html>
