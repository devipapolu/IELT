<?php
class forgotpass extends functions
{
	function forgotpassword($post)   //For forgot password.
	{
		//$em=$post['email']
		$newpass = $this->generatePassword(6);
		 $sql_select = "select * from tbl_admin where username= '".$post['username']."' and email_id='".$post['email']."'"; 
		$result_select = mysql_query($sql_select);
		$numrows = mysql_num_rows($result_select);
		
		if($numrows!=0)
		{
			$sql_edit = "update tbl_admin set `password`='".($newpass)."' where username = '".$post['username']."' and email_id='".$post['email']."'";
			$result_edit  = mysql_query($sql_edit);
			$this->forgotpass_mail($post['username'],$newpass,$post['email']);
			$_SESSION["msg"] = "Password reset successfully. Please check your mail for new login details.";
		}
		else
		{
			$_SESSION["msg"] = "Invalid ! username. Please enter the correct one.";
			//return $sql_select;
		return $newpass;
		}
	}
	
	
	function forgotpass_mail($username,$pass,$email)  // send the userid and passsword to the admin.z
	{
	  
		$fromname = "IELT - Support";
		$fromemail = "info@ielt.in";
		$toname = "IELT - Admin";
		
		//$bcc = "pavankanth@brihaspathi.com";
		$subject = "Microsoft Tech- Forgot Password Request";
		
		$message = "Dear Administrator,<br><br>
		
	Your password has been reset successfully. Here are your new login details:<br><br>
	
Username : ".$username."<br>
Password : ".$pass."

<br><br>
Regards,<br><br>
IELT- Support
";
 $headers  = "X-Priority: 1\r\n";
		 $headers .= "From: ".$fromname." <".$fromemail.">\r\n";
		 $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
		 $headers .= "Reply-To: ".$fromname." <".$fromemail.">\r\n";
		 $headers .= "X-Mailer: Linux Server";
$mail = @mail($email,$subject,$message,$headers);
		$this->send_mail($fromname, $fromemail, $toname, $email,$bcc, $subject, $message);
	}
}
?>