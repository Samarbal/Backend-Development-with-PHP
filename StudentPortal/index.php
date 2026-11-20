<!-- data entry form  -->
 <!-- html form  -->

 <!-- starting with defining the cookie -->
<?php
session_start();

$errors = $_SESSION["errors"] ?? [];
$oldInput = $_SESSION["old_input"] ?? [];

unset($_SESSION["errors"], $_SESSION["old_input"]);

$rememberEmail = $_COOKIE["remember_email"] ?? "";

$name = $oldInput["fullname"] ?? "";
$email = $oldInput["email"] ?? $rememberEmail;
$phone = $oldInput["phone"] ?? "";
?>

<!-- shape the html form for login -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form action="login.php" method="post">
            
<label>Full Name</label>
<input type="text" name="fullname"
       value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
       required>

<?php if (isset($errors["fullname"])): ?>
    <p class="error">
        <?php echo htmlspecialchars($errors["fullname"]); ?>
    </p>
<?php endif; ?>


<label>Email</label>
<input type="email" name="email"
       value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
       required>

<?php if (isset($errors["email"])): ?>
    <p class="error">
        <?php echo htmlspecialchars($errors["email"]); ?>
    </p>
<?php endif; ?>


<label>Phone Number</label>
<input type="text" name="phone"
       value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
       placeholder="0599123456"
       required>

<?php if (isset($errors["phone"])): ?>
    <p class="error">
        <?php echo htmlspecialchars($errors["phone"]); ?>
    </p>
<?php endif; ?>

            <label>
            <input type="checkbox" name="remember">
            Remember my email
            </label>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>