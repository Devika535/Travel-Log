<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP is working!<br>";

$con = mysqli_connect("localhost", "root", "", "travellog");

if (!$con) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";
?>