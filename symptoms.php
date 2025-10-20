<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Symptoms</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="2">
            <h2>2. Symptoms</h2>
            <form>
                <label>Describe your symptoms (free text)</label>
                <textarea id="symptomText" placeholder="e.g. Chest pain and shortness of breath..."></textarea>
                <div>
                    <label>Body area (select)</label>
                    <div class="checkbox-grid" id="bodyAreas">
                        <div class="symptom-chip" data-area="head">Head</div>
                        <div class="symptom-chip" data-area="chest">Chest</div>
                        <div class="symptom-chip" data-area="abdomen">Abdomen</div>
                        <div class="symptom-chip" data-area="limbs">Limbs</div>
                        <div class="symptom-chip" data-area="skin">Skin</div>
                        <div class="symptom-chip" data-area="other">Other</div>
                    </div>
                </div>
                <div>
                    <label>Preset symptoms (select all that apply)</label>
                    <div class="checkbox-grid" id="symptomOptions">
                        <label><input type="checkbox" value="pain"> Pain</label>
                        <label><input type="checkbox" value="fever"> Fever</label>
                        <label><input type="checkbox" value="dizziness"> Dizziness</label>
                        <label><input type="checkbox" value="nausea"> Nausea/Vomiting</label>
                        <label><input type="checkbox" value="breath"> Shortness of breath</label>
                        <label><input type="checkbox" value="rash"> Rash</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label>Duration (hours / days)</label>
                        <input type="text" id="duration" placeholder="e.g. 2 days" />
                    </div>
                    <div class="col">
                        <label>Severity (1-10)</label>
                        <input type="number" id="severity" min="0" max="10" />
                    </div>
                </div>
                <div>
                    <label>Upload image or file (optional)</label>
                    <input type="file" id="attachment" accept="image/*,application/pdf" />
                    <div class="file-list" id="fileList"></div>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>