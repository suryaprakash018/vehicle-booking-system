<?php
mysqli_report(MYSQLI_REPORT_OFF);

$con = @mysqli_connect("localhost", "root", "", "vehicle_booking");

if (!$con) {
    die("Error: Can't connect to database " . mysqli_connect_errno() . " - " . mysqli_connect_error());
}
?>
