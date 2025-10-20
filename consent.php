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

if($_SERVER['REQUEST_METHOD']==='POST'){
    $store = isset($_POST['consentStore']) ? 1 : 0;
    $share = isset($_POST['consentShare']) ? 1 : 0;
    $anon = isset($_POST['consentAnon']) ? 1 : 0;

    mysqli_query($connection,'DELETE FROM consent WHERE user_id='.(int)$user_id);
    $stmt = mysqli_prepare($connection,'INSERT INTO consent (user_id, store_data, share_with_doctor, anonymized_use) VALUES (?,?,?,?)');
    mysqli_stmt_bind_param($stmt,'iiii',$user_id,$store,$share,$anon);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $nav = $_POST['nav'] ?? 'next';
    $next = 'analysis.php?email='.urlencode($email);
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