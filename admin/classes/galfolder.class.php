<?php
class content extends functions
{
	
	function add_galleryfolder($post)  // Add the user details to the database.
	{
		extract($post);
		  $desc = mysql_real_escape_string($_POST['foldername']);//nl2br($_POST['txtDesc']);
          $sql_add="INSERT INTO tbl_galleryfolder(id,`foldername`, `status`) VALUES (null,'$desc','y')";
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

     
	  function edit_galleryfolder($post)  // Edit and update user details in database.
	{
		extract($post);
		  $desc = mysql_real_escape_string($_POST['foldername']);//nl2br($_POST['txtDesc']);
         
	    $sql_edit = "UPDATE tbl_galleryfolder SET `foldername`='$desc'  WHERE `id` = '".$id."' ";  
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
	
	function deletegalleryfolder($get)  // Delete category letter details from database.
	{
	$sql_delete = "DELETE FROM `tbl_galleryfolder` WHERE `id` =".$get['id'];
		mysql_query($sql_delete);

		return true;
	}
	
	 function galleryfolderstatus($get)  // change the news letter status.
    	{
        if($get['status']=="y")
		{

            $_SESSION["msg"] = " gallery folder deactivated successfully.";

            $status = 'n';

        }

        else {

            $_SESSION["msg"] = "gallery folder activated successfully.";

            $status = 'y';

        }

           
	
        $sql_update = "update  tbl_galleryfolder set status = '$status' where id = $get[id]";

        mysql_query($sql_update);
	  	
             return true;
		}
		
		
		
	
}
?>