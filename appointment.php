<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="7">
            <h2>7. Appointment</h2>
            <form>
                <label>Doctor Specialty</label>
                <select id="apptSpecialty">
                    <option value="general">General Practitioner</option>
                    <option value="cardio">Cardiologist</option>
                    <option value="derma">Dermatologist</option>
                    <option value="ortho">Orthopedic</option>
                </select>
                <div class="row" style="margin-top:10px">
                    <div class="col">
                        <label>Date</label>
                        <input type="date" id="apptDate" />
                    </div>
                    <div class="col">
                        <label>Time</label>
                        <input type="time" id="apptTime" />
                    </div>
                </div>
                <label>Appointment Type</label>
                <select id="apptType">
                    <option value="inperson">In-person</option>
                    <option value="online">Online / Telemedicine</option>
                </select>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>