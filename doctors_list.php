<?php
require 'includes/dbconn.php';
$email = $_GET['email'] ?? '';
if (!$email) { header('Location: register.php'); exit; }

// Verify patient
$u = mysqli_prepare($connection,'SELECT user_id, role, name FROM users WHERE email=?');
mysqli_stmt_bind_param($u,'s',$email);
mysqli_stmt_execute($u);
mysqli_stmt_bind_result($u,$user_id,$role,$name);
mysqli_stmt_fetch($u);
mysqli_stmt_close($u);
if(!$user_id || $role!=='patient'){ header('Location: register.php'); exit; }

$docs = mysqli_query($connection,"SELECT doctor_id,name,specialization,city,country,consultation_type, years_experience, profile_image FROM doctors ORDER BY name ASC");

date_default_timezone_set('Europe/Sofia');
$todayNum = (int)date('N'); // 1=Mon ... 7=Sun
$todayDate = date('Y-m-d');
$now = date('H:i:s');

// Fetch all appointments for this patient
$patientAppointments = [];
$stmt = mysqli_prepare($connection, "SELECT doctor_id, appointment_date, hour FROM appointments WHERE patient_id=?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $appt_doc, $appt_date, $appt_hour);
while(mysqli_stmt_fetch($stmt)) {
    $patientAppointments[$appt_doc][] = substr($appt_hour,0,5).' on '.$appt_date;
}
mysqli_stmt_close($stmt);

// Fetch AI analysis for this patient
$ai_analysis = null;
// Check if ai_analysis table exists first
$table_check = mysqli_query($connection, "SHOW TABLES LIKE 'ai_analysis'");
if (mysqli_num_rows($table_check) > 0) {
    $ai_stmt = mysqli_prepare($connection, "SELECT ai_response, specialty, created_at FROM ai_analysis WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    if ($ai_stmt) {
        mysqli_stmt_bind_param($ai_stmt, "i", $user_id);
        mysqli_stmt_execute($ai_stmt);
        mysqli_stmt_bind_result($ai_stmt, $ai_response, $ai_specialty, $ai_created_at);
        if(mysqli_stmt_fetch($ai_stmt)) {
            $ai_analysis = [
                'response' => $ai_response,
                'specialty' => $ai_specialty,
                'created_at' => $ai_created_at
            ];
        }
        mysqli_stmt_close($ai_stmt);
    }
}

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
<div style="display: flex; align-items: flex-start; gap: 10px; margin: 20px; font-family: 'Segoe UI', Tahoma, sans-serif;">
    <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
        AI
    </div>
    <div style="background: #f1f3f6; border-radius: 18px; padding: 14px 18px; max-width: 450px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); font-size: 16px;">
        It sounds like you should see a <strong>cardiologist</strong> to address your chest pain.
    </div>
</div>
<main class="container card">
<h2>Available Doctors</h2>

<?php if ($ai_analysis): ?>
<div class="ai-analysis-card" style="background: #f0f8ff; border: 1px solid #4a90e2; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
    <h3 style="color: #4a90e2; margin-top: 0;">🤖 AI Health Analysis</h3>
    <div style="margin-bottom: 10px;">
        <strong>Analysis Date:</strong> <?php echo date('M j, Y \a\t g:i A', strtotime($ai_analysis['created_at'])); ?>
    </div>
    <div style="margin-bottom: 15px;">
        <strong>AI Recommendation:</strong><br>
        <div style="background: white; padding: 15px; border-radius: 5px; margin-top: 8px; line-height: 1.6;">
            <?php echo nl2br(htmlspecialchars($ai_analysis['response'])); ?>
        </div>
    </div>
    <?php if ($ai_analysis['specialty']): ?>
    <div style="background: #e8f5e8; padding: 10px; border-radius: 5px; border-left: 4px solid #28a745;">
        <strong>Recommended Specialty:</strong> <?php echo htmlspecialchars($ai_analysis['specialty']); ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php if(mysqli_num_rows($docs)===0): ?>
  <p>No doctors found yet.</p>
<?php else: ?>
  <div class="doctor-grid">
    <?php while($d=mysqli_fetch_assoc($docs)): ?>
    <?php
      $aid = (int)$d['doctor_id'];
      $av = mysqli_query($connection, "SELECT day_of_week,is_available,start_time,end_time FROM doctor_availability WHERE doctor_id=$aid");
      $online = false;
      $parts = [];
      $schedule_hours = []; // per day
      
      while($av && $r=mysqli_fetch_assoc($av)){
          if($r['is_available']){
              $dayName = ['','Mon','Tue','Wed','Thu','Fri','Sat','Sun'][$r['day_of_week']];
              $start = strtotime($r['start_time']);
              $end = strtotime($r['end_time']);
              $hours = [];
              for($t = $start; $t < $end; $t += 3600){
                  $hours[] = date('H:i', $t);
              }
              if (!isset($schedule_hours[$dayName])) 
                $schedule_hours[$dayName] = [];
              $schedule_hours[$dayName] = array_merge($schedule_hours[$dayName], $hours);

              $parts[] = ['label' => $dayName.' '.substr($r['start_time'],0,5).'-'.substr($r['end_time'],0,5)];

              if((int)$r['day_of_week'] === $todayNum && $r['start_time'] && $r['end_time']){
                  if($now >= $r['start_time'] && $now <= $r['end_time']) $online = true;
              }
          }
      }
      $schedule = $parts ? implode(' | ', array_column($parts,'label')) : 'No schedule set';
      $badge = $online ? '<span class="badge available">available now</span>' : '<span class="badge unavailable">unavailable</span>';
    ?>
    <div class="doctor-card">
      <div class="doctor-header">
        <img src="<?php echo htmlspecialchars($d['profile_image'] ?: 'uploads/default-doctor.png'); ?>" alt="Doctor photo" class="doctor-photo">
        <div class="doctor-name"><?php echo htmlspecialchars($d['name']); ?></div>
        <div><?php echo $badge; ?></div>
      </div>
      <div class="doctor-spec">Specialization: <?php echo htmlspecialchars($d['specialization']); ?></div>
      <div class="doctor-loc">Location: <?php echo htmlspecialchars(($d['city']?:'').($d['country']? ', '.$d['country'] : '')); ?></div>
      <div class="doctor-loc">Consultation: <?php echo htmlspecialchars($d['consultation_type']); ?></div>
      <div class="doctor-loc">Experience: <?php echo htmlspecialchars($d['years_experience']); ?></div>
      <div class="doctor-actions">
        <button class="btn small" data-open="modal-<?php echo $aid; ?>">View details</button>
        <div class="my-appointment-badge" id="appt-badge-<?php echo $aid; ?>">
          <?php 
            if(!empty($patientAppointments[$aid])) 
              echo implode(', ', $patientAppointments[$aid]); 
          ?>
        </div>
      </div>


    </div>

    <!-- Modal -->
    <div class="modal" id="modal-<?php echo $aid; ?>">
      <div class="modal-card">
        <div class="modal-header">
          <div class="modal-title">
            <img src="<?php echo htmlspecialchars($d['profile_image'] ?: 'uploads/default-doctor.png'); ?>" alt="Doctor photo" class="doctor-photo">
            <?php echo htmlspecialchars($d['name']); ?> — <?php echo htmlspecialchars($d['specialization']); ?>
          </div>
          <button class="modal-close" data-close>Close</button>
        </div>
        <div>
          <div class="small">Location: <?php echo htmlspecialchars(($d['city']?:'').($d['country']? ', '.$d['country'] : '')); ?></div>
          <div class="small">Consultation: <?php echo htmlspecialchars($d['consultation_type']); ?></div>
          <div class="small">Experience: <?php echo htmlspecialchars($d['years_experience']); ?></div>
          <div class="small" style="margin-top:8px">Available Hours</div>
          
          <div class="hours-grid">
            <?php foreach($schedule_hours as $day => $hours): ?>
              <div class="day-hours"><strong><?php echo $day; ?>:</strong>
              <?php 
                $dayNum = array_search($day, ['','Mon','Tue','Wed','Thu','Fri','Sat','Sun']); 
                $dayOffset = ($dayNum - $todayNum + 7) % 7;
                $slotDate = date('Y-m-d', strtotime("+$dayOffset days"));

                // Fetch booked hours for this specific day
                $booked_hours_day = [];
                $stmt = mysqli_prepare($connection, "SELECT hour FROM appointments WHERE doctor_id = ? AND appointment_date = ?");
                mysqli_stmt_bind_param($stmt, "is", $aid, $slotDate);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $appt_hour);
                while(mysqli_stmt_fetch($stmt)) { $booked_hours_day[] = substr($appt_hour,0,5); }
                mysqli_stmt_close($stmt);
              ?>
              <?php foreach($hours as $hour): 
                    $isBooked = in_array($hour, $booked_hours_day);
              ?>
                <button class="btn small hour-btn <?php echo $isBooked ? 'booked' : ''; ?>" 
                        data-hour="<?php echo $hour; ?>" 
                        data-doctor="<?php echo $aid; ?>"
                        data-date="<?php echo $slotDate; ?>"
                        <?php echo $isBooked ? 'disabled' : ''; ?> >
                    <?php echo $hour; ?>
                </button>
              <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="btn appoint-btn" data-doctor="<?php echo $aid; ?>" data-patient="<?php echo $user_id; ?>">Appoint</button>
        </div>
      </div>
    </div>

    <?php endwhile; ?>
  </div>
<?php endif; ?>
</main>
</body>
</html>
