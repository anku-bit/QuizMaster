<?php
require_once('includes/session.php');
if (!is_logged_in()) redirect('login.php');

$score_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($score_id <= 0) redirect('home.php');

// Get score record
$sql    = "SELECT s.*, c.name as cat_name FROM scores s JOIN categories c ON s.category_id = c.id WHERE s.id = $score_id AND s.user_id = " . (int)$_SESSION['user_id'] . " LIMIT 1";
$result = db_query($sql);
if (db_num_rows($result) == 0) redirect('home.php');
$score_data = db_fetch($result);

$percentage  = round(($score_data['score'] / $score_data['total_questions']) * 100);
$grade_info  = get_grade($percentage);
$answers     = isset($_SESSION['quiz_answers']) ? $_SESSION['quiz_answers'] : array();
$questions   = isset($_SESSION['quiz_questions']) ? $_SESSION['quiz_questions'] : array();

// Clear quiz session
unset($_SESSION['quiz_questions']);
unset($_SESSION['quiz_index']);
unset($_SESSION['quiz_score']);
unset($_SESSION['quiz_start']);
unset($_SESSION['quiz_answers']);
unset($_SESSION['quiz_cat']);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Result - QuizMaster</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster</div>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="leaderboard.php">Leaderboard</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <!-- Result Card -->
  <div class="result-card">
    <div class="result-icon"><?php
      if ($percentage >= 80) {
    echo '&#127942;'; 
} elseif ($percentage >= 60) {
    echo '&#127881;'; 
} elseif ($percentage >= 40) {
    echo '&#128077;'; 
} else {
    echo '&#128532;'; 
}
    ?></div>
    <h1 style="color:<?php echo $grade_info['color']; ?>"><?php echo $grade_info['label']; ?></h1>
    <div class="result-grade" style="color:<?php echo $grade_info['color']; ?>"><?php echo $grade_info['grade']; ?></div>

    <div class="result-stats">
      <div class="res-stat">
        <span class="res-num"><?php echo $score_data['score']; ?>/<?php echo $score_data['total_questions']; ?></span>
        <span class="res-lbl">Score</span>
      </div>
      <div class="res-stat">
        <span class="res-num" style="color:<?php echo $grade_info['color']; ?>"><?php echo $percentage; ?>%</span>
        <span class="res-lbl">Percentage</span>
      </div>
      <div class="res-stat">
        <span class="res-num"><?php echo format_time($score_data['time_taken']); ?></span>
        <span class="res-lbl">Time Taken</span>
      </div>
    </div>

    <div class="result-category"><?php echo get_category_emoji($score_data['cat_name']); ?> <?php echo htmlspecialchars($score_data['cat_name']); ?></div>

    <div class="result-btns">
      <a href="quiz.php?cat=<?php echo $score_data['category_id']; ?>" class="btn btn-primary">Play Again</a>
      <a href="home.php" class="btn btn-outline">Choose Category</a>
      <a href="leaderboard.php" class="btn btn-outline">Leaderboard</a>
    </div>
  </div>

  <!-- Answer Review -->
  <?php if (count($questions) > 0 && count($answers) > 0): ?>
 <h2 class="section-title">&#128221; Answer Review</h2>
  <?php foreach ($questions as $idx => $q): ?>
  <?php if (!isset($answers[$idx])) continue; ?>
  <?php $ans = $answers[$idx]; ?>
  <div class="review-card <?php echo $ans['is_right'] ? 'correct' : 'wrong'; ?>">
    <div class="review-q">
      <span class="review-num">Q<?php echo ($idx + 1); ?></span>
      <?php echo htmlspecialchars($q['question']); ?>
      <span class="review-status"><?php echo $ans['is_right'] ? '✅' : '❌'; ?></span>
    </div>
    <?php if (!$ans['is_right']): ?>
    <div class="review-ans">
      <span class="wrong-ans">Your answer: <?php echo strtoupper($ans['selected']); ?> - <?php echo htmlspecialchars($q['option_' . $ans['selected']]); ?></span><br>
     <span class="right-ans">&#9989; Correct: <?php echo strtoupper($ans['correct']); ?> - <?php echo htmlspecialchars($q['option_' . $ans['correct']]); ?></span>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>
