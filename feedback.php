<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link rel="stylesheet" href="master.css">
    <script src="main.js"></script>

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <section class="form-step" data-step="8">
            <h2>8. Feedback</h2>
            <form>
                <label>How accurate was the result?</label>
                <div class="rating" id="rating">
                    <span class="star" data-val="1">☆</span>
                    <span class="star" data-val="2">☆</span>
                    <span class="star" data-val="3">☆</span>
                    <span class="star" data-val="4">☆</span>
                    <span class="star" data-val="5">☆</span>
                </div>
                <label style="margin-top:10px">Comments</label>
                <textarea id="feedbackText" placeholder="What happened in the end?"></textarea>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>