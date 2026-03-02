<?php
require_once('connect.php');
$img = imagecreate(18, 18);
$bg = imagecolorallocate($img, 255, 255, 153);
$font = imagecolorallocate($img, 0, 0, 0);
imagestring($img, 5, 0, 0, substr($_SESSION['cha'], $_GET['i'], 1), $font);
header('content-type: image/png');
imagepng($img);
imagedestroy($img);
?>