<?php
include_once("../includes/config.php");
class login extends functions
{
	function check_login($post)
	{
		$sql_select = "select * from tbl_admin where username = '".$post['username']."' and status='1'";
		$result_select  = mysql_query($sql_select);
		$num_select = mysql_num_rows($result_select);
		if($num_select){
			$row =  mysql_fetch_array($result_select);
			if($row['password']==$post['password']){
				$_SESSION['adminid'] = $row['admin_id'] ;
				$_SESSION['loginsession'] = "exists";
				return 0; //successfully logged in
			}
			else{
				return 1; // password mismatch
			}
		}
		else{
			return 2; // user does not exists
		}
	}
}
?>