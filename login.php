<?php
require 'includes/dbconn.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    if(!$email || !$role || !$password) {
        $err = 'Email, role, and password are required.';
    } else {
        $stmt = mysqli_prepare($connection, "SELECT password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hashed_password, $found_role);
        if(mysqli_stmt_fetch($stmt)) {
            if($found_role !== $role) {
                $err = 'No such user for this role.';
            } elseif(!password_verify($password, $hashed_password)) {
                $err = 'Incorrect password.';
            } else {
                if($role === 'doctor') {
                    header('Location: doctor_dashboard.php?email='.urlencode($email)); exit;
                } else {
                    header('Location: symptoms.php?email='.urlencode($email)); exit;
                }
            }
        } else {
            $err = 'No such user found.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="master.css">
</head>
<body>
  <main class="container card" style="margin-top:48px">
    <h2>Login</h2>
    <form method="POST" autocomplete="off">
      <div class="row">
        <div class="col">
          <label>Email</label>
          <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
        </div>
        <div class="col">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <div class="col">
          <label>Role</label>
          <select name="role" required>
            <option value="">Select</option>
            <option value="patient" <?php if(isset($_POST['role'])&&$_POST['role']==='patient') echo 'selected'; ?>>Patient</option>
            <option value="doctor" <?php if(isset($_POST['role'])&&$_POST['role']==='doctor') echo 'selected'; ?>>Doctor</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn">Login</button>
    </form>
    <?php if($err): ?><div style="color:#d9534f;margin-top:18px"><?php echo htmlspecialchars($err) ?></div><?php endif; ?>
    <div style="margin-top:12px;font-size:14px;">Need an account? <a href="register.php">Register here</a></div>
  </main>
</body>
</html>
