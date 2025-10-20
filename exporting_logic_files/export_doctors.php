<?php
require 'includes/dbconn.php';

// Fetch doctors
$docs = mysqli_query($connection,
    "SELECT doctor_id, name, specialization, city, country, consultation_type, years_experience 
     FROM doctors"
);

$doctorsArray = [];
while ($d = mysqli_fetch_assoc($docs)) {
    $doctorsArray[] = $d;
}

// Save to JSON file (in a folder accessible to Langflow)
file_put_contents('data/doctors.json', json_encode($doctorsArray, JSON_PRETTY_PRINT));

echo "Doctors exported to data/doctors.json";
?>