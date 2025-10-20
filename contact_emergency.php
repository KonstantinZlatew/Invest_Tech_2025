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
    $phone = $_POST['phone'] ?? '';
    $emergency = $_POST['emergencyContact'] ?? '';
    $location = $_POST['location'] ?? '';

    mysqli_query($connection,'DELETE FROM contact_emergency WHERE user_id='.(int)$user_id);
    $stmt = mysqli_prepare($connection,'INSERT INTO contact_emergency (user_id,phone,emergency_contact,location) VALUES (?,?,?,?)');
    mysqli_stmt_bind_param($stmt,'isss',$user_id,$phone,$emergency,$location);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $nav = $_POST['nav'] ?? 'next';
    $next = 'consent.php?email='.urlencode($email);
    $prev = 'medical_history.php?email='.urlencode($email);
    header('Location: '.($nav==='prev' ? $prev : $next));
    exit;
}

$phone=''; $emergency=''; $location='';
$q = mysqli_query($connection,'SELECT phone, emergency_contact, location FROM contact_emergency WHERE user_id='.(int)$user_id.' LIMIT 1');
if($q && $r=mysqli_fetch_assoc($q)){
    $phone = $r['phone'] ?? '';
    $emergency = $r['emergency_contact'] ?? '';
    $location = $r['location'] ?? '';
}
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
            <form id="pageForm" method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
                <input type="hidden" id="nav" name="nav" value="next" />
                <div class="row">
                    <div class="col">
                        <label>Phone</label>
                        <input type="text" id="phone" name="phone" placeholder="+30 69..." value="<?php echo htmlspecialchars($phone); ?>" />
                    </div>
                    <div class="col">
                        <label>Emergency contact</label>
                        <input type="text" id="emergencyContact" name="emergencyContact" placeholder="Name / Phone" value="<?php echo htmlspecialchars($emergency); ?>" />
                    </div>
                </div>
                <div>
                    <label>Location (optional)</label>
                    <input type="text" id="location" name="location" placeholder="City, Country or allow GPS" value="<?php echo htmlspecialchars($location); ?>" />
                    <button type="button" class="btn ghost" id="detectLocation" style="margin-top:10px">Detect Location</button>
                </div>
            </form>
        </section>
    </main>
    <?php include 'includes/navbuttons.php'; ?>
</body>
</html>