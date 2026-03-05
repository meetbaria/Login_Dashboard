<?php
session_start();
$host = 'localhost';
$user = 'root'; // Default XAMPP/WAMP username
$pass = 'meet@123';     // Default XAMPP/WAMP password
$db   = 'demo_project';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>