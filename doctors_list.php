<?php
require 'includes/dbconn.php';
$email = $_GET['email'] ?? '';
if(!$email){ header('Location: register.php'); exit; }
$u = mysqli_prepare($connection,'SELECT user_id, role, name FROM users WHERE email=?');
mysqli_stmt_bind_param($u,'s',$email);
mysqli_stmt_execute($u);
mysqli_stmt_bind_result($u,$user_id,$role,$name);
mysqli_stmt_fetch($u);
mysqli_stmt_close($u);
if(!$user_id || $role!=='patient'){ header('Location: register.php'); exit; }

$docs = mysqli_query($connection,"SELECT doctor_id,name,specialization,city,country,consultation_type, years_experience FROM doctors ORDER BY name ASC");
date_default_timezone_set('Europe/Sofia'); // adjust to your TZ
$todayNum = (int)date('N'); // 1..7
$now = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Doctors</title>
  <link rel="stylesheet" href="master.css">
  <script src="main.js"></script>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <main class="container card">
    <h2>Available Doctors</h2>
    <?php if(mysqli_num_rows($docs)===0): ?>
      <p>No doctors found yet.</p>
    <?php else: ?>
      <div class="doctor-grid">
        <?php while($d=mysqli_fetch_assoc($docs)): ?>
          <?php
            $aid = (int)$d['doctor_id'];
            $av = mysqli_query($connection, "SELECT day_of_week,is_available,start_time,end_time FROM doctor_availability WHERE doctor_id=$aid");
            $online = false; $parts=[];
            while($av && $r=mysqli_fetch_assoc($av)){
              if($r['is_available']){
                $parts[] = [
                  'label' => ['','Mon','Tue','Wed','Thu','Fri','Sat','Sun'][$r['day_of_week']].' '.substr($r['start_time'],0,5).'-'.substr($r['end_time'],0,5)
                ];
                if($r['day_of_week']===$todayNum && $r['start_time'] && $r['end_time']){
                  if($now >= $r['start_time'] && $now <= $r['end_time']) $online = true;
                }
              }
            }
            $badge = $online ? '<span class="badge available">available now</span>' : '<span class="badge unavailable">unavailable</span>';
            $schedule = $parts? implode(' | ', array_column($parts,'label')) : 'No schedule set';
          ?>
          <div class="doctor-card">
            <div class="doctor-header">
              <div class="doctor-name"><?php echo htmlspecialchars($d['name']); ?></div>
              <div><?php echo $badge; ?></div>
            </div>
            <div class="doctor-spec">Specialization: <?php echo htmlspecialchars($d['specialization']); ?></div>
            <div class="doctor-loc">Location: <?php echo htmlspecialchars(($d['city']?:'').($d['country']? ', '.$d['country'] : '')); ?></div>
            <div class="doctor-loc">Consultation: <?php echo htmlspecialchars($d['consultation_type']); ?></div>
            <div class="doctor-loc">Experience: <?php echo htmlspecialchars($d['years_experience']); ?></div>
            <div class="small" style="margin-top:6px">Availability: <?php echo htmlspecialchars($schedule); ?></div>
            <div class="doctor-actions">
              <button class="btn small" data-open="modal-<?php echo $aid; ?>">View details</button>
            </div>
          </div>

          <!-- Modal -->
          <div class="modal" id="modal-<?php echo $aid; ?>">
            <div class="modal-card">
              <div class="modal-header">
                <div class="modal-title"><?php echo htmlspecialchars($d['name']); ?> — <?php echo htmlspecialchars($d['specialization']); ?></div>
                <button class="modal-close" data-close>Close</button>
              </div>
              <div>
                <div class="small">Location: <?php echo htmlspecialchars(($d['city']?:'').($d['country']? ', '.$d['country'] : '')); ?></div>
                <div class="small">Consultation: <?php echo htmlspecialchars($d['consultation_type']); ?></div>
                <div class="small">Experience: <?php echo htmlspecialchars($d['years_experience']); ?></div>
                <div class="small" style="margin-top:8px">Schedule</div>
                <div class="small"><?php echo htmlspecialchars($schedule); ?></div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
