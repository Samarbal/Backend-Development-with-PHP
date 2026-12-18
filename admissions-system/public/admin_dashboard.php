<?php
session_start();


require_once '../includes/auth.php';
requireRole('admin');
require_once '../classes/Database.php';
require_once '../classes/Ticket.php'; 

$database = new Database();
$db = $database->getConnection();

$ticketObj = new Ticket($db);
$tickets = $ticketObj->getAll();
?>




<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الإدارة - جميع التذاكر</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background-color: #f8fafc; color: #333; }
        tr:hover { background-color: #f1f5f9; }
        .badge { padding: 4px 10px; border-radius: 4px; font-size: 13px; font-weight: bold; }
        .status-open { background: #dbeafe; color: #1e40af; }
        .status-in_progress { background: #fef3c7; color: #92400e; }
        .status-closed { background: #e2e8f0; color: #475569; }
        .btn-view { background: #2563eb; color: #fff; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-view:hover { background: #1d4ed8; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <div>
            <h2>لوحة تحكم الإدارة (Admissions Admin)</h2>
            <small>رقم المستخدم: <?= htmlspecialchars($_SESSION['user_id']) ?></small>
        </div>
        <div>
            <a href="profile.php">My Profile</a> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <h3>جميع تذاكر الطلاب (<?= count($tickets) ?>)</h3>

    <?php if (!empty($tickets)): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الطالب</th>
                    <th>الموضوع</th>
                    <th>تاريخ الإنشاء</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id']) ?></td>
                        <td><?= htmlspecialchars($t['student_name']) ?></td>
                        <td><?= htmlspecialchars($t['subject']) ?></td>
                        <td><?= htmlspecialchars($t['created_at']) ?></td>
                        <td>
                            <span class="badge status-<?= htmlspecialchars($t['status']) ?>">
                                <?= htmlspecialchars($t['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="ticket_view.php?id=<?= $t['id'] ?>" class="btn-view">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: #777;">لا توجد أي تذاكر مسجلة في النظام حتى الآن.</p>
    <?php endif; ?>
</div>

</body>
</html>