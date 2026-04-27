<?php
include("../includes/auth_check.php");
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$doctor_id = $_POST['doctor_id'];
$date = $_POST['date'];
$time = $_POST['time'];

/* CHECK AVAILABILITY */
$stmt = $conn->prepare("
SELECT * FROM availability 
WHERE doctor_id=? AND available_date=? AND available_time=?
");
$stmt->bind_param("iss", $doctor_id, $date, $time);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Slot not available");
}

/* PREVENT DOUBLE BOOKING */
$stmt = $conn->prepare("
SELECT * FROM bookings 
WHERE doctor_id=? AND appointment_date=? AND appointment_time=?
");
$stmt->bind_param("iss", $doctor_id, $date, $time);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    die("Already booked");
}

/* INSERT BOOKING */
$stmt = $conn->prepare("
INSERT INTO bookings (user_id, doctor_id, appointment_date, appointment_time)
VALUES (?,?,?,?)
");
$stmt->bind_param("iiss", $user_id, $doctor_id, $date, $time);
$stmt->execute();

/* EMAIL CONFIRMATION */
mail("user@example.com", "Appointment Confirmed", "Your booking is confirmed.");

echo "Booking successful";
?>
