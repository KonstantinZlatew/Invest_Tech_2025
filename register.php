<?php

require 'includes/dbconn.php';

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register</title>
        <link rel="stylesheet" href="master.css">
        <script src="main.js"></script>

    </head>
    <body>
        <?php include 'includes/navbar.php'; ?>
        <main class="container card">
            <section class="form-step" data-step="1">
                <h2>1. User Profile</h2>
                <form>
                    <div class="row">
                        <div class="col">
                            <label>Name</label>
                            <input type="text" id="name" placeholder="e.g. Maria" />
                        </div>
                        <div class="col">
                            <label>Email</label>
                            <input type="email" id="email" placeholder="you@example.com" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Date of Birth</label>
                            <input type="date" id="dob" />
                        </div>
                        <div class="col">
                            <label>Gender</label>
                            <select id="gender">
                                <option value="">Select</option>
                                <option value="female">Female</option>
                                <option value="male">Male</option>
                                <option value="other">Other / Prefer not to say</option>
                            </select>
                        </div>
                    </div>
                    <p class="note">(You may continue anonymously, but the profile helps with personalization.)</p>
                </form>
            </section>
        </main>
        <?php include 'includes/navbuttons.php'; ?>
    </body>
</html>