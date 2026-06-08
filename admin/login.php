<?php include("includes/config.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon" />
<title>Microsoftech-Admin Panel</title>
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


function validate_login_admin(frm){
	
	if(frm.admin_type.value==""){
		alert("Please Choose Admin-Type");
		return false;
	}
	return true;
}

</script>
</head>
<body>
<div id="main_container">
  <div class="header_login">
    <div class="logo"><a href="#"><img src="images/logo.png" alt="" title="" border="0" /></a></div>
  </div>
  <div class="login_form">
    <h3 style="color:#000;">Admin Panel Login &nbsp; <span style="font-size:13px; font-weight:normal; color:#f00;">
      <?php  
						   if($_SESSION["msg"]!="")
						   {
								echo $_SESSION["msg"];
								$_SESSION["msg"]="";
						   }
						?>
      </span> </h3>
    <a href="forgotpass.php" class="forgot_pass">Forgot password</a>
    <form name="login" action="controller/login_controller.php" method="post" onsubmit="return validate_login_admin(this);" >
      <ul class="log">
      <li>&nbsp;</li>
      <li>&nbsp;</li>
        <li id="name_box">
          <label class="name">User Name:</label>
          <label class="input_icon">
            <input type="text"  class="text" name="username" id="username"  />
          </label>
        </li>
        <li id="email_box" style="display:none;">
          <label class="name">Email:</label>
          <label class="input_icon">
            <input type="text" class="text" name="email" id="email" />
          </label>
        </li>
        <li>
          <label class="name">Password:</label>
          <label class="input_icon">
            <input type="password" class="text" name="password" id="password"/>
          </label>
        </li>
      </ul>
      <dl class="submit">
      <br/>
      
        <input name="submit" type="submit" id="submit" value="LOGIN" class="submit_btn"/>
        <input type="hidden" name="work" value="login">
      </dl>
    </form>
  </div>
  <div class="footer_login">
    
  </div>
</div>
</body>
</html>
