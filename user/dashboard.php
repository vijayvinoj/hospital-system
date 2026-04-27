<?php include("../includes/auth_check.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">User Dashboard</span>
        <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container text-center mt-5">
    <a href="book_form.php" class="btn btn-primary m-2">Book Appointment</a>
    <a href="my_bookings.php" class="btn btn-secondary m-2">My Bookings</a>
</div>

</body>
</html>
