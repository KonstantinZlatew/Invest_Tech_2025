<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consent & Privacy</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="5">
            <h2>5. Consent & Privacy</h2>
            <form>
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentStore"> I agree that my data may be stored for personal use & analysis.</label>
                </div>
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentShare"> I agree that my data may be shared with a doctor if an appointment is booked.</label>
                </div>
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentAnon"> I agree that anonymized data may be used to improve the service.</label>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>