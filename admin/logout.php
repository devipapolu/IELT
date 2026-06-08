<?php
include("includes/config.php");
if($_SESSION['adminid']!='' && is_numeric($_SESSION['adminid']) && $_SESSION['loginsession']=="exists")
{	/*$sql_delete_temp = "delete from temp where session_id = ".$_SESSION['sessionId'];
	mysql_query($sql_delete_temp);*/
	
	session_destroy();
	//$_SESSION["msg"] = "Logged out successfully.";
	if(headers_sent()==false)
	{
		header("location: index.php");	
		

		die;
	}
	else
	{
		print "<script language='javascript'>location.href='index.php'</script>"; 
		die;
	}
}
?>
<center>Please wait logging out ...</center>
<META http-equiv="refresh" content="5;URL=index.php">