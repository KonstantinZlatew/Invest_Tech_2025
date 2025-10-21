<?php
/**
 * Test script to verify AI integration
 * This script can be run to test the AI analysis functionality
 */

require 'includes/dbconn.php';

echo "<h2>Testing AI Integration</h2>";

// Test with a sample email (you may need to adjust this)
$test_email = 'test@example.com'; // Replace with an actual email from your database

echo "<p>Testing AI analysis for email: $test_email</p>";

// Test the AI analysis endpoint
$ai_url = 'run_ai_analysis.php?email=' . urlencode($test_email);
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 30
    ]
]);

$ai_result = @file_get_contents($ai_url, false, $context);

if ($ai_result === false) {
    echo "<p style='color: red;'>❌ AI analysis failed - could not connect to endpoint</p>";
} else {
    $result = json_decode($ai_result, true);
    if ($result && isset($result['success'])) {
        echo "<p style='color: green;'>✅ AI analysis completed successfully</p>";
        echo "<h3>AI Response:</h3>";
        echo "<div style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
        echo nl2br(htmlspecialchars($result['ai_response']));
        echo "</div>";
        
        if (!empty($result['specialty'])) {
            echo "<h3>Recommended Specialty:</h3>";
            echo "<p style='color: blue;'>" . htmlspecialchars($result['specialty']) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ AI analysis returned error: " . htmlspecialchars($ai_result) . "</p>";
    }
}

echo "<hr>";
echo "<h3>Database Setup Instructions:</h3>";
echo "<p>Make sure to run the following SQL command to create the ai_analysis table:</p>";
echo "<pre>";
echo "CREATE TABLE IF NOT EXISTS ai_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    symptoms_data TEXT,
    medical_data TEXT,
    ai_response TEXT,
    specialty VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_analysis (user_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);";
echo "</pre>";
?>
