<?php
require_once('includes/session.php');
if (!is_logged_in()) redirect('login.php');

$user_scores = get_user_scores($_SESSION['user_id']);

$total_attempts = count($user_scores);
$total_correct  = 0;
$total_q        = 0;
foreach ($user_scores as $s) {
    $total_correct += $s['score'];
    $total_q       += $s['total_questions'];
}
$overall_pct = ($total_q > 0) ? round(($total_correct / $total_q) * 100) : 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>My History - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">🏆 QuizMaster</div>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="leaderboard.php">Leaderboard</a>
    <a href="history.php" class="active">My History</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <h1 class="page-title">📊 My Performance</h1>

  <!-- Summary Cards -->
  <div class="stats-cards">
    <div class="stat-card">
      <div class="sc-icon">🎯</div>
      <div class="sc-num"><?php echo $total_attempts; ?></div>
      <div class="sc-lbl">Total Attempts</div>
    </div>
    <div class="stat-card">
      <div class="sc-icon">✅</div>
      <div class="sc-num"><?php echo $total_correct; ?>/<?php echo $total_q; ?></div>
      <div class="sc-lbl">Correct Answers</div>
    </div>
    <div class="stat-card">
      <div class="sc-icon">📈</div>
      <div class="sc-num"><?php echo $overall_pct; ?>%</div>
      <div class="sc-lbl">Overall Accuracy</div>
    </div>
  </div>

  <!-- Score History Table -->
  <?php if ($total_attempts == 0): ?>
  <div class="empty-state">
    <p>🎮 You haven't played any quiz yet!</p>
    <a href="home.php" class="btn btn-primary">Start Playing</a>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <tr>
        <th>#</th>
        <th>Category</th>
        <th>Score</th>
        <th>Percentage</th>
        <th>Grade</th>
        <th>Time</th>
        <th>Date</th>
      </tr>
      <?php foreach ($user_scores as $i => $s): ?>
      <?php $g = get_grade($s['percentage']); ?>
      <tr>
        <td><?php echo ($i + 1); ?></td>
        <td><?php echo get_category_emoji($s['cat_name']); ?> <?php echo htmlspecialchars($s['cat_name']); ?></td>
        <td><?php echo $s['score']; ?>/<?php echo $s['total_questions']; ?></td>
        <td><?php echo $s['percentage']; ?>%</td>
        <td><span class="badge" style="background:<?php echo $g['color']; ?>"><?php echo $g['grade']; ?> - <?php echo $g['label']; ?></span></td>
        <td><?php echo format_time($s['time_taken']); ?></td>
        <td><?php echo date('d M Y, h:i A', strtotime($s['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>

  <p><a href="home.php" class="btn btn-outline">← Back to Home</a></p>
</div>
</body>
</html>
