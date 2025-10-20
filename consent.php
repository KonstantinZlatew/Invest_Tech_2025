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

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $store = isset($_POST['consentStore']) ? 1 : 0;
    $share = isset($_POST['consentShare']) ? 1 : 0;
    $anon = isset($_POST['consentAnon']) ? 1 : 0;

    // Save consent
    mysqli_query($connection,'DELETE FROM consent WHERE user_id='.(int)$user_id);
    $stmt = mysqli_prepare($connection,'INSERT INTO consent (user_id, store_data, share_with_doctor, anonymized_use) VALUES (?,?,?,?)');
    mysqli_stmt_bind_param($stmt,'iiii',$user_id,$store,$share,$anon);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // --- EXPORT DATA TO JSON (CURRENT USER ONLY) ---
    $export_folder = __DIR__ . '/data';
    if(!is_dir($export_folder)) mkdir($export_folder, 0755, true);

    // Export Doctors (still all doctors, you can filter later for AI)
    $docs = mysqli_query($connection,"SELECT doctor_id,name,specialization,city,country,consultation_type, years_experience FROM doctors ORDER BY name ASC");
    $docArr = [];
    while($d = mysqli_fetch_assoc($docs)) $docArr[] = $d;
    file_put_contents($export_folder.'/doctors.json', json_encode($docArr, JSON_PRETTY_PRINT));

    // Export Symptoms (current user only)
    $symptoms = [];
    $sq = mysqli_prepare($connection, "SELECT symptom_id, description, body_area, duration, severity 
                                       FROM symptoms WHERE user_id=?");
    mysqli_stmt_bind_param($sq,'i',$user_id);
    mysqli_stmt_execute($sq);
    $res = mysqli_stmt_get_result($sq);
    while($row = mysqli_fetch_assoc($res)){
        $presets = [];
        $pq = mysqli_prepare($connection, "SELECT ps.name 
                                           FROM user_preset_symptoms ups 
                                           JOIN preset_symptoms ps ON ups.preset_symptom_id=ps.preset_symptom_id 
                                           WHERE ups.user_id=?");
        mysqli_stmt_bind_param($pq,'i',$user_id);
        mysqli_stmt_execute($pq);
        $pres = mysqli_stmt_get_result($pq);
        while($p = mysqli_fetch_assoc($pres)) $presets[] = $p['name'];
        mysqli_stmt_close($pq);

        $row['presets'] = $presets;
        $symptoms[] = $row;
    }
    file_put_contents($export_folder.'/symptoms.json', json_encode($symptoms, JSON_PRETTY_PRINT));

    // Export Medical History (current user only)
    $history = [];
    $hq = mysqli_prepare($connection, "SELECT chronic_conditions, current_medications, allergies, surgeries 
                                       FROM medical_history WHERE user_id=?");
    mysqli_stmt_bind_param($hq,'i',$user_id);
    mysqli_stmt_execute($hq);
    $res = mysqli_stmt_get_result($hq);
    while($r = mysqli_fetch_assoc($res)) $history[] = $r;
    file_put_contents($export_folder.'/medical_history.json', json_encode($history, JSON_PRETTY_PRINT));

    // Export Contact & Emergency (current user only)
    $contacts = [];
    $cq = mysqli_prepare($connection, "SELECT phone, emergency_contact, location 
                                       FROM contact_emergency WHERE user_id=?");
    mysqli_stmt_bind_param($cq,'i',$user_id);
    mysqli_stmt_execute($cq);
    $res = mysqli_stmt_get_result($cq);
    while($r = mysqli_fetch_assoc($res)) $contacts[] = $r;
    file_put_contents($export_folder.'/contact_emergency.json', json_encode($contacts, JSON_PRETTY_PRINT));
    // --- END EXPORT ---

    $nav = $_POST['nav'] ?? 'next';
    $next = 'doctors_list.php?email='.urlencode($email);
    $prev = 'contact_emergency.php?email='.urlencode($email);
    header('Location: '.($nav==='prev' ? $prev : $next));
    exit;
}

$store=0; $share=0; $anon=0;
$q = mysqli_query($connection,'SELECT store_data, share_with_doctor, anonymized_use FROM consent WHERE user_id='.(int)$user_id.' ORDER BY created_at DESC LIMIT 1');
if($q && $r=mysqli_fetch_assoc($q)){
    $store = (int)$r['store_data'];
    $share = (int)$r['share_with_doctor'];
    $anon = (int)$r['anonymized_use'];
}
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
            <form id="pageForm" method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
                <input type="hidden" id="nav" name="nav" value="next" />
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentStore" name="consentStore" <?php echo $store? 'checked':''; ?>> I agree that my data may be stored for personal use & analysis.</label>
                </div>
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentShare" name="consentShare" <?php echo $share? 'checked':''; ?>> I agree that my data may be shared with a doctor if an appointment is booked.</label>
                </div>
                <div style="margin-bottom:10px">
                    <label><input type="checkbox" id="consentAnon" name="consentAnon" <?php echo $anon? 'checked':''; ?>> I agree that anonymized data may be used to improve the service.</label>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>