<?php
include("../includes/auth_check.php");
include("../config/db.php");

$doctors = $conn->query("SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-box">
    <h3>Book Appointment</h3>

    <form action="book.php" method="POST">

        <select name="doctor_id" class="form-control mb-3">
            <?php while($doc = $doctors->fetch_assoc()) { ?>
                <option value="<?= $doc['id'] ?>"><?= $doc['name'] ?></option>
            <?php } ?>
        </select>

        <input type="date" name="date" class="form-control mb-3" required>
        <input type="time" name="time" class="form-control mb-3" required>

        <button class="btn btn-primary w-100">Book</button>
    </form>
</div>

</body>
</html>
