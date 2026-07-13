<?php
require_once('includes/session.php');
if (is_logged_in()) {
    if (is_admin()) redirect('admin/index.php');
    redirect('home.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);

    if ($username == '' || $_POST['password'] == '') {
        $error = 'Please enter username and password!';
    } else {
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1";
        $result = db_query($sql);
        if (db_num_rows($result) == 1) {
            $user = db_fetch($result);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] == 'admin') {
                redirect('admin/index.php');
            } else {
                redirect('home.php');
            }
        } else {
            $error = 'Invalid username or password!';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">&#127942; QuizMaster</div>
    <h2>Welcome Back!</h2>
    <?php if ($error != ''): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">
      </div>
      <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <p class="auth-link">New user? <a href="register.php">Register here</a></p>
    <p class="auth-link"><a href="index.php">Back to Home</a></p>
  </div>
</div>
</body>
</html>
