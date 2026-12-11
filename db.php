<?php
$host = "sql304.infinityfree.com";
$user = "if0_43662857";
$pass = "Pco9XCg05P2";
$dbname = "if0_43662857_blood_db";

//connecting to mysql database
$conn = new mysqli($host, $user, $pass, $dbname);

//testing the connection
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}
?>