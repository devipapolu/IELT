<?php include("includes/config.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>IELT</title>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="css/login.css" rel="stylesheet" type="text/css" />
<script type="text/javascript">
function get_textbox(str){
	if(str=="sub_admin"){
		document.getElementById("email_box").style.display="block";
		document.getElementById("name_box").style.display="none";
	}else{
		document.getElementById("email_box").style.display="none";
		document.getElementById("name_box").style.display="block";
	}
}


function validate_forgotpwd(frm){
	
	if(frm.username.value==""){
		alert("Please Enter User Name");
		return false;
	}
	if(frm.email.value==""){
		alert("Please Enter Email Id");
		return false;
	}
	return true;
}

</script>
</head>
<body>
<div id="main_container">
  <div class="header_login">
    <div class="logo"><a href="#"><img src="images/logo.png" alt="" title="" border="0"/></a></div>
  </div>
  <div class="login_form">
    <h3>Forgot Password&nbsp; <span style="font-size:13px; font-weight:normal; color:#000;">
      <?php  
						   if($_SESSION["msg"]!="")
						   {
								echo $_SESSION["msg"];
								$_SESSION["msg"]="";
						   }
						?>
      </span> </h3>
    <a href="index.php" class="forgot_pass">Back To Login</a>
    <form name="login" action="controller/forgotpass_controller.php" method="post" onsubmit="return validate_forgotpwd(this);">
      <ul class="log">
      <li>&nbsp;</li>
      <li>&nbsp;</li>
        <li id="name_box">
          <label class="name">User Name:</label>
          <label class="input_icon">
            <input type="text"  class="text" name="username" id="username"/>
          </label>
        </li>
        <li id="email_box">
          <label class="name">Email:</label>
          <label class="input_icon">
            <input type="text" class="text" name="email" id="email"/>
          </label>
        </li>
      
      </ul>
      <dl class="submit">
        <input name="submit" type="image" id="submit" value="Enter" src="images/enter.png"/ style="margin-top:20px;">
        <input type="hidden" name="work" value="forgotpass">
      </dl>
    </form>
  </div>
  <div class="footer_login">
   
  </div>
</div>
</body>
</html>
