<?php
require_once('../includes/session.php');
if (!is_logged_in() || !is_admin()) redirect('../login.php');

$msg   = '';
$error = '';

// DELETE question
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    db_query("DELETE FROM questions WHERE id=$id");
    $msg = 'Question deleted successfully!';
}

// ADD/EDIT question
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $cat_id   = (int)$_POST['category_id'];
    $question = sanitize($_POST['question']);
    $opt_a    = sanitize($_POST['option_a']);
    $opt_b    = sanitize($_POST['option_b']);
    $opt_c    = sanitize($_POST['option_c']);
    $opt_d    = sanitize($_POST['option_d']);
    $correct  = db_escape($_POST['correct']);

    if ($question == '' || $opt_a == '' || $opt_b == '' || $opt_c == '' || $opt_d == '' || $correct == '') {
        $error = 'All fields are required!';
    } else {
        if ($id > 0) {
            db_query("UPDATE questions SET category_id=$cat_id, question='$question', option_a='$opt_a', option_b='$opt_b', option_c='$opt_c', option_d='$opt_d', correct='$correct' WHERE id=$id");
            $msg = 'Question updated successfully!';
        } else {
            db_query("INSERT INTO questions (category_id, question, option_a, option_b, option_c, option_d, correct) VALUES ($cat_id, '$question', '$opt_a', '$opt_b', '$opt_c', '$opt_d', '$correct')");
            $msg = 'Question added successfully!';
        }
    }
}

// Edit mode
$edit_q = null;
if (isset($_GET['edit'])) {
    $eid    = (int)$_GET['edit'];
    $result = db_query("SELECT * FROM questions WHERE id=$eid LIMIT 1");
    $edit_q = db_fetch($result);
}

// Filter by category
$filter_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
if ($filter_cat > 0) {
    $questions = array();
    $res = db_query("SELECT q.*, c.name as cat_name FROM questions q JOIN categories c ON q.category_id=c.id WHERE q.category_id=$filter_cat ORDER BY q.id DESC");
} else {
    $questions = array();
    $res = db_query("SELECT q.*, c.name as cat_name FROM questions q JOIN categories c ON q.category_id=c.id ORDER BY q.id DESC");
}
while ($row = db_fetch($res)) $questions[] = $row;
$categories = get_categories();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Questions - Admin</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster Admin</div>
  <div class="nav-links">
    <a href="index.php">Dashboard</a>
    <a href="categories.php">Categories</a>
    <a href="questions.php" class="active">Questions</a>
    <a href="users.php">Users</a>
    <a href="../logout.php">Logout</a>
  </div>
</div>

<div class="container">
 <h1 class="page-title">&#10067; Manage Questions</h1>
  <?php if ($msg != ''): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
  <?php if ($error != ''): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

  <!-- Add/Edit Form -->
  <div class="form-card">
    <h3><?php echo $edit_q ? 'Edit Question' : 'Add New Question'; ?></h3>
    <form method="post" action="">
      <?php if ($edit_q): ?><input type="hidden" name="id" value="<?php echo $edit_q['id']; ?>"><?php endif; ?>
      <div class="form-group">
        <label>Category</label>
        <select name="category_id">
          <?php foreach ($categories as $cat): ?>
          <option value="<?php echo $cat['id']; ?>" <?php if ($edit_q && $edit_q['category_id'] == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Question</label>
        <textarea name="question" rows="3"><?php echo $edit_q ? htmlspecialchars($edit_q['question']) : ''; ?></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Option A</label>
          <input type="text" name="option_a" value="<?php echo $edit_q ? htmlspecialchars($edit_q['option_a']) : ''; ?>">
        </div>
        <div class="form-group">
          <label>Option B</label>
          <input type="text" name="option_b" value="<?php echo $edit_q ? htmlspecialchars($edit_q['option_b']) : ''; ?>">
        </div>
        <div class="form-group">
          <label>Option C</label>
          <input type="text" name="option_c" value="<?php echo $edit_q ? htmlspecialchars($edit_q['option_c']) : ''; ?>">
        </div>
        <div class="form-group">
          <label>Option D</label>
          <input type="text" name="option_d" value="<?php echo $edit_q ? htmlspecialchars($edit_q['option_d']) : ''; ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Correct Answer</label>
        <select name="correct">
          <?php foreach (array('a','b','c','d') as $opt): ?>
          <option value="<?php echo $opt; ?>" <?php if ($edit_q && $edit_q['correct'] == $opt) echo 'selected'; ?>>Option <?php echo strtoupper($opt); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><?php echo $edit_q ? 'Update Question' : 'Add Question'; ?></button>
      <?php if ($edit_q): ?><a href="questions.php" class="btn btn-outline">Cancel</a><?php endif; ?>
    </form>
  </div>

  <!-- Filter -->
  <div class="filter-bar">
    <a href="questions.php" class="btn <?php echo $filter_cat == 0 ? 'btn-primary' : 'btn-outline'; ?>">All</a>
    <?php foreach ($categories as $cat): ?>
    <a href="questions.php?cat=<?php echo $cat['id']; ?>" class="btn <?php echo $filter_cat == $cat['id'] ? 'btn-primary' : 'btn-outline'; ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
    <?php endforeach; ?>
  </div>

  <!-- Questions Table -->
  <div class="table-wrap">
    <table class="data-table">
      <tr><th>ID</th><th>Category</th><th>Question</th><th>Correct</th><th>Actions</th></tr>
      <?php foreach ($questions as $q): ?>
      <tr>
        <td><?php echo $q['id']; ?></td>
        <td><?php echo htmlspecialchars($q['cat_name']); ?></td>
        <td><?php echo htmlspecialchars(substr($q['question'], 0, 60)) . (strlen($q['question']) > 60 ? '...' : ''); ?></td>
        <td><span class="badge" style="background:#27ae60">Option <?php echo strtoupper($q['correct']); ?></span></td>
        <td>
          <a href="questions.php?edit=<?php echo $q['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
          <a href="questions.php?delete=<?php echo $q['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this question?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
