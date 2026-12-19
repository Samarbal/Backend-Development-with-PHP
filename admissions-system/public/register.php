<?php
session_start();
require_once '../classes/Database.php';
require_once '../classes/User.php';

// redirect logged-in users to their respective dashboards
if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php'));
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = "جميع الحقول مطلوبة.";
    } elseif (strlen($password) < 6) {
        $error = "كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
    } else {
        $db = new Database();
        $user = new User($db->getConnection());

        if ($user->register($firstName, $lastName, $email, $password)) {
            $success = "تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.";
        } else {
            $error = "هذا البريد الإلكتروني مسجل مسبقاً أو حدث خطأ.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب طالب - نظام استفسارات القبول</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-header"><img src="../assets/alaqsa-logo.png" alt="شعار جامعة الأقصى" class="auth-logo"></div>
    <h2>إنشاء حساب طالب جديد</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label>الاسم الأول</label>
            <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
            <label>اسم العائلة</label>
            <input type="text" name="last_name" required>
        </div>

        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" minlength="6" required>
        </div>

        <button type="submit">إنشاء الحساب</button>
    </form>

    <p class="muted" style="margin-top: 18px;">
        لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
    </p>
</div>

</body>
</html>
