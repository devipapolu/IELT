<?php
class content extends functions
{
	
	function add_activities($post)  // Add the user details to the database.
	{
		extract($post);
		  $desc = mysql_real_escape_string($_POST['description']);//nl2br($_POST['txtDesc']);
          $sql_add="INSERT INTO tbl_activities(`description`, `status`) VALUES ( '$desc', 'y')";
        $res=mysql_query($sql_add);
		if($res)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

     
	  function edit_activities($post)  // Edit and update user details in database.
	{
		extract($post);
		  $desc = mysql_real_escape_string($_POST['description']);//nl2br($_POST['txtDesc']);
         
	    $sql_edit = "UPDATE tbl_activities SET `description`='$desc'  WHERE `id` = '".$id."' ";  
		$result_edit  = mysql_query($sql_edit);
		if($result_edit)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	
	function deleteactivity($get)  // Delete category letter details from database.
	{
	$sql_delete = "DELETE FROM `tbl_activities` WHERE `id` =".$get['id']; 
		mysql_query($sql_delete);

		return true;
	}
	
	 function activitystatus($get)  // change the news letter status.
    	{
        if($get['status']=="y")
		{

            $_SESSION["msg"] = " Activity deactivated successfully.";

            $status = 'n';

        }

        else {

            $_SESSION["msg"] = "Activity activated successfully.";

            $status = 'y';

        }

           
	
        $sql_update = "update  tbl_activities set status = '$status' where id = $get[id]";

        mysql_query($sql_update);
	  	
             return true;
		}
		
		
		
	
}
?>