<?php
/**
 * AI Analysis Endpoint
 * Executes the Python AI function and returns the response
 */

require 'includes/dbconn.php';

// Get user_id from email parameter
$email = $_GET['email'] ?? '';
if (!$email) {
    http_response_code(400);
    echo json_encode(['error' => 'Email parameter required']);
    exit;
}

// Get user_id
$q = mysqli_prepare($connection, "SELECT user_id FROM users WHERE email = ?");
mysqli_stmt_bind_param($q, 's', $email);
mysqli_stmt_execute($q);
mysqli_stmt_store_result($q);
mysqli_stmt_bind_result($q, $user_id);
mysqli_stmt_fetch($q);
mysqli_stmt_free_result($q);
mysqli_stmt_close($q);

if (!$user_id) {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
    exit;
}

try {
    // Get the latest symptoms for this user
    $symptoms_query = mysqli_prepare($connection, "
        SELECT s.description, s.body_area, s.duration, s.severity, 
               GROUP_CONCAT(ps.name) as presets
        FROM symptoms s
        LEFT JOIN user_preset_symptoms ups ON s.user_id = ups.user_id
        LEFT JOIN preset_symptoms ps ON ups.preset_symptom_id = ps.preset_symptom_id
        WHERE s.user_id = ?
        GROUP BY s.symptom_id
        ORDER BY s.created_at DESC
        LIMIT 1
    ");
    mysqli_stmt_bind_param($symptoms_query, 'i', $user_id);
    mysqli_stmt_execute($symptoms_query);
    mysqli_stmt_store_result($symptoms_query);
    mysqli_stmt_bind_result($symptoms_query, $description, $body_area, $duration, $severity, $presets);
    
    $symptoms_data = [];
    if (mysqli_stmt_fetch($symptoms_query)) {
        $symptoms_data = [
            'description' => $description,
            'body_area' => $body_area,
            'duration' => $duration,
            'severity' => $severity,
            'presets' => $presets ? explode(',', $presets) : []
        ];
    }
    mysqli_stmt_free_result($symptoms_query);
    mysqli_stmt_close($symptoms_query);

    // Get medical history for this user
    $medical_query = mysqli_prepare($connection, "
        SELECT chronic_conditions, current_medications, allergies, surgeries
        FROM medical_history 
        WHERE user_id = ?
        ORDER BY created_at DESC
        LIMIT 1
    ");
    mysqli_stmt_bind_param($medical_query, 'i', $user_id);
    mysqli_stmt_execute($medical_query);
    mysqli_stmt_store_result($medical_query);
    mysqli_stmt_bind_result($medical_query, $chronic_conditions, $current_medications, $allergies, $surgeries);
    
    $medical_data = [];
    if (mysqli_stmt_fetch($medical_query)) {
        $medical_data = [
            'chronic_conditions' => $chronic_conditions,
            'current_medications' => $current_medications,
            'allergies' => $allergies,
            'surgeries' => $surgeries
        ];
    }
    mysqli_stmt_free_result($medical_query);
    mysqli_stmt_close($medical_query);

    // Create temporary JSON files for the Python script
    $symptoms_json = json_encode([$symptoms_data]);
    $medical_json = json_encode([$medical_data]);
    
    // Write to temporary files
    file_put_contents('data/symptoms.json', $symptoms_json);
    file_put_contents('data/medical_history.json', $medical_json);

    // Execute Python script
    $python_script = 'python_AI_function/my_flow.py';
    $command = "cd " . __DIR__ . " && python " . $python_script . " 2>&1";
    
    $output = shell_exec($command);
    
    if ($output === null) {
        throw new Exception("Failed to execute Python script");
    }

    // Parse the output to extract AI response and specialty
    $lines = explode("\n", trim($output));
    $ai_response = "";
    $specialty = "";
    
    foreach ($lines as $line) {
        if (strpos($line, "AI Response:") === 0) {
            $ai_response = trim(substr($line, 12));
        } elseif (strpos($line, "Recommended Specialty:") === 0) {
            $specialty = trim(substr($line, 22));
        } elseif (strpos($line, "AI Message:") === 0) {
            $ai_response = trim(substr($line, 11));
        }
    }

    // Store AI response in database
    $store_query = mysqli_prepare($connection, "
        INSERT INTO ai_analysis (user_id, symptoms_data, medical_data, ai_response, specialty, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
        symptoms_data = VALUES(symptoms_data),
        medical_data = VALUES(medical_data),
        ai_response = VALUES(ai_response),
        specialty = VALUES(specialty),
        created_at = NOW()
    ");
    
    $symptoms_json_db = json_encode($symptoms_data);
    $medical_json_db = json_encode($medical_data);
    
    mysqli_stmt_bind_param($store_query, 'issss', $user_id, $symptoms_json_db, $medical_json_db, $ai_response, $specialty);
    mysqli_stmt_execute($store_query);
    mysqli_stmt_close($store_query);

    // Return success response
    echo json_encode([
        'success' => true,
        'ai_response' => $ai_response,
        'specialty' => $specialty,
        'output' => $output
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'AI analysis failed: ' . $e->getMessage()
    ]);
}
?>
