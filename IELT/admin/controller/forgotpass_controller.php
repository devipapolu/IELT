<?php
include_once("../includes/config.php");
include_once("../classes/forgotpass.class.php");
//print_r($_POST); die;

if($_POST['work']=="forgotpass")
{
        // Create an object.
    	$forgot = new forgotpass;
		$rr=$forgot->forgotpassword($_POST);
		//header("Location: ../forgotpass.php");
		header("Location: ../forgotpass.php");
		print("<script language='javascript'>location.href='../forgotpass.php'</script>");
	    die;
}

?>