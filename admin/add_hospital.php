<?php
include("../includes/admin_check.php");
include("../config/db.php");

$name = $_POST['name'];

$stmt = $conn->prepare("INSERT INTO hospitals (name) VALUES (?)");
$stmt->bind_param("s", $name);
$stmt->execute();

echo "Hospital added";
?>
