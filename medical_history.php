<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="3">
            <h2>3. Medical History</h2>
            <form>
                <label>Chronic conditions (separate with commas)</label>
                <input type="text" id="conditions" placeholder="e.g. diabetes, hypertension" />
                <label style="margin-top:10px">Current medications (free text)</label>
                <input type="text" id="meds" placeholder="e.g. metformin 500mg" />
                <label style="margin-top:10px">Allergies</label>
                <input type="text" id="allergies" placeholder="e.g. penicillin" />
                <label style="margin-top:10px">Previous surgeries / significant events</label>
                <textarea id="surgeries" placeholder="e.g. surgery in 2016..."></textarea>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>