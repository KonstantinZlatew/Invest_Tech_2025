<?php
require 'includes/dbconn.php';

$doctor_id = (int)($_GET['doctor_id'] ?? 0);
$todayDate = date('Y-m-d');

if (!$doctor_id) { echo json_encode([]); exit; }

$stmt = mysqli_prepare($connection, "SELECT hour FROM appointments WHERE doctor_id = ? AND appointment_date = ?");
mysqli_stmt_bind_param($stmt, "is", $doctor_id, $todayDate);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $hour);

$booked = [];
while (mysqli_stmt_fetch($stmt)) {
    $booked[] = substr($hour, 0, 5);
}
mysqli_stmt_close($stmt);

echo json_encode($booked);
