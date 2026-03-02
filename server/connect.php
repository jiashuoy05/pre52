<?php
$db = new mysqli('localhost', 'root', '', 'db52-2');
date_default_timezone_set('Asia/Taipei');
if (empty($_SESSION)) {
    session_start();
}
?>