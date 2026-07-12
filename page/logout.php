<?php
if($db->is_apps()){
    $db->qedit('admin',['login_status'=>0],'id',$db->uid());
}
setcookie("auth_user", "", time() - 3600, "/");
session_destroy();
if(isset($_SESSION['user_id'])){
    unset($_SESSION['user_id']);
    $db->redirect('login.php');
}
?>