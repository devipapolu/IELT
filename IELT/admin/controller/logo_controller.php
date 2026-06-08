<?php
include_once("../includes/config.php");
include_once("../classes/logos.class.php");


if($_POST['work']=="edit_logo")
		{
    		$content = new content;
			$path="../../images/";
		    $image=$_FILES['image']['name'] ;	
			if($_FILES['image']['name']!=""){	
					if($_POST['old_img']!="")
						{
							//$delete=$fun->delete_file($_POST['old_banner'],$path);
							@unlink($path.$_POST['old_img']);
					    }
			 $imagename=rand(100,9999)."_".$_FILES['image']['name'];
	 		 $target_path=$path.$imagename;
	 		 move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
	 		//$banner_name=$fun->upload_file($image,$path);	
	     	}
			else
				{
					$banner_name=$_POST['old_img'];
				}
				
			if($_FILES['image']['name']=="")
				{
					$imagename=$_POST['old_img'];
				}
			$result=$content->edit_logo($_POST,$imagename);
				if($result!="")
					{
						$_SESSION["msg"]="Image Updated Successfully";
						if(headers_sent())
							{			
								print("<script  language='javascript'>location.href='../edit_logo&contentimages.php?id=".$_POST['id']."'</script>");
								die;
							}
						else
							{
								header("Location: ../logo&contentimages.php?id=".$_POST['id']."");
								die;
							}						
		  }
	
		else // If Problem in Adding Profile
			{
				$_SESSION["msg"]="Problem In Updating Image, Please Try Again";
				if(headers_sent())
					{			
						print("<script  language='javascript'>location.href='../edit_logo&contentimages.php?id=".$_POST['id']."'</script>");
						die;
					}
				else
					{
						header("Location: ../edit_logo&contentimages.php?id=".$_POST['id']."");
						die;
					}
	    }		
	
}


if($_GET['work']=="logostatus")
	{
		if($_GET['status']!="")
			{
 			  // Create an object.
  			  	 $content = new content;
   				 $result = $content->logostatus($_GET);
   				 $link=$_GET['page'];
     			 header("Location: ../logo&contentimages.php");
   				 die;
			}
	}
	 




?>