<?php
require "main.php";
if($db->is_login()){
    $db->render_body($db);
}else{
    $where = '';
   if(isset($_SERVER['REQUEST_URI'])){
       $_SESSION['ref'] = domain.trim($_SERVER['REQUEST_URI'],'/');
   }
   if(isset($_GET['device_id'])){
       $where = '?device_id='.$_GET['device_id'];
   }
   $db->redirect(domain.'login.php'.$where);
}


