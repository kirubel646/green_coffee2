<?php
$db_host = 'localhost';
$db_port = '3303'; // Change this to your MySQL port
$db_name = 'green_coffee';
$db_user = 'root';
$db_password = ''; // Default for WAMP

try {
    $conn = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8", $db_user, $db_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     //echo "Connected successfully";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}



// Optional: Unique ID function
if (!function_exists('unique_id')) {
    function unique_id($length = 20) {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($chars);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $chars[random_int(0, $charLength - 1)];
        }
        return $randomString;
    }
}

?>

