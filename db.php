<?php
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
die("فشل الاتصال: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>