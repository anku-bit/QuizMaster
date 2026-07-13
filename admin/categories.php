<?php
require_once('../includes/session.php');
if (!is_logged_in() || !is_admin()) redirect('../login.php');

$msg = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $chk = db_fetch(db_query("SELECT COUNT(*) as cnt FROM questions WHERE category_id=$id"));
    if ($chk['cnt'] > 0) {
        $error = 'Cannot delete: category has ' . $chk['cnt'] . ' questions. Delete questions first.';
    } else {
        db_query("DELETE FROM categories WHERE id=$id");
        $msg = 'Category deleted!';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize($_POST['name']);
    if ($name == '') {
        $error = 'Category name is required!';
    } else {
        if ($id > 0) {
            db_query("UPDATE categories SET name='$name' WHERE id=$id");
            $msg = 'Category updated!';
        } else {
            db_query("INSERT INTO categories (name) VALUES ('$name')");
            $msg = 'Category added!';
        }
    }
}

$edit_cat = null;
if (isset($_GET['edit'])) {
    $eid      = (int)$_GET['edit'];
    $result   = db_query("SELECT * FROM categories WHERE id=$eid LIMIT 1");
    $edit_cat = db_fetch($result);
}

$categories = get_categories();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Categories - Admin</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster Admin</div>
  <div class="nav-links">
    <a href="index.php">Dashboard</a>
    <a href="categories.php" class="active">Categories</a>
    <a href="questions.php">Questions</a>
    <a href="users.php">Users</a>
    <a href="../logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <h1 class="page-title">&#128218; Manage Categories</h1>
  <?php if ($msg != ''): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
  <?php if ($error != ''): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

  <div class="form-card">
    <h3><?php echo $edit_cat ? 'Edit Category' : 'Add New Category'; ?></h3>
    <form method="post" action="">
      <?php if ($edit_cat): ?><input type="hidden" name="id" value="<?php echo $edit_cat['id']; ?>"><?php endif; ?>
      <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" placeholder="e.g. General Knowledge" value="<?php echo $edit_cat ? htmlspecialchars($edit_cat['name']) : ''; ?>">
      </div>
      <button type="submit" class="btn btn-primary"><?php echo $edit_cat ? 'Update' : 'Add Category'; ?></button>
      <?php if ($edit_cat): ?><a href="categories.php" class="btn btn-outline">Cancel</a><?php endif; ?>
    </form>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <tr><th>ID</th><th>Name</th><th>Questions</th><th>Actions</th></tr>
      <?php foreach ($categories as $cat): ?>
      <?php $qc = db_fetch(db_query("SELECT COUNT(*) as cnt FROM questions WHERE category_id=" . $cat['id'])); ?>
      <tr>
        <td><?php echo $cat['id']; ?></td>
        <td><?php echo get_category_emoji($cat['name']); ?> <?php echo htmlspecialchars($cat['name']); ?></td>
        <td><?php echo $qc['cnt']; ?></td>
        <td>
          <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
          <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
