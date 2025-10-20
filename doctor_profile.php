<?php
require 'includes/dbconn.php';
$email = $_GET['email'] ?? '';
if(!$email){ header('Location: login.php'); exit; }

// Verify doctor
$u = mysqli_prepare($connection,'SELECT user_id, role, name FROM users WHERE email=?');
mysqli_stmt_bind_param($u,'s',$email);
mysqli_stmt_execute($u);
mysqli_stmt_store_result($u);
mysqli_stmt_bind_result($u,$user_id,$role,$user_name);
mysqli_stmt_fetch($u);
mysqli_stmt_free_result($u);
mysqli_stmt_close($u);
if(!$user_id || $role!=='doctor'){ header('Location: login.php'); exit; }

// Fetch doctor data
$d = mysqli_prepare($connection,'SELECT doctor_id,name,phone,gender,specialization,medical_license_number,years_experience,medical_center,city,country,availability_status,consultation_type,bio,profile_image FROM doctors WHERE email=?');
mysqli_stmt_bind_param($d,'s',$email);
mysqli_stmt_execute($d);
mysqli_stmt_store_result($d);
mysqli_stmt_bind_result($d,$doctor_id,$dname,$dphone,$dgender,$dspec,$dlic,$dexp,$dcenter,$dcity,$dcountry,$dstatus,$dctype,$dbio,$dprofile_image);
mysqli_stmt_fetch($d);
mysqli_stmt_free_result($d);
mysqli_stmt_close($d);

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = $_POST['name'] ?? $user_name;
  $phone = $_POST['phone'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $spec = $_POST['specialization'] ?? '';
  $lic = $_POST['medical_license_number'] ?? '';
  $exp = isset($_POST['years_experience'])? intval($_POST['years_experience']) : null;
  $center = $_POST['medical_center'] ?? '';
  $city = $_POST['city'] ?? '';
  $country = $_POST['country'] ?? '';
  $status = $_POST['availability_status'] ?? 'available';
  $ctype = $_POST['consultation_type'] ?? 'both';
  $bio = $_POST['bio'] ?? '';

  // --- IMAGE UPLOAD HANDLING ---
  if (isset($_FILES['doctor_image']) && $_FILES['doctor_image']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['doctor_image']['tmp_name'];
    $nameFile = basename($_FILES['doctor_image']['name']);
    $ext = strtolower(pathinfo($nameFile, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (in_array($ext, $allowed)) {
        $upload_dir = __DIR__ . '/uploads';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $new_name = uniqid('doctor_', true) . '.' . $ext;
        $upload_path = $upload_dir . '/' . $new_name;
        move_uploaded_file($tmp, $upload_path);
        // Store relative path
        $new_profile_image = 'uploads/' . $new_name;

        // Delete old image if exists
        if (!empty($profile_image) && file_exists(__DIR__ . '/' . $profile_image)) {
            @unlink(__DIR__ . '/' . $profile_image);
        }

        // Update variable for DB
        $profile_image = $new_profile_image;
    }
}
  // --- END UPLOAD ---
  if (empty($profile_image)) {
    $profile_image = $dprofile_image ?? null;
  }
  if($doctor_id){
    $up = mysqli_prepare($connection,'UPDATE doctors SET name=?, phone=?, gender=?, specialization=?, medical_license_number=?, years_experience=?, medical_center=?, city=?, country=?, availability_status=?, consultation_type=?, bio=?, profile_image=? WHERE doctor_id=?');
    mysqli_stmt_bind_param($up, 'sssssisssssssi',
      $name, $phone, $gender, $spec, $lic, $exp,
      $center, $city, $country, $status, $ctype,
      $bio, $profile_image, $doctor_id);
    mysqli_stmt_execute($up);
    mysqli_stmt_close($up);
  } else {
    $ins = mysqli_prepare($connection,'INSERT INTO doctors (name,email,phone,gender,specialization,medical_license_number,years_experience,medical_center,city,country,availability_status,consultation_type,bio,profile_image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    mysqli_stmt_bind_param($ins,'ssssssisssssss',$name,$email,$phone,$gender,$spec,$lic,$exp,$center,$city,$country,$status,$ctype,$bio,$profile_image);
    mysqli_stmt_execute($ins);
    $doctor_id = mysqli_insert_id($connection);
    mysqli_stmt_close($ins);
  }

  // Save availability
  for($day=1;$day<=7;$day++){
    $avail = isset($_POST['day_'.$day.'_available']) ? 1 : 0;
    $start = $avail ? ($_POST['day_'.$day.'_start'] ?? null) : null;
    $end = $avail ? ($_POST['day_'.$day.'_end'] ?? null) : null;
    if($avail && $start && $end && $start >= $end){ $end = $start; }
    $av = mysqli_prepare($connection,'INSERT INTO doctor_availability (doctor_id, day_of_week, is_available, start_time, end_time) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE is_available=VALUES(is_available), start_time=VALUES(start_time), end_time=VALUES(end_time)');
    mysqli_stmt_bind_param($av,'iiiss',$doctor_id,$day,$avail,$start,$end);
    mysqli_stmt_execute($av);
    mysqli_stmt_close($av);
  }

  header('Location: doctor_profile.php?email='.urlencode($email).'&saved=1');
  exit;
}

// Prefill availability
$availability = array_fill(1,7,['is_available'=>0,'start_time'=>'','end_time'=>'']);
if($doctor_id){
  $q = mysqli_prepare($connection,'SELECT day_of_week,is_available,start_time,end_time FROM doctor_availability WHERE doctor_id=?');
  mysqli_stmt_bind_param($q,'i',$doctor_id);
  mysqli_stmt_execute($q);
  mysqli_stmt_store_result($q);
  mysqli_stmt_bind_result($q,$dw,$ia,$st,$et);
  while(mysqli_stmt_fetch($q)){
    $availability[$dw] = ['is_available'=>$ia,'start_time'=>$st,'end_time'=>$et];
  }
  mysqli_stmt_free_result($q);
  mysqli_stmt_close($q);
}
$saved = isset($_GET['saved']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Profile</title>
  <link rel="stylesheet" href="master.css">
  <script src="main.js"></script>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <main class="container card">
    <h2>Doctor Profile</h2>
    <?php if($saved): ?><div class="signup-error" style="background:#e7fff0;color:#157347;border:1px solid #b5efc4">Saved successfully.</div><?php endif; ?>

    <form method="POST" id="doctorForm" enctype="multipart/form-data">
      <div class="row">
        <div class="col">
          <label>Name</label>
          <input type="text" name="name" value="<?php echo htmlspecialchars($dname ?: $user_name); ?>" />
        </div>
        <div class="col">
          <label>Phone</label>
          <input type="text" name="phone" value="<?php echo htmlspecialchars($dphone ?? ''); ?>" />
        </div>
      </div>
      <div class="row">
        <div class="col">
          <label>Gender</label>
          <select name="gender">
            <option value="">Select</option>
            <option value="male" <?php if(($dgender??'')==='male') echo 'selected';?>>Male</option>
            <option value="female" <?php if(($dgender??'')==='female') echo 'selected';?>>Female</option>
            <option value="other" <?php if(($dgender??'')==='other') echo 'selected';?>>Other</option>
          </select>
        </div>
        <div class="col">
          <label>Specialization</label>
          <input type="text" name="specialization" value="<?php echo htmlspecialchars($dspec ?? ''); ?>" />
        </div>
      </div>

      <!-- Doctor Image Upload -->
      <div class="row">
        <div class="col">
          <label>Profile Image</label>
          <input type="file" name="doctor_image" accept="image/*" />
          <?php 
            $current_image = $dprofile_image ?? $profile_image ?? '';
            if (!empty($current_image)): ?>
              <div style="margin-top:10px;">
                <img src="<?php echo htmlspecialchars($current_image); ?>" alt="Doctor Image" class="doctor-photo">
              </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label>Medical License Number</label>
          <input type="text" name="medical_license_number" value="<?php echo htmlspecialchars($dlic ?? ''); ?>" />
        </div>
        <div class="col">
          <label>Years Experience</label>
          <input type="number" name="years_experience" value="<?php echo htmlspecialchars($dexp ?? ''); ?>" />
        </div>
      </div>
      <div class="row">
        <div class="col">
          <label>Medical Center</label>
          <input type="text" name="medical_center" value="<?php echo htmlspecialchars($dcenter ?? ''); ?>" />
        </div>
        <div class="col">
          <label>City</label>
          <input type="text" name="city" value="<?php echo htmlspecialchars($dcity ?? ''); ?>" />
        </div>
      </div>
      <div class="row">
        <div class="col">
          <label>Country</label>
          <input type="text" name="country" value="<?php echo htmlspecialchars($dcountry ?? ''); ?>" />
        </div>
        <div class="col">
          <label>Availability Status</label>
          <select name="availability_status">
            <option value="available" <?php if(($dstatus??'')==='available') echo 'selected';?>>Available</option>
            <option value="unavailable" <?php if(($dstatus??'')==='unavailable') echo 'selected';?>>Unavailable</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label>Consultation Type</label>
          <select name="consultation_type">
            <option value="both" <?php if(($dctype??'')==='both') echo 'selected';?>>Both</option>
            <option value="in-person" <?php if(($dctype??'')==='in-person') echo 'selected';?>>In-person</option>
            <option value="online" <?php if(($dctype??'')==='online') echo 'selected';?>>Online</option>
          </select>
        </div>
        <div class="col">
          <label>Bio</label>
          <input type="text" name="bio" value="<?php echo htmlspecialchars($dbio ?? ''); ?>" />
        </div>
      </div>

      <h3>Weekly Availability</h3>
      <?php 
        $days=['1'=>'Monday','2'=>'Tuesday','3'=>'Wednesday','4'=>'Thursday','5'=>'Friday','6'=>'Saturday','7'=>'Sunday'];
        foreach($days as $num=>$label){
          $ia = !empty($availability[$num]['is_available']);
          $st = $availability[$num]['start_time'] ?? '';
          $et = $availability[$num]['end_time'] ?? '';
          echo '<div class="row doctor-day" data-day="'.$num.'">';
          echo '  <div class="col"><label><input type="checkbox" class="day-available" name="day_'.$num.'_available" '.($ia?'checked':'').'> '.$label.'</label></div>';
          echo '  <div class="col"><label>From</label><input type="time" class="day-start" name="day_'.$num.'_start" value="'.htmlspecialchars($st).'" '.(!$ia?'disabled':'').' /></div>';
          echo '  <div class="col"><label>To</label><input type="time" class="day-end" name="day_'.$num.'_end" value="'.htmlspecialchars($et).'" '.(!$ia?'disabled':'').' /></div>';
          echo '</div>';
        }
      ?>

      <button type="submit" class="btn">Save</button>
    </form>
  </main>
</body>
</html>
