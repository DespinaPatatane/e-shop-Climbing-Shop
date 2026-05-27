<?php
session_start();

$conn = new mysqli("localhost", "root", "", "climbing_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>