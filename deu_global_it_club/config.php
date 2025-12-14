<?php
// Database configuration - update if your XAMPP uses a password for root
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','deu_global_it_club');

function db_connect(){
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if($conn->connect_error) die('DB Connect Error: '.$conn->connect_error);
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>