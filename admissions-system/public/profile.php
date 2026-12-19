<?php
require_once '../includes/auth.php';
require_once '../classes/Database.php';
require_once '../classes/User.php';

$db = new Database();
$userObj = new User($db->getConnection());

//get the user data for the logged-in user
$userData = $userObj->getUserById($_SESSION['user_id']);

$error = '';
$success = '';

// handle password change form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = "جميع حقول كلمة المرور مطلوبة.";
    } elseif (!$userObj->verifyPassword($_SESSION['user_id'], $currentPassword)) {
        $error = "كلمة المرور الحالية غير صحيحة.";
    } elseif (strlen($newPassword) < 6) {
        $error = "كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "كلمتا المرور الجديدتان غير متطابقتين.";
    } else {
        if ($userObj->changePassword($_SESSION['user_id'], $newPassword)) {
            $success = "تم تحديث كلمة المرور بنجاح.";
        } else {
            $error = "حدث خطأ أثناء تحديث كلمة المرور.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حسابي - نظام استفسارات القبول</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h2>الملف الشخصي</h2>
    </div>

    <!-- show user information  -->
    <div class="info-box">
        <p><strong>الاسم:</strong> <?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) ?></p>
        <p><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($userData['email']) ?></p>
        <p><strong>الدور:</strong> <?= $userData['role'] === 'admin' ? 'إدارة القبول والتسجيل' : 'طالب' ?></p>
    </div>

    <h3>تغيير كلمة المرور</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="profile.php" style="max-width: 450px;">
        <div class="form-group">
            <label>كلمة المرور الحالية</label>
            <input type="password" name="current_password" required>
        </div>

        <div class="form-group">
            <label>كلمة المرور الجديدة</label>
            <input type="password" name="new_password" minlength="6" required>
        </div>

        <div class="form-group">
            <label>تأكيد كلمة المرور الجديدة</label>
            <input type="password" name="confirm_password" minlength="6" required>
        </div>

        <button type="submit">حفظ كلمة المرور الجديدة</button>
    </form>
</div>

</body>
</html>
