

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <h2>Admin Panel</h2>

    <a href="add_doctor.html" class="btn btn-primary m-2">Add Doctor</a>
    <a href="add_hospital.html" class="btn btn-success m-2">Add Hospital</a>
</div>

<?php
include("../includes/admin_check.php");
include("../config/db.php");

$doctor_id = $_POST['doctor_id'];
$date = $_POST['date'];
$time = $_POST['time'];

$stmt = $conn->prepare("INSERT INTO availability (doctor_id, available_date, available_time) VALUES (?,?,?)");
$stmt->bind_param("iss", $doctor_id, $date, $time);
$stmt->execute();

echo "Availability added";
?>
<?php include("../includes/admin_check.php"); ?>

</body>
</html>
