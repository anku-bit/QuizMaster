<?php
require_once('../includes/session.php');
if (!is_logged_in() || !is_admin()) redirect('../login.php');

$users = array();
$res = db_query("SELECT u.*, (SELECT COUNT(*) FROM scores WHERE user_id=u.id) as attempts FROM users u ORDER BY u.created_at DESC");
while ($row = db_fetch($res)) $users[] = $row;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Users - Admin</title>
<link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<div class="navbar">
  <div class="nav-brand">&#127942; QuizMaster Admin</div>
  <div class="nav-links">
    <a href="index.php">Dashboard</a>
    <a href="categories.php">Categories</a>
    <a href="questions.php">Questions</a>
    <a href="users.php" class="active">Users</a>
    <a href="../logout.php">Logout</a>
  </div>
</div>
<div class="container">
 <h1 class="page-title">&#x1F465; All Users</h1>
  <div class="table-wrap">
    <table class="data-table">
      <tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Attempts</th><th>Joined</th></tr>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td>@<?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><span class="badge" style="background:<?php echo $u['role']=='admin' ? '#e74c3c' : '#3498db'; ?>"><?php echo $u['role']; ?></span></td>
        <td><?php echo $u['attempts']; ?></td>
        <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
