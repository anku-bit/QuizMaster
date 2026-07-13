<?php
require_once('../includes/session.php');
if (!is_logged_in() || !is_admin()) redirect('../login.php');

$total_users = db_fetch(db_query("SELECT COUNT(*) as cnt FROM users WHERE role='user'"));
$total_q     = db_fetch(db_query("SELECT COUNT(*) as cnt FROM questions"));
$total_cats  = db_fetch(db_query("SELECT COUNT(*) as cnt FROM categories"));
$total_scores= db_fetch(db_query("SELECT COUNT(*) as cnt FROM scores"));
$recent_scores = array();
$rs = db_query("SELECT s.*, u.name, u.username, c.name as cat_name FROM scores s JOIN users u ON s.user_id=u.id JOIN categories c ON s.category_id=c.id ORDER BY s.created_at DESC LIMIT 10");
while ($row = db_fetch($rs)) $recent_scores[] = $row;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Panel - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster Admin</div>
  <div class="nav-links">
    <a href="index.php" class="active">Dashboard</a>
    <a href="categories.php">Categories</a>
    <a href="questions.php">Questions</a>
    <a href="users.php">Users</a>
    <a href="../logout.php">Logout</a>
  </div>
</div>

<div class="container">
 <h1 class="page-title">&#128202; Admin Dashboard</h1>

  <div class="stats-cards">
    <div class="stat-card">
     <div class="sc-icon">&#128101;</div>
      <div class="sc-num"><?php echo $total_users['cnt']; ?></div>
      <div class="sc-lbl">Total Users</div>
    </div>
    <div class="stat-card">
      <div class="sc-icon">&#10067;</div>
      <div class="sc-num"><?php echo $total_q['cnt']; ?></div>
      <div class="sc-lbl">Questions</div>
    </div>
    <div class="stat-card">
      <div class="sc-icon">&#128218;</div>
      <div class="sc-num"><?php echo $total_cats['cnt']; ?></div>
      <div class="sc-lbl">Categories</div>
    </div>
    <div class="stat-card">
      <div class="sc-icon">&#127919;</div>
      <div class="sc-num"><?php echo $total_scores['cnt']; ?></div>
      <div class="sc-lbl">Quiz Attempts</div>
    </div>
  </div>

  <div class="admin-actions">
    <a href="categories.php" class="admin-card">&#128218; Manage Categories</a>
<a href="questions.php" class="admin-card">&#10067; Manage Questions</a>
<a href="users.php" class="admin-card">&#128101; Manage Users</a>
<a href="../leaderboard.php" class="admin-card">&#127942; View Leaderboard</a>
  </div>

  <h2 class="section-title">Recent Quiz Attempts</h2>
  <div class="table-wrap">
    <table class="data-table">
      <tr><th>User</th><th>Category</th><th>Score</th><th>%</th><th>Date</th></tr>
      <?php foreach ($recent_scores as $s): ?>
      <tr>
        <td><?php echo htmlspecialchars($s['name']); ?></td>
        <td><?php echo htmlspecialchars($s['cat_name']); ?></td>
        <td><?php echo $s['score']; ?>/<?php echo $s['total_questions']; ?></td>
        <td><?php echo round(($s['score']/$s['total_questions'])*100); ?>%</td>
        <td><?php echo date('d M Y H:i', strtotime($s['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
