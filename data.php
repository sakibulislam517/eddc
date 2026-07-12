<?php
require "main.php";
if (isset($_GET['t'])) {
	if(method_exists($db, $_GET['t'])){
		[$db, $_GET['t']]();
		if (isset($_GET['h'])) {
			
		}else{
			$db->redirect($db->refpg());
		}
	}else{
		$db->redirect($db->refpg());
	}
} 

