
<?php
// show student information and photo 

session_start();

$sessionId = session_id();
$sessionData = $_SESSION;

if (!isset($_SESSION["email"])) {
    header("Location: index.php");
    exit;
}

$name = htmlspecialchars($_SESSION["fullname"]);
$email = htmlspecialchars($_SESSION["email"]);
$phone = htmlspecialchars($_SESSION["phone"]);

$image = $_SESSION["image"] ?? "";
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<h1>Student Dashboard</h1>
    <p>Name: <?php echo $name; ?></p>
    <p>Email: <?php echo $email; ?></p>
    <p>Phone: <?php echo $phone; ?></p>
    <hr>

    <h3>Session Information</h3>

    <p>
           <strong>Session ID:</strong>
            <?php echo htmlspecialchars($sessionId); ?>
    </p>

    <h4>Stored Session Data:</h4>

     <pre>
       <?php 
       print_r($sessionData); ?>
    </pre>


    <?php if ($image !== ""): ?>
        <img class="profile-image"
             src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
             alt="Profile Photo">
    <?php endif; ?>

    <h3>Upload Profile Photo</h3>

    <form action="upload.php"
          method="POST"
          enctype="multipart/form-data">

        <input type="file"
               name="photo"
               accept=".jpg,.jpeg,.png"
               required>

        <button type="submit">Upload Photo</button>

    </form>

    <form action="logout.php" method="POST">
    <button type="submit">Logout</button>
</form>

<form action="destroy.php" method="POST">
    <button type="submit">Logout & Destroy Session</button>
</form>


</div>
    
</body>
</html>