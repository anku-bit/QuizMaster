<?php
require_once('includes/session.php');
if (!is_logged_in()) redirect('login.php');

$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$categories  = get_categories();
$leaderboard = get_leaderboard($cat_id, 20);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Leaderboard - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">QuizMaster</div>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="leaderboard.php" class="active">Leaderboard</a>
    <a href="history.php">My History</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <h1 class="page-title">&#127942; Leaderboard</h1>

  <!-- Category Filter -->
  <div class="filter-bar">
    <a href="leaderboard.php" class="btn <?php echo $cat_id == 0 ? 'btn-primary' : 'btn-outline'; ?>">All Categories</a>
    <?php foreach ($categories as $cat): ?>
    <a href="leaderboard.php?cat=<?php echo $cat['id']; ?>" class="btn <?php echo $cat_id == $cat['id'] ? 'btn-primary' : 'btn-outline'; ?>">
      <?php echo get_category_emoji($cat['name']); ?> <?php echo htmlspecialchars($cat['name']); ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Podium Top 3 -->
  <?php if (count($leaderboard) >= 3): ?>
  <div class="podium">
    <div class="podium-item silver">
      <div class="podium-rank">&#127944;</div>
      <div class="podium-name"><?php echo htmlspecialchars($leaderboard[1]['name']); ?></div>
      <div class="podium-score"><?php echo $leaderboard[1]['percentage']; ?>%</div>
      <div class="podium-block" style="height:80px; background:#C0C0C0"></div>
    </div>
    <div class="podium-item gold">
      <div class="podium-rank">&#127943;</div>
      <div class="podium-name"><?php echo htmlspecialchars($leaderboard[0]['name']); ?></div>
      <div class="podium-score"><?php echo $leaderboard[0]['percentage']; ?>%</div>
      <div class="podium-block" style="height:110px; background:#FFD700"></div>
    </div>
    <div class="podium-item bronze">
      <div class="podium-rank">&#127945;</div>
      <div class="podium-name"><?php echo htmlspecialchars($leaderboard[2]['name']); ?></div>
      <div class="podium-score"><?php echo $leaderboard[2]['percentage']; ?>%</div>
      <div class="podium-block" style="height:60px; background:#CD7F32"></div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Full Table -->
  <div class="table-wrap">
    <table class="data-table">
      <tr>
        <th>Rank</th>
        <th>Player</th>
        <th>Category</th>
        <th>Score</th>
        <th>Percentage</th>
        <th>Time</th>
        <th>Date</th>
      </tr>
      <?php if (count($leaderboard) == 0): ?>
      <tr><td colspan="7" style="text-align:center; padding:30px; color:#999">No scores yet. Be the first to play!</td></tr>
      <?php endif; ?>
      <?php foreach ($leaderboard as $i => $row): ?>
      <tr <?php if ($row['user_id'] == $_SESSION['user_id']) echo 'class="highlight"'; ?>>
        <td><?php
         if ($i == 0) {
    echo '&#127943;'; 
} elseif ($i == 1) {
    echo '&#127944;'; 
} elseif ($i == 2) {
    echo '&#127945;'; 
}
          else echo ($i + 1);
        ?></td>
        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong><br><small>@<?php echo htmlspecialchars($row['username']); ?></small></td>
        <td><?php echo get_category_emoji($row['cat_name']); ?> <?php echo htmlspecialchars($row['cat_name']); ?></td>
        <td><?php echo $row['score']; ?>/<?php echo $row['total_questions']; ?></td>
        <td>
          <?php $g = get_grade($row['percentage']); ?>
          <span class="badge" style="background:<?php echo $g['color']; ?>"><?php echo $row['percentage']; ?>% (<?php echo $g['grade']; ?>)</span>
        </td>
        <td><?php echo format_time($row['time_taken']); ?></td>
        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
