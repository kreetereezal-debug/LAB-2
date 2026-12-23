<?php
/* Shared MySQL connection for 14_crud_mysql.php and 15_crud_courses_students.php
   Update these credentials to match your local MySQL setup (XAMPP default shown). */

$host   = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "lab2_db";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>