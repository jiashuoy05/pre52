<?php
require_once('connect.php');
if (isset($_GET['action'])) {
    $action = $_GET['action'];
}
$req = json_decode(file_get_contents('php://input'), true);
if (isset($req['date'])) {
    $date = date('Y-m-d', strtotime($req['date']));
}
if ($action == 'get_session') {
    print_r(json_encode($_SESSION));
} else if ($action == 'search_todos') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM c_todo WHERE uid='%s' AND date='%s' AND %s='%s' ORDER BY start %s",
        $_SESSION['uid'],
        $date,
        $req['col'],
        $req['val'],
        $req['order'],
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        $row['start'] = (int)$row['start'];
        $row['end'] = (int)$row['end'];
        $row['dur'] = $row['end'] - $row['start'];
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'order_todos') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM c_todo WHERE uid='%s' AND date='%s' ORDER BY %s %s",
        $_SESSION['uid'],
        $date,
        $req['col'],
        $req['order'],
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        $row['start'] = (int)$row['start'];
        $row['end'] = (int)$row['end'];
        $row['dur'] = $row['end'] - $row['start'];
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'get_todos') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM c_todo WHERE uid='%s' AND date='%s'",
        $_SESSION['uid'],
        $date
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        $row['start'] = (int)$row['start'];
        $row['end'] = (int)$row['end'];
        $row['dur'] = $row['end'] - $row['start'];
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'insert_todo') {
    echo $sql = sprintf(
        "INSERT INTO todo (uid, name, state, priority, start, end, content, date) VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')",
        $_SESSION['uid'],
        $req['name'],
        $req['state'],
        $req['priority'],
        $req['start'],
        $req['end'],
        $req['content'],
        $date
    );
    $db->query($sql);
} else if ($action == 'update_todo') {
    $sql = sprintf(
        "UPDATE todo SET name='%s', state='%s', priority='%s', start='%s', end='%s', content='%s' WHERE id='%s'",
        $req['name'],
        $req['state'],
        $req['priority'],
        $req['start'],
        $req['end'],
        $req['content'],
        $req['id'],
    );
    $db->query($sql);
} else if ($action == 'delete_todo') {
    $sql = sprintf(
        "DELETE FROM todo WHERE id='%s'",
        $req['id'],
    );
    $db->query($sql);
} else if ($action == 'viewlog') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM log INNER JOIN user USING(uid)"
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'search_users') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM c_user WHERE acc LIKE '%%%s%%' OR pwd LIKE '%%%s%%' OR name LIKE '%%%s%%' OR uid LIKE '%%%s%%' OR c_per LIKE '%%%s%%'",
        $req['search'],
        $req['search'],
        $req['search'],
        $req['search'],
        $req['search'],
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'get_users') {
    $rows = [];
    $sql = sprintf(
        "SELECT * FROM c_user"
    );
    $result = $db->query($sql);
    while ($row = $result->fetch_assoc()) {
        array_push($rows, $row);
    }
    echo json_encode($rows);
} else if ($action == 'insert_user') {
    $sql = sprintf(
        "INSERT INTO user (acc, pwd, name, per) VALUES ('%s', '%s', '%s', '%s')",
        $req['acc'],
        $req['pwd'],
        $req['name'],
        $req['per'],
    );
    $db->query($sql);
} else if ($action == 'update_user') {
    $sql = sprintf(
        "UPDATE user SET acc='%s', pwd='%s', name='%s', per='%s' WHERE uid='%s'",
        $req['acc'],
        $req['pwd'],
        $req['name'],
        $req['per'],
        $req['uid'],
    );
    $db->query($sql);
} else if ($action == 'delete_user') {
    $sql = sprintf(
        "DELETE FROM user WHERE uid='%s'",
        $req['uid'],
    );
    $db->query($sql);
}
