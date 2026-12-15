<?php echo "Hello, Samar was here  once again !! \n";

require_once 'classes/Database.php';

$db = new Database();
$conn = $db->getConnection();

if ($conn) {
    echo "\n database is connected";
}

?>