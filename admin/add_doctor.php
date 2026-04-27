<?php
include("../includes/admin_check.php");
include("../config/db.php");

$name = $_POST['name'];
$hospital_id = $_POST['hospital_id'];

$stmt = $conn->prepare("INSERT INTO doctors (name, hospital_id) VALUES (?,?)");
$stmt->bind_param("si", $name, $hospital_id);
$stmt->execute();

echo "Doctor added";
?>
