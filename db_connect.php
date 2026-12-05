<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "eex3218_attendance_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>