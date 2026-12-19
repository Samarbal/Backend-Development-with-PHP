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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = new Database();
    $user = new User($db->getConnection());

    if ($user->login($email, $password)) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: student_dashboard.php");
        }
        exit();
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - نظام استفسارات القبول</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require_once '../includes/navbar.php'; ?>

<div class="auth-container">
    <div class="auth-header"><img src="../assets/alaqsa-logo.png" alt="شعار جامعة الأقصى" class="auth-logo"></div>
    <h2>تسجيل الدخول</h2>
    <p class="muted">نظام استفسارات القبول والتسجيل - جامعة الأقصى</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required placeholder="example@alaqsa.edu.ps">
        </div>

        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">دخول</button>
    </form>

    <p class="muted" style="margin-top: 18px;">
        ما عندك حساب طالب؟ <a href="register.php">إنشاء حساب جديد</a>
    </p>
</div>

</body>
</html>
