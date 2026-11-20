<!-- Upload Profile Photo -->

<?php 
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"]!== "POST"){
    header("Location: dashboard.php");
    exit;
}

if (! isset($_FILES['photo'])){
    die("No file uploaded");
}

$file = $_FILES["photo"];

if ($file["error"] !== UPLOAD_ERR_OK) {
    die("Upload error");
}

$fileSize = $file["size"];
$tmpName = $file["tmp_name"];

$maxSize = 2 * 1024 * 1024;


// Check file size
if ($fileSize > $maxSize) {
    die("File is too large");
}

// Check actual file type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($tmpName);

$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png" => "png"
];

if (!isset($allowedTypes[$mimeType])) {
    die("Only JPG and PNG images are allowed");
}
// Verify that it is an image
if (getimagesize($tmpName) === false) {
    die("Invalid image");
}

// Create uploads folder if needed
$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        die("Cannot create uploads folder");
    }
}


// Generate a unique filename
$extension = $allowedTypes[$mimeType];

$fileName = bin2hex(random_bytes(16))
          . "." . $extension;

$uploadPath = $uploadDir . $fileName;



// Move file
if (move_uploaded_file($tmpName, $uploadPath)) {

    $_SESSION["image"] = "uploads/" . $fileName;

    header("Location: dashboard.php");
    exit;

} else {
    echo "Failed to upload image";
}
?> 