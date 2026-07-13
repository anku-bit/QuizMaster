<?php
require_once('includes/session.php');
if (!is_logged_in()) redirect('login.php');

$categories  = get_categories();
$user_scores = get_user_scores($_SESSION['user_id']);
$leaderboard = get_leaderboard(0, 5);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Home - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<!-- NAVBAR -->
<div class="navbar">
  <div class="nav-brand">QuizMaster</div>
  <div class="nav-links">
    <a href="home.php" class="active">Home</a>
    <a href="leaderboard.php">Leaderboard</a>
    <a href="history.php">My History</a>
    <a href="logout.php">Logout</a>
  </div>
 <div class="nav-user">&#128075; <?php echo htmlspecialchars($_SESSION['name']); ?></div>
</div>

<div class="container">
  <!-- Welcome Banner -->
  <div class="welcome-banner">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>! &#127881;</h2>
    <p>Choose a category and start your quiz journey!</p>
    <?php
    $total_attempts = count($user_scores);
    $best_pct = 0;
    foreach ($user_scores as $s) {
        if ($s['percentage'] > $best_pct) $best_pct = $s['percentage'];
    }
    ?>
    <div class="stats-row">
      <div class="stat-item"><span><?php echo $total_attempts; ?></span><small>Total Attempts</small></div>
      <div class="stat-item"><span><?php echo $best_pct; ?>%</span><small>Best Score</small></div>
    </div>
  </div>

  <!-- Categories -->
  <h2 class="section-title">&#128218; Choose Category</h2>
  <div class="category-grid">
    <?php foreach ($categories as $cat): ?>
    <?php $q_count = get_question_count($cat['id']); ?>
    <div class="cat-card">
      <div class="cat-emoji"><?php echo get_category_emoji($cat['name']); ?></div>
      <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
      <p><?php echo $q_count; ?> Questions</p>
      <a href="quiz.php?cat=<?php echo $cat['id']; ?>" class="btn btn-primary">Start Quiz</a>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Recent Scores -->
  <?php if (count($user_scores) > 0): ?>
  <h2 class="section-title">&#128202; My Recent Scores</h2>
  <div class="table-wrap">
    <table class="data-table">
      <tr><th>Category</th><th>Score</th><th>Percentage</th><th>Time</th><th>Date</th></tr>
      <?php foreach (array_slice($user_scores, 0, 5) as $s): ?>
      <?php $g = get_grade($s['percentage']); ?>
      <tr>
        <td><?php echo htmlspecialchars($s['cat_name']); ?></td>
        <td><?php echo $s['score']; ?>/<?php echo $s['total_questions']; ?></td>
        <td><span class="badge" style="background:<?php echo $g['color']; ?>"><?php echo $s['percentage']; ?>% (<?php echo $g['grade']; ?>)</span></td>
        <td><?php echo format_time($s['time_taken']); ?></td>
        <td><?php echo date('d M Y', strtotime($s['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>

  <!-- Mini Leaderboard -->
  <h2 class="section-title">&#127942; Top Players</h2>
  <div class="table-wrap">
    <table class="data-table">
      <tr><th>Rank</th><th>Player</th><th>Category</th><th>Score</th><th>%</th></tr>
      <?php foreach ($leaderboard as $i => $row): ?>
      <tr <?php if ($row['user_id'] == $_SESSION['user_id']) echo 'class="highlight"'; ?>>
        <td><?php
         if ($i == 0) echo '&#x1F947;';      
elseif ($i == 1) echo '&#x1F948;'; 
elseif ($i == 2) echo '&#x1F949;'; 
          else echo ($i+1);
        ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
        <td><?php echo $row['score']; ?>/<?php echo $row['total_questions']; ?></td>
        <td><?php echo $row['percentage']; ?>%</td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <p><a href="leaderboard.php" class="btn btn-outline">View Full Leaderboard</a></p>
</div>
</body>
</html>
