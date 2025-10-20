<?php
require 'includes/dbconn.php';
$doctor_id = (int)($_GET['doctor_id'] ?? 0);
$booked = [];

if($doctor_id){
    $res = mysqli_prepare($connection, "SELECT appointment_date, hour FROM appointments WHERE doctor_id=?");
    mysqli_stmt_bind_param($res, "i", $doctor_id);
    mysqli_stmt_execute($res);
    mysqli_stmt_bind_result($res, $date, $hour);
    while(mysqli_stmt_fetch($res)){
        $booked[] = "$date $hour";
    }
    mysqli_stmt_close($res);
}

echo json_encode($booked);
?>
