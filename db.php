<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blood_bank";

//connecting to mysql database
$conn = new mysqli($host, $user, $pass, $dbname);

//testing the connection
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}
?>