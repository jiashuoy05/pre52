<?php
require_once('connect.php');
$sql = sprintf(
    "INSERT INTO log (uid, dtime, status) VALUES ('%s', NOW(), '%s')",
    $_SESSION['uid'],
    "登出"
);
$db->query($sql);
session_destroy();
header('location: ../pages/index.html');
?>