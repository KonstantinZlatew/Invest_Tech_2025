<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Contact</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="4">
            <h2>4. Contact & Emergency</h2>
            <form>
                <div class="row">
                    <div class="col">
                        <label>Phone</label>
                        <input type="text" id="phone" placeholder="+30 69..." />
                    </div>
                    <div class="col">
                        <label>Emergency contact</label>
                        <input type="text" id="emergencyContact" placeholder="Name / Phone" />
                    </div>
                </div>
                <div>
                    <label>Location (optional)</label>
                    <input type="text" id="location" placeholder="City, Country or allow GPS" />
                    <button type="button" class="btn ghost" id="detectLocation" style="margin-top:10px">Detect Location</button>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>