<?php

function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = db_escape($data);
    return $data;
}

function is_logged_in() {
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != '') {
        return true;
    }
    return false;
}

function is_admin() {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        return true;
    }
    return false;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function get_user($user_id) {
    $user_id = (int)$user_id;
    $sql = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
    $result = db_query($sql);
    return db_fetch($result);
}

function get_categories() {
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = db_query($sql);
    $cats = array();
    while ($row = db_fetch($result)) {
        $cats[] = $row;
    }
    return $cats;
}

function get_category($cat_id) {
    $cat_id = (int)$cat_id;
    $sql = "SELECT * FROM categories WHERE id = $cat_id LIMIT 1";
    $result = db_query($sql);
    return db_fetch($result);
}

function get_questions_by_category($cat_id, $limit = 10) {
    $cat_id = (int)$cat_id;
    $limit  = (int)$limit;
    $sql = "SELECT * FROM questions WHERE category_id = $cat_id ORDER BY RAND() LIMIT $limit";
    $result = db_query($sql);
    $questions = array();
    while ($row = db_fetch($result)) {
        $questions[] = $row;
    }
    return $questions;
}

function get_question_count($cat_id) {
    $cat_id = (int)$cat_id;
    $sql = "SELECT COUNT(*) as cnt FROM questions WHERE category_id = $cat_id";
    $result = db_query($sql);
    $row = db_fetch($result);
    return $row['cnt'];
}

function save_score($user_id, $cat_id, $score, $total, $time_taken) {
    $user_id    = (int)$user_id;
    $cat_id     = (int)$cat_id;
    $score      = (int)$score;
    $total      = (int)$total;
    $time_taken = (int)$time_taken;
    $sql = "INSERT INTO scores (user_id, category_id, score, total_questions, time_taken, created_at)
            VALUES ($user_id, $cat_id, $score, $total, $time_taken, NOW())";
    db_query($sql);
    return db_insert_id();
}

function get_leaderboard($cat_id = 0, $limit = 10) {
    $limit = (int)$limit;
    if ($cat_id > 0) {
        $cat_id = (int)$cat_id;
        $sql = "SELECT s.*, u.username, u.name, c.name as cat_name,
                       ROUND((s.score/s.total_questions)*100, 0) as percentage
                FROM scores s
                JOIN users u ON s.user_id = u.id
                JOIN categories c ON s.category_id = c.id
                WHERE s.category_id = $cat_id
                ORDER BY s.score DESC, s.time_taken ASC
                LIMIT $limit";
    } else {
        $sql = "SELECT s.*, u.username, u.name, c.name as cat_name,
                       ROUND((s.score/s.total_questions)*100, 0) as percentage
                FROM scores s
                JOIN users u ON s.user_id = u.id
                JOIN categories c ON s.category_id = c.id
                ORDER BY s.score DESC, s.time_taken ASC
                LIMIT $limit";
    }
    $result = db_query($sql);
    $rows = array();
    while ($row = db_fetch($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function get_user_scores($user_id) {
    $user_id = (int)$user_id;
    $sql = "SELECT s.*, c.name as cat_name,
                   ROUND((s.score/s.total_questions)*100, 0) as percentage
            FROM scores s
            JOIN categories c ON s.category_id = c.id
            WHERE s.user_id = $user_id
            ORDER BY s.created_at DESC";
    $result = db_query($sql);
    $rows = array();
    while ($row = db_fetch($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function get_grade($percentage) {
    if ($percentage >= 90) return array('grade' => 'A+', 'label' => 'Outstanding!', 'color' => '#27ae60');
    if ($percentage >= 80) return array('grade' => 'A',  'label' => 'Excellent!',   'color' => '#2ecc71');
    if ($percentage >= 70) return array('grade' => 'B',  'label' => 'Very Good!',   'color' => '#3498db');
    if ($percentage >= 60) return array('grade' => 'C',  'label' => 'Good',         'color' => '#f39c12');
    if ($percentage >= 50) return array('grade' => 'D',  'label' => 'Average',      'color' => '#e67e22');
    return array('grade' => 'F', 'label' => 'Try Again!', 'color' => '#e74c3c');
}

function format_time($seconds) {
    $seconds = (int)$seconds;
    $m = floor($seconds / 60);
    $s = $seconds % 60;
    return sprintf("%02d:%02d", $m, $s);
}

function get_category_emoji($name) {
    $name = strtolower($name);
  if (strpos($name, 'general') !== false) return '&#127757;'; 
if (strpos($name, 'science') !== false) return '&#128300;'; 
if (strpos($name, 'history') !== false) return '&#128220;'; 
if (strpos($name, 'math') !== false)    return '&#10135;';  
if (strpos($name, 'sport') !== false)   return '&#9917;';   
if (strpos($name, 'india') !== false || strpos($name, 'constitution') !== false) return '&#127470;&#127475;'; 
if (strpos($name, 'tech') !== false || strpos($name, 'computer') !== false)      return '&#128187;'; 
if (strpos($name, 'geo') !== false)     return '&#128506;&#65039;'; 
return '&#128218;'; 
}
?>
