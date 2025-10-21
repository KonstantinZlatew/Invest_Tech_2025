<?php
/**
 * Setup script to create the ai_analysis table
 */

require 'includes/dbconn.php';

echo "<h2>Setting up AI Analysis Table</h2>";

$sql = "CREATE TABLE IF NOT EXISTS ai_analysis (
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
)";

try {
    if (mysqli_query($connection, $sql)) {
        echo "<p style='color: green;'>✅ Table 'ai_analysis' created successfully!</p>";
        
        // Check if table was created
        $check = mysqli_query($connection, "SHOW TABLES LIKE 'ai_analysis'");
        if (mysqli_num_rows($check) > 0) {
            echo "<p style='color: green;'>✅ Table verification successful!</p>";
            
            // Show table structure
            $structure = mysqli_query($connection, "DESCRIBE ai_analysis");
            echo "<h3>Table Structure:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            while ($row = mysqli_fetch_assoc($structure)) {
                echo "<tr>";
                echo "<td>" . $row['Field'] . "</td>";
                echo "<td>" . $row['Type'] . "</td>";
                echo "<td>" . $row['Null'] . "</td>";
                echo "<td>" . $row['Key'] . "</td>";
                echo "<td>" . $row['Default'] . "</td>";
                echo "<td>" . $row['Extra'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: red;'>❌ Table verification failed!</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Error creating table: " . mysqli_error($connection) . "</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<p>1. The ai_analysis table has been created successfully</p>";
echo "<p>2. You can now test the AI integration</p>";
echo "<p>3. Try filling out the symptoms form to see the AI analysis in action</p>";

mysqli_close($connection);
?>
