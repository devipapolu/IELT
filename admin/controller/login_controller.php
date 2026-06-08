<?php
include_once("../includes/config.php");
include_once("../classes/login.class.php");

if($_POST['work']=="login")
{
	$login = new login;
	$result = $login->check_login($_POST);

	if($result==0){
		header("Location: ../index.php");
		die;
	}
	elseif($result==1){
		$_SESSION["msg"] = "Password mismatch.";
		header("Location: ../login.php");
		die;
	}
	elseif($result==2){
		$_SESSION["msg"] = "Invalid ! username.";
		header("Location: ../login.php");
		die;
	}
}
?>