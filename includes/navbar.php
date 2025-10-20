<?php
$page = basename($_SERVER['PHP_SELF']);
$email = isset($_GET['email']) ? $_GET['email'] : '';
?>
<div class="top-navbar">
  <span class="logo">INVESTech Health</span>
  <nav>
    <?php if($page==="register.php"): ?>
      <a href="register.php">Register</a>
    <?php endif; ?>
    <?php if($page!=="register.php"): ?>
      <a href="symptoms.php<?php echo $email ? '?email='.urlencode($email) : '';?>">Symptoms</a>
      <a href="medical_history.php<?php echo $email ? '?email='.urlencode($email) : '';?>">Medical History</a>
      <a href="contact_emergency.php<?php echo $email ? '?email='.urlencode($email) : '';?>">Emergency</a>
      <a href="consent.php<?php echo $email ? '?email='.urlencode($email) : '';?>">Consent</a>
    <?php endif; ?>
    <?php if($email): ?>
      <a href="signout.php" style="margin-left:2rem;color:#d9534f;font-weight:bold">Sign Out</a>
    <?php endif; ?>
  </nav>
</div>