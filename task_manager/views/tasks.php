<!-- user interface  -->
 <!-- The resulting data is displayed to the user, escaping the output with htmlspecialchars to prevent Cross-Site Scripting (XSS) attacks -->

<!-- views/tasks.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق إدارة المهام (MVC & PDO)</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; direction: rtl; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; text-align: center; }
        .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        form { margin-bottom: 30px; background: #fafafa; padding: 20px; border-radius: 6px; border: 1px solid #eaeaea; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; color: #fff; font-size: 12px; }
        .badge-pending { background-color: #ffc107; color: #212529; }
        .badge-completed { background-color: #28a745; }
        .actions form { display: inline; background: none; padding: 0; border: none; margin: 0; }
        .btn-delete { background-color: #dc3545; padding: 5px 10px; font-size: 13px; }
        .btn-edit { background-color: #17a2b8; color: white; padding: 5px 10px; font-size: 13px; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>

<div class="container">
    <h1>📋 نظام إدارة المهام (PHP MVC)</h1>

    <!-- show success and error messages -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
    <?php endif; ?>

    <!-- task addition or editing form -->
    <h2><?php echo $editTask ? '✏️ تعديل المهمة' : '➕ إضافة مهمة جديدة'; ?></h2>
    <form action="index.php?action=<?php echo $editTask ? 'update' : 'store'; ?>" method="POST">
        <?php if ($editTask): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($editTask['id']); ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="title">عنوان المهمة:</label>
            <input type="text" id="title" name="title" required value="<?php echo $editTask ? htmlspecialchars($editTask['title']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="description">الوصف:</label>
            <textarea id="description" name="description" rows="3"><?php echo $editTask ? htmlspecialchars($editTask['description']) : ''; ?></textarea>
        </div>

        <?php if ($editTask): ?>
            <div class="form-group">
                <label for="status">الحالة:</label>
                <select id="status" name="status">
                    <option value="pending" <?php echo $editTask['status'] === 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                    <option value="completed" <?php echo $editTask['status'] === 'completed' ? 'selected' : ''; ?>>مكتملة</option>
                </select>
            </div>
        <?php endif; ?>

        <button type="submit"><?php echo $editTask ? 'حفظ التعديلات' : 'إضافة المهمة'; ?></button>
        <?php if ($editTask): ?>
            <a href="index.php" style="margin-right: 10px; color: #6c757d; text-decoration: none;">إلغاء</a>
        <?php endif; ?>
    </form>

    <!-- tasks table -->
    <h2>📄 قائمة المهام الحالية</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>الوصف</th>
                <th>الحالة</th>
                <th>تاريخ الإنشاء</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($tasks)): ?>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($task['id']); ?></td>
                        <td><?php echo htmlspecialchars($task['title']); ?></td>
                        <td><?php echo htmlspecialchars($task['description']); ?></td>
                        <td>
                            <span class="badge <?php echo $task['status'] === 'completed' ? 'badge-completed' : 'badge-pending'; ?>">
                                <?php echo $task['status'] === 'completed' ? 'مكتملة' : 'قيد الانتظار'; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($task['created_at']); ?></td>
                        <td class="actions">
                            <a href="index.php?edit_id=<?php echo $task['id']; ?>" class="btn-edit">تعديل</a>
                            
                            <form action="index.php?action=delete" method="POST" onsubmit="return confirm('هل أنت تأكد من حذف هذه المهمة؟');">
                                <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="btn-delete">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">لا توجد مهام مسجلة حالياً.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>