<?php
require 'includes/dbconn.php';

$user_id = $_GET['user_id'] ?? 0; 
if(!$user_id) exit('No user ID provided.');

$folder = __DIR__ . '/data';
if(!is_dir($folder)) mkdir($folder, 0755, true);

$results = [];

$q = mysqli_prepare($connection, "
    SELECT history_id, user_id, chronic_conditions, current_medications, allergies, surgeries
    FROM medical_history
    WHERE user_id=?
");
mysqli_stmt_bind_param($q, 'i', $user_id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
while($row = mysqli_fetch_assoc($res)) $results[] = $row;

file_put_contents($folder . '/medical_history.json', json_encode($results, JSON_PRETTY_PRINT));
echo "Medical history exported to data/medical_history.json";
