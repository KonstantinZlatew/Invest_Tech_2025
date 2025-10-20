<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="6">
            <h2>6. Analysis Result (Preview)</h2>
            <div id="resultArea" class="result-card">
                <strong>Wait — click "Analyze" to view the results.</strong>
            </div>
            <div style="margin-top:12px">
                <button type="button" class="btn" id="analyzeBtn">Analyze</button>
                <button type="button" class="btn ghost" id="downloadSummary">Download PDF (demo)</button>
            </div>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>