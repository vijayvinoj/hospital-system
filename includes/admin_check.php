<?php
include("auth_check.php");

if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}
?>
