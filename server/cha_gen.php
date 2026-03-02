<?php
require_once('connect.php');
$_SESSION['cha'] = substr(str_shuffle('0123456789'), 0, 4);
$arr = str_split($_SESSION['cha']);
asort($arr);
$_SESSION['cha_ans'] = "";
foreach ($arr as $k => $v) {
    $_SESSION['cha_ans'] .= $k;
}
