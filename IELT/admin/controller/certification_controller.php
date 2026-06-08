<?php
include_once("../includes/config.php");
include_once("../classes/certification.class.php");


if($_POST['work']=="add_certification")
		{
 			  $content = new content;
		      $uploadpath="../../images/";
			  foreach($_FILES['image']['name'] as $key=>$value )
			  { 
				if($_FILES['image']['name']!="")
					{
						if($_FILES['image']['name']) 
							{
								$image=rand(1000,9999)."_".$_FILES['image']['name'][$key];
								move_uploaded_file($_FILES['image']['tmp_name'][$key],$uploadpath.$image);
								$result=$content->add_certification($image);
							}	

					}
					
			  }
				 
	             if($result)
				 	{
						 	 $_SESSION["msg"] =  " Student Details added successfully.";
							if(headers_sent())
								{
									print("<script  language='javascript'>location.href='../add_certification.php'</script>");
									die;
								}
							else
							    {		
									header("Location: ../certification.php");
									die;
								}
					  die;
					}
					else 
					{
						$_SESSION["msg"] = "Error! Unable to add Student  details.";
						header("Location: ../add_certification.php");
						die;
					}	
	
}


if($_POST['work']=="edit_certification")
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
			$result=$content->edit_certification($_POST,$imagename);
				if($result!="")
					{
						$_SESSION["msg"]="Student details Updated Successfully";
						if(headers_sent())
							{			
								print("<script  language='javascript'>location.href='../edit_certification.php?id=".$_POST['id']."'</script>");
								die;
							}
						else
							{
								header("Location: ../certification.php?id=".$_POST['id']."");
								die;
							}						
		  }
	
		else // If Problem in Adding Profile
			{
				$_SESSION["msg"]="Problem In Updating Student details, Please Try Again";
				if(headers_sent())
					{			
						print("<script  language='javascript'>location.href='../edit_certification.php?id=".$_POST['id']."'</script>");
						die;
					}
				else
					{
						header("Location: ../edit_certification.php?id=".$_POST['id']."");
						die;
					}
	    }		
	
}


if($_GET['work']=="certificationstatus")
	{
		if($_GET['status']!="")
			{
 			  // Create an object.
  			  	 $content = new content;
   				 $result = $content->certificationstatus($_GET);
   				 $link=$_GET['page'];
     			 header("Location: ../certification.php");
   				 die;
			}
	}
	 
	 
	 
 if($_GET['work']=="deletecertification")
{
  	$content = new content;
	$pg=$_GET['page'];
	$id=$_GET['id'];
	
	$result = $content->deletecertification($_GET);
	$_SESSION["msg"] = "Student details deleted successfully.";
	$link=$_GET['page'];
	$url =  "../certification.php?page=".$link." ";
	header("Location: $url");
	die;
}




?>