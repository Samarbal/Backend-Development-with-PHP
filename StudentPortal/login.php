
<?php
session_start();

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Get form data
$name = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");

$errors = [];

if (!preg_match("/\A[a-zA-Z ]{3,50}\z/", $name)) {
    $errors["fullname"] = "Name must contain 3-50 English letters.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
}

if (!preg_match("/\A05[69][0-9]{7}\z/", $phone)) {
    $errors["phone"] = "Phone must start with 059 or 056 and contain 10 digits.";
}

// Display errors if validation fails
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;

    $_SESSION["old_input"] = [
        "fullname" => $name,
        "email" => $email,
        "phone" => $phone
    ];

    header("Location: index.php");
    exit;
}
// Regenerate session ID after successful login
session_regenerate_id(true);

// Store student data in session
$_SESSION["fullname"] = $name;
$_SESSION["email"] = $email;
$_SESSION["phone"] = $phone;

// Remember email using cookie
if (isset($_POST["remember"])) {

    setcookie(
        "remember_email",
        $email,
        time() + (86400 * 7),
        "/",
        "",
        false,
        true
    );

} else {

    setcookie(
        "remember_email",
        "",
        time() - 3600,
        "/"
    );
}

// Redirect to dashboard
header("Location: dashboard.php");
exit;
?>
