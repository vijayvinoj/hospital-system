<?php
$conn = new mysqli("localhost", "rooot", "root", "hospital_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
