<?php
require 'includes/dbconn.php';

$data = json_decode(file_get_contents('php://input'), true);
$doctor_id = (int)($data['doctor_id'] ?? 0);
$patient_id = (int)($data['patient_id'] ?? 0);
$hour = $data['hour'] ?? '';
$appointment_date = $data['date'] ?? '';

if(!$doctor_id || !$patient_id || !$hour || !$appointment_date){
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}

// Check if the hour is already booked
$stmt = mysqli_prepare($connection, "SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=? AND hour=?");
mysqli_stmt_bind_param($stmt,'iss',$doctor_id,$appointment_date,$hour);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$count);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if($count > 0){
    echo json_encode(['success'=>false,'message'=>'This hour is already booked']);
    exit;
}

// Insert the appointment
$stmt = mysqli_prepare($connection,"INSERT INTO appointments (doctor_id, patient_id, appointment_date, hour) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt,'iiss',$doctor_id,$patient_id,$appointment_date,$hour);
if(mysqli_stmt_execute($stmt)){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Failed to book appointment']);
}
mysqli_stmt_close($stmt);
?>
