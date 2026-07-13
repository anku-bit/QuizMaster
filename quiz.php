<?php
require_once('includes/session.php');
if (!is_logged_in()) redirect('login.php');

$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
if ($cat_id <= 0) redirect('home.php');

$category = get_category($cat_id);
if (!$category) redirect('home.php');

// Load questions into session on first load
if (!isset($_SESSION['quiz_questions']) || !isset($_SESSION['quiz_cat']) || $_SESSION['quiz_cat'] != $cat_id) {
    $questions = get_questions_by_category($cat_id, 10);
    if (count($questions) == 0) {
        redirect('home.php');
    }
    $_SESSION['quiz_questions'] = $questions;
    $_SESSION['quiz_cat']       = $cat_id;
    $_SESSION['quiz_index']     = 0;
    $_SESSION['quiz_score']     = 0;
    $_SESSION['quiz_start']     = time();
    $_SESSION['quiz_answers']   = array();
}

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['answer'])) {
    $current = $_SESSION['quiz_index'];
    $answer  = $_POST['answer'];
    $q       = $_SESSION['quiz_questions'][$current];
    $correct = $q['correct'];

    $_SESSION['quiz_answers'][$current] = array(
        'selected' => $answer,
        'correct'  => $correct,
        'is_right' => ($answer == $correct)
    );

    if ($answer == $correct) {
        $_SESSION['quiz_score']++;
    }

    $_SESSION['quiz_index']++;

    // All questions done?
    if ($_SESSION['quiz_index'] >= count($_SESSION['quiz_questions'])) {
        $time_taken = time() - $_SESSION['quiz_start'];
        $score_id = save_score(
            $_SESSION['user_id'],
            $cat_id,
            $_SESSION['quiz_score'],
            count($_SESSION['quiz_questions']),
            $time_taken
        );
        redirect('result.php?id=' . $score_id);
    }
}

$current_index = $_SESSION['quiz_index'];
$questions     = $_SESSION['quiz_questions'];
$total         = count($questions);
$current_q     = $questions[$current_index];
$progress_pct  = round(($current_index / $total) * 100);
$time_limit    = 30; // seconds per question
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Quiz - <?php echo htmlspecialchars($category['name']); ?></title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster</div>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>
  <div class="nav-user">Score: <?php echo $_SESSION['quiz_score']; ?>/<?php echo $current_index; ?></div>
</div>

<div class="quiz-container">
  <div class="quiz-header">
    <div class="quiz-meta">
      <span><?php echo get_category_emoji($category['name']); ?> <?php echo htmlspecialchars($category['name']); ?></span>
      <span id="timer" class="timer">&#9201; <span id="time-val"><?php echo $time_limit; ?></span>s</span>
    </div>

    <div class="progress-bar">
      <div class="progress-fill" style="width:<?php echo $progress_pct; ?>%"></div>
    </div>
    <div class="question-counter">Question <?php echo ($current_index + 1); ?> of <?php echo $total; ?></div>
  </div>

  <div class="quiz-body">
    <div class="question-text">
      <?php echo htmlspecialchars($current_q['question']); ?>
    </div>

    <form method="post" action="" id="quiz-form">
      <div class="options-grid">
        <label class="option-label">
          <input type="radio" name="answer" value="a" required>
          <span class="option-box"><span class="opt-letter">A</span> <?php echo htmlspecialchars($current_q['option_a']); ?></span>
        </label>
        <label class="option-label">
          <input type="radio" name="answer" value="b">
          <span class="option-box"><span class="opt-letter">B</span> <?php echo htmlspecialchars($current_q['option_b']); ?></span>
        </label>
        <label class="option-label">
          <input type="radio" name="answer" value="c">
          <span class="option-box"><span class="opt-letter">C</span> <?php echo htmlspecialchars($current_q['option_c']); ?></span>
        </label>
        <label class="option-label">
          <input type="radio" name="answer" value="d">
          <span class="option-box"><span class="opt-letter">D</span> <?php echo htmlspecialchars($current_q['option_d']); ?></span>
        </label>
      </div>
     <button type="submit" class="btn btn-primary btn-lg" id="next-btn">Next Question &rarr;</button>
    </form>
  </div>
</div>

<script type="text/javascript">
var timeLeft = <?php echo $time_limit; ?>;
var timerEl  = document.getElementById('time-val');
var timer    = setInterval(function() {
    timeLeft--;
    timerEl.innerHTML = timeLeft;
    if (timeLeft <= 5) {
        document.getElementById('timer').style.color = '#e74c3c';
    }
    if (timeLeft <= 0) {
        clearInterval(timer);
        // Auto-submit with no answer (skip)
        var form = document.getElementById('quiz-form');
        var hidden = document.createElement('input');
        hidden.type  = 'hidden';
        hidden.name  = 'answer';
        hidden.value = 'x'; // wrong answer
        form.appendChild(hidden);
        form.submit();
    }
}, 1000);

// Stop timer on submit
document.getElementById('quiz-form').onsubmit = function() {
    clearInterval(timer);
};
</script>
</body>
</html>
