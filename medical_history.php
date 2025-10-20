<?php

require 'includes/dbconn.php';
$email = $_GET['email'] ?? '';
if(!$email){ header('Location: register.php'); exit; }
$u = mysqli_prepare($connection, 'SELECT user_id, role FROM users WHERE email=?');
mysqli_stmt_bind_param($u,'s',$email);
mysqli_stmt_execute($u);
mysqli_stmt_bind_result($u,$user_id,$role);
mysqli_stmt_fetch($u);
mysqli_stmt_close($u);
if(!$user_id || $role!=='patient'){ header('Location: register.php'); exit; }

// Handle POST (save + redirect)
if($_SERVER['REQUEST_METHOD']==='POST'){
    $conditions = $_POST['conditions'] ?? '';
    $meds = $_POST['meds'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $surgeries = $_POST['surgeries'] ?? '';

    mysqli_query($connection, 'DELETE FROM medical_history WHERE user_id='.(int)$user_id);
    $stmt = mysqli_prepare($connection,'INSERT INTO medical_history (user_id, chronic_conditions, current_medications, allergies, surgeries) VALUES (?,?,?,?,?)');
    mysqli_stmt_bind_param($stmt,'issss',$user_id,$conditions,$meds,$allergies,$surgeries);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $nav = $_POST['nav'] ?? 'next';
    $next = 'contact_emergency.php?email='.urlencode($email);
    $prev = 'symptoms.php?email='.urlencode($email);
    header('Location: '.($nav==='prev' ? $prev : $next));
    exit;
}

// Prefill on GET
$conditions=''; $meds=''; $allergies=''; $surgeries='';
$q = mysqli_query($connection,'SELECT chronic_conditions,current_medications,allergies,surgeries FROM medical_history WHERE user_id='.(int)$user_id.' ORDER BY created_at DESC LIMIT 1');
if($q && $r=mysqli_fetch_assoc($q)){
    $conditions = $r['chronic_conditions'] ?? '';
    $meds = $r['current_medications'] ?? '';
    $allergies = $r['allergies'] ?? '';
    $surgeries = $r['surgeries'] ?? '';
}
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
            <form id="pageForm" method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
                <input type="hidden" id="nav" name="nav" value="next" />

                <label>Chronic conditions (separate with commas)</label>
                <input type="text" id="conditions" name="conditions" placeholder="e.g. diabetes, hypertension" value="<?php echo htmlspecialchars($conditions); ?>" />
                <label style="margin-top:10px">Current medications (free text)</label>
                <input type="text" id="meds" name="meds" placeholder="e.g. metformin 500mg" value="<?php echo htmlspecialchars($meds); ?>" />
                <label style="margin-top:10px">Allergies</label>
                <input type="text" id="allergies" name="allergies" placeholder="e.g. penicillin" value="<?php echo htmlspecialchars($allergies); ?>" />
                <label style="margin-top:10px">Previous surgeries / significant events</label>
                <textarea id="surgeries" name="surgeries" placeholder="e.g. surgery in 2016..."><?php echo htmlspecialchars($surgeries); ?></textarea>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>