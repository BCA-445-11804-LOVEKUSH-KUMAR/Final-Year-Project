<?php 
//Start Session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Create Constants to Store Non Repeating Values
if (!defined('SITEURL')) {
    define('SITEURL', 'http://localhost/food-order/'); 
}

if (!defined('LOCALHOST')) {
    define('LOCALHOST', 'localhost');
}

if (!defined('DB_USERNAME')) {
    define('DB_USERNAME', 'root');
}

if (!defined('DB_PASSWORD')) {
    define('DB_PASSWORD', '');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', 'food-order');
}
    
// Database Connection
if (!isset($conn)) {
    $conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error($conn));
    $db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn));
}

?>