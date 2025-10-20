<?php
require 'includes/dbconn.php';

$user_id = $_GET['user_id'] ?? 0; 
if(!$user_id) exit('No user ID provided.');

$folder = __DIR__ . '/data';
if(!is_dir($folder)) mkdir($folder, 0755, true);

$results = [];

$q = mysqli_prepare($connection, "
    SELECT symptom_id, user_id, description, body_area, duration, severity
    FROM symptoms
    WHERE user_id=?
");
mysqli_stmt_bind_param($q, 'i', $user_id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
while($row = mysqli_fetch_assoc($res)){
    $presets = [];
    $pq = mysqli_prepare($connection, "
        SELECT ps.name 
        FROM user_preset_symptoms ups 
        JOIN preset_symptoms ps ON ups.preset_symptom_id = ps.preset_symptom_id 
        WHERE ups.user_id=?
    ");
    mysqli_stmt_bind_param($pq, 'i', $row['user_id']);
    mysqli_stmt_execute($pq);
    $pres = mysqli_stmt_get_result($pq);
    while($p = mysqli_fetch_assoc($pres)) $presets[] = $p['name'];
    mysqli_stmt_close($pq);
    
    $row['presets'] = $presets;
    $results[] = $row;
}

file_put_contents($folder . '/symptoms.json', json_encode($results, JSON_PRETTY_PRINT));
echo "Symptoms exported to data/symptoms.json";
