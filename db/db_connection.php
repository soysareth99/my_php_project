<?php
// db_connection.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_employee"; // change to your database name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");