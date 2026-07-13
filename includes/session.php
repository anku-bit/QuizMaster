<?php
if (session_id() == '') {
    session_start();
}
require_once(dirname(__FILE__) . '/db.php');
require_once(dirname(__FILE__) . '/functions.php');
?>
