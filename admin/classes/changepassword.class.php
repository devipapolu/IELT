<?php
class changepassword extends functions
{

	function change($post)
	{   
		$sql_select = "select * from tbl_admin where password = '".$post['old']."' and admin_id='".$_SESSION['adminid']."'";
		$result_select  = mysql_query($sql_select);
		$num_select = mysql_num_rows($result_select);
		if($num_select)
		{
			$update = "update tbl_admin set password = '".$post['newpass']."' where admin_id = ".$_SESSION['adminid']." and password = '".$post['old']."'";
			mysql_query($update);
			
			 $sql_pass="select username,password from tbl_admin where admin_id = '".$_SESSION['adminid']."'";
			$sql_pass1=mysql_query($sql_pass);
			$new=mysql_fetch_assoc($sql_pass1);
			 $newpass=$new['password'];
			 $usrname=$new['username'];
			
		   //mail function here
			//$this->forgotpass_mail($usrname,$newpass);
			//$_SESSION["msg"] = "Password reset successfully. Please check your mail for new login details.";
			 return 1;
			  //successfully logged in
		}
		else
		{
			return 0; // password mismatch
		}
	}
	
	function general($post)
	{
		$sql_edit = "update settings set `web_title`='".$post['web_title']."',`web_email`='".$post['web_email']."'";
		$result_edit  = mysql_query($sql_edit);
		return true;
    }
}
?>