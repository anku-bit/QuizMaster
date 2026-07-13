<?php
require_once('includes/session.php');
if (is_logged_in()) {
    redirect('home.php');
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>QuizMaster - Test Your Knowledge</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="hero-page">
  <div class="hero-box">
    <div class="hero-logo">&#127942;</div>
    <h1>QuizMaster</h1>
    <p>Test your knowledge across multiple categories!</p>
    <div class="hero-stats">
      <?php
      $total_q = db_fetch(db_query("SELECT COUNT(*) as cnt FROM questions"));
      $total_c = db_fetch(db_query("SELECT COUNT(*) as cnt FROM categories"));
      $total_u = db_fetch(db_query("SELECT COUNT(*) as cnt FROM users WHERE role='user'"));
      ?>
      <div class="stat-box">
        <span class="stat-num"><?php echo $total_q['cnt']; ?></span>
        <span class="stat-lbl">Questions</span>
      </div>
      <div class="stat-box">
        <span class="stat-num"><?php echo $total_c['cnt']; ?></span>
        <span class="stat-lbl">Categories</span>
      </div>
      <div class="stat-box">
        <span class="stat-num"><?php echo $total_u['cnt']; ?></span>
        <span class="stat-lbl">Players</span>
      </div>
    </div>
    <div class="hero-btns">
      <a href="login.php" class="btn btn-primary">Login</a>
      <a href="register.php" class="btn btn-outline">Register</a>
    </div>
  </div>
</div>
</body>
</html>
