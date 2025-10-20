<?php require 'includes/dbconn.php'; ?>
<?php 
$msg = '';
$alreadyExists = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    if(!$name || !$email || !$role || !$password) {
        $msg = 'Name, email, role, and password are required.';
    } else {
        $check_stmt = mysqli_prepare($connection, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, 's', $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        if(mysqli_stmt_num_rows($check_stmt) > 0) {
            $alreadyExists = true;
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($connection, "INSERT INTO users (name,email,password,dob,gender,role) VALUES (?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, 'ssssss', $name, $email, $password_hash, $dob, $gender, $role);
            if(mysqli_stmt_execute($stmt)) {
                if($role==='doctor') {
                    header('Location: doctor_dashboard.php?email='.urlencode($email));
                    exit;
                } else {
                    header('Location: symptoms.php?email='.urlencode($email));
                    exit;
                }
            } else {
                $msg = 'Registration failed. Please try again later.';
            }
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="master.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main class="container card">
        <h2>User Registration</h2>
        <form id="registerForm" method="POST" autocomplete="off">
            <div class="row">
                <div class="col">
                  <label for="name">Name</label>
                  <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"/>
                </div>
                <div class="col">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"/>
                </div>
            </div>
            <div class="row">
                <div class="col">
                  <label for="password">Password</label>
                  <input type="password" id="password" name="password" required minlength="6" />
                </div>
                <div class="col">
                  <label for="dob">Date of Birth</label>
                  <input type="date" id="dob" name="dob" value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : '' ?>"/>
                </div>
            </div>
            <div class="row">
                <div class="col">
                  <label for="gender">Gender</label>
                  <select id="gender" name="gender">
                      <option value="">Select</option>
                      <option value="female" <?php if(isset($_POST['gender']) && $_POST['gender']==='female') echo 'selected'; ?>>Female</option>
                      <option value="male" <?php if(isset($_POST['gender']) && $_POST['gender']==='male') echo 'selected'; ?>>Male</option>
                      <option value="other" <?php if(isset($_POST['gender']) && $_POST['gender']==='other') echo 'selected'; ?>>Other / Prefer not to say</option>
                  </select>
                </div>
                <div class="col">
                  <label for="role">Role</label>
                  <select id="role" name="role" required>
                      <option value="">Select</option>
                      <option value="patient" <?php if(isset($_POST['role']) && $_POST['role']==='patient') echo 'selected'; ?>>Patient</option>
                      <option value="doctor" <?php if(isset($_POST['role']) && $_POST['role']==='doctor') echo 'selected'; ?>>Doctor</option>
                  </select>
                </div>
            </div>
            <?php if($msg): ?><div style="color:#d9534f;margin-top:18px"><?php echo $msg ?></div><?php endif; ?>
            <button type="submit" class="btn">Register</button>
        </form>
        <div style="margin-top:14px;font-size:15px;">Already have an account? <a href="login.php">Sign in here</a></div>
    </main>
    <?php if($alreadyExists): ?>
      <script>alert('A user with this email already exists. Please sign in.');</script>
    <?php endif; ?>
    <script src="main.js"></script>
  </body>
</html>