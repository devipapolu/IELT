<?php include("includes/header.php")?>
<script language="javascript">
function valid_change_pwd(f)
{
	if(f.old.value=="")
	{
		alert("Enter Your Old Password");
		f.old.focus();
		return false;
	}
	if(f.newpass.value=="")
	{
		alert("Enter New Password");
		f.newpass.focus();
		return false;
	}
	if(f.confirmpass.value=="")
	{
		alert("Confirm The Password");
		f.confirmpass.focus();
		return false;
	}
	if(f.newpass.value!=f.confirmpass.value)
	{
		alert("Confirm Password Should Be Same");
		f.confirmpass.focus();
		return false;
	}
	return true;
}
</script>
<div class="table_hedding">Change Password</div>

</div>
	<div class="pan_one">
    	<div class="table_continer">
        	<?php if($_SESSION['msg']!=""){ ?>
              <div class="valid_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
              </div>
            <?php }?>
            
            
            <ul class="ch_form">
                    <form name="frm" id="frm" action="controller/changepass_controller.php" method="post" onSubmit="return valid_change_pwd(this);" >
                      <li>
                        <label>Current Password :</label>
                        <input class="text" type="password" id="old" name="old" />
                      </li>
                      <li>
                        <label>New Password:</label>
                        <input class="text" type="password" id="newpass" name="newpass"/>
                      </li>
                      
                      <li>
                        <label>Confirm New Password:</label>
                        <input class="text" type="password" id="confirmpass" name="confirmpass"/>
                      </li>
                      <li class="chaing_bu">
                           <input class="butt"type="submit" name="submit" id="submit" value="Submit" />
                        <a href="dashboard.php"><input class="butt"type="button" value="Cancel" /></a>
                        <input type="hidden" name="work" value="changepassword"/>
                      </li>
                    </form>
                  </ul>
            
            
        </div>
<?php include("includes/footer.php")?>
