<?php
include('../lib/Session.php');
include('../lib/Connection.php');
$session = new Session();
$act = isset($_GET['act']) ? strtolower($_GET['act']) : '';

if($act == 'login'){
    $query = $db->prepare('select * from m_user where username = ?');
    $query->bind_param('s', $_POST['username']);
    $query->execute();
    $data = $query->get_result()->fetch_assoc();

    if($data && password_verify($_POST['password'], $data['password'])){
        $session->set('is_login', true);
        $session->set('username', $data['username']);
        $session->set('name', $data['nama']);
        $session->set('level', $data['level']);
        $session->commit();
        header('Location: ../index.php');
    }else{
        $session->setFlash('status', false);
        $session->setFlash('message', 'Username dan password salah.');
        $session->commit();
        header('Location: ../login.php');
    }
}else if($act == 'logout'){
    $session->deleteAll();
    header('Location: ../login.php');
}
