<?php
require_once('includes/session.php');
if (is_logged_in()) redirect('home.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = sanitize($_POST['name']);
    $username = sanitize($_POST['username']);
    $email    = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($name == '' || $username == '' || $email == '' || $password == '') {
        $error = 'All fields are required!';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password != $confirm) {
        $error = 'Passwords do not match!';
    } else {
        // Check username exists
        $chk = db_query("SELECT id FROM users WHERE username='$username' LIMIT 1");
        if (db_num_rows($chk) > 0) {
            $error = 'Username already taken!';
        } else {
            $chk2 = db_query("SELECT id FROM users WHERE email='$email' LIMIT 1");
            if (db_num_rows($chk2) > 0) {
                $error = 'Email already registered!';
            } else {
                $pass_hash = md5($password);
                $sql = "INSERT INTO users (username, password, name, email, role, created_at)
                        VALUES ('$username', '$pass_hash', '$name', '$email', 'user', NOW())";
                db_query($sql);
                $success = 'Registration successful! <a href="login.php">Login now</a>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Register - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">&#127942; QuizMaster</div>
    <h2>Create Account</h2>
    <?php if ($error != ''): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success != ''): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter full name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Choose username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="text" name="email" placeholder="Enter email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Min 6 characters">
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm" placeholder="Repeat password">
      </div>
      <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>
    <p class="auth-link">Already have account? <a href="login.php">Login</a></p>
  </div>
</div>
</body>
</html>
