<?php
require 'includes/dbconn.php';

$user_id = $_GET['user_id'] ?? 0; // pass the user ID from consent.php
if(!$user_id) exit('No user ID provided.');

$folder = __DIR__ . '/data';
if(!is_dir($folder)) mkdir($folder, 0755, true);

$results = [];

$q = mysqli_prepare($connection, "
    SELECT contact_id, user_id, phone, emergency_contact, location
    FROM contact_emergency
    WHERE user_id=?
");
mysqli_stmt_bind_param($q, 'i', $user_id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
while($row = mysqli_fetch_assoc($res)) $results[] = $row;

file_put_contents($folder . '/contact_emergency.json', json_encode($results, JSON_PRETTY_PRINT));
echo "Contact & emergency exported to data/contact_emergency.json";
