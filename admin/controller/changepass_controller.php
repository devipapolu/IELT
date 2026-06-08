<?php
include_once("../includes/config.php");
include_once("../classes/changepassword.class.php");

if($_POST['work']=="changepassword")
{
	$pass = new changepassword;
	$result = $pass->change($_POST);
	
	if($result==0)
		$_SESSION["msg"] = "Wrong old password.";
	else
		$_SESSION["msg"] = "Password changed successfully.";
	header("Location: ../change_password.php");
	die;
}
if($_POST['work']=="editgeneral")
{

	$pass = new changepassword;
	$result = $pass->general($_POST);
	
	if($result==0)
		$_SESSION["msg"] = "Error.";
	else
		$_SESSION["msg"] = "General settings saved.";
	header("Location: ../general.php");
	die;
}
?>