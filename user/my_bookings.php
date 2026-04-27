<?php
include("../includes/auth_check.php");
include("../config/db.php");

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM bookings WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <h3>My Bookings</h3>

    <table class="table table-bordered">
        <tr>
            <th>Date</th>
            <th>Time</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['appointment_date'] ?></td>
            <td><?= $row['appointment_time'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
