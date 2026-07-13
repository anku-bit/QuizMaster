<?php
// PHP 5.2.6 Compatible - uses mysql_ functions
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'quiz_app');

$conn = mysql_connect(DB_HOST, DB_USER, DB_PASS);
if (!$conn) {
    die("<h2>Database Connection Failed!</h2><p>" . mysql_error() . "</p><p>Make sure WAMP is running and MySQL is started.</p>");
}

$db_selected = mysql_select_db(DB_NAME, $conn);
if (!$db_selected) {
    die("<h2>Database not found!</h2><p>Please import quiz_app.sql first.</p><p>Error: " . mysql_error() . "</p>");
}

mysql_query("SET NAMES 'utf8'");
mysql_query("SET CHARACTER SET utf8");

function db_query($sql) {
    $result = mysql_query($sql);
    if (!$result) {
        die("<h2>Query Error</h2><pre>" . mysql_error() . "</pre><pre>SQL: " . $sql . "</pre>");
    }
    return $result;
}

function db_fetch($result) {
    return mysql_fetch_assoc($result);
}

function db_num_rows($result) {
    return mysql_num_rows($result);
}

function db_escape($str) {
    return mysql_real_escape_string($str);
}

function db_insert_id() {
    return mysql_insert_id();
}

function db_affected_rows() {
    return mysql_affected_rows();
}
?>
