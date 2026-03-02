<?php
require_once('connect.php');
if (empty($_SESSION['error'])) {
    $_SESSION['error'] = 0;
}
function err_proc($msg)
{
    $_SESSION['error'] += 1;
    if ($_SESSION['error'] >= 3) {
        session_destroy();
        $_SESSION['loc'] = "../pages/error.html";
    } else {
        $_SESSION['loc'] = "../pages/login.html";
    }
    $_SESSION['msg'] = $msg;
}
$req = json_decode(file_get_contents('php://input'), true);
if ($_SESSION['cha_ans'] != $req['cha']) {
    err_proc('驗證碼錯誤');
} else {
    $sql = sprintf(
        "SELECT * FROM user WHERE acc='%s'",
        $req['acc']
    );
    $result = $db->query($sql);
    $row = $result->fetch_assoc();
    if ($result->num_rows == 0) {
        err_proc('帳號有誤');
    } else if ($row['pwd'] != $req['pwd']) {
        err_proc('密碼有誤');
        $sql = sprintf(
            "INSERT INTO log (uid, dtime, status) VALUES ('%s', NOW(), '%s')",
            $row['uid'],
            $_SESSION['msg']
        );
        $db->query($sql);
    } else {
        $_SESSION['uid'] = $row['uid'];
        $_SESSION['acc'] = $row['acc'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['per'] = $row['per'];
        $_SESSION['isLogin'] = true;
        $_SESSION['msg'] = '登入成功';
        $sql = sprintf(
            "INSERT INTO log (uid, dtime, status) VALUES ('%s', NOW(), '%s')",
            $_SESSION['uid'],
            $_SESSION['msg']
        );
        $db->query($sql);
        if ($_SESSION['per'] == 1) {
            $_SESSION['loc'] = "../pages/manage.html";
        } else {
            $_SESSION['loc'] = "../pages/member.html";
        }
    }
}
print_r(json_encode($_SESSION));
