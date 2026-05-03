<?php
// // Database connection configuration
// $host = "sql301.infinityfree.com";
// $username = "if0_40063989";
// $password = "Princee2010";
// $dbname = "if0_40063989_kickwalk";
$host="localhost";
$username="root";
$password="";
$dbname="kickwalk";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Optional: Set timezone
date_default_timezone_set('Asia/Kolkata');
?>
