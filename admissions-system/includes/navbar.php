<?php
// navbar.php --> for moving to the correct dashboard based on user role
// This file displays the navigation bar with links appropriate to the user's role (student or admin)

$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['role'] ?? '';
$homePage = ($userRole === 'admin') ? 'admin_dashboard.php' : 'student_dashboard.php';
?>
<nav class="navbar">
    <a href="<?= $homePage ?>" class="brand"><img src="../assets/alaqsa-logo.png" alt="شعار جامعة الأقصى" class="nav-logo"><span>نظام استفسارات القبول والتسجيل</span></a>

    <div class="nav-links">
        <?php if ($userRole === 'admin'): ?>
            <a href="admin_dashboard.php" class="<?= $currentPage === 'admin_dashboard.php' ? 'active' : '' ?>">جميع التذاكر</a>
        <?php else: ?>
            <a href="student_dashboard.php" class="<?= $currentPage === 'student_dashboard.php' ? 'active' : '' ?>">تذاكري</a>
            <a href="new_ticket.php" class="<?= $currentPage === 'new_ticket.php' ? 'active' : '' ?>">+ تذكرة جديدة</a>
        <?php endif; ?>

        <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">حسابي</a>
        <a href="logout.php" class="logout-link">تسجيل الخروج</a>
    </div>
</nav>
