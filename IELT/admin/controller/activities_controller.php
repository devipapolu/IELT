<?php
include_once("../includes/config.php");
include_once("../classes/activities.class.php");

if($_POST['work']=="add_activities")
{
  
	// Create an object.
	      $content = new content;
		         $result=$content->add_activities($_POST);
	             if($result)
				 	{
					 
				     $_SESSION["msg"] =  "Activities added successfully.";
						if(headers_sent())
						{
							print("<script  language='javascript'>location.href='../add_activities.php'</script>");
							die;
						}
						else
						 {		
							header("Location: ../activities.php");
							die;
						}
						die;
					}
					else 
					{
						$_SESSION["msg"] = "Error! Unable to add the Activities.";
						header("Location: ../add_activities.php");
						die;
					}	
	
}

 if($_POST['work']=="edit_activities")
{
    // Create an object.
	$content = new content;

		
	$result = $content->edit_activities($_POST); 
	if($result){
		$_SESSION["msg"] =  "Activities updated successfully.";
		if(headers_sent()){
			print("<script  language='javascript'>location.href='../activities.php'</script>");
			die;
		}
		else {
		$_SESSION["msg"] =  "Activities updated successfully.";
			header("Location: ../Activities.php");
			die;
		}
		die;
	}
	else {
		$_SESSION["msg"] = "Error! unable to update Activities .";
		header("Location: ../edit_activities.php?id=$id");
		die;
	}		
}

if($_GET['work']=="deleteactivity")
{
  	$content = new content;
	$pg=$_GET['page'];
	$id=$_GET['id'];
	
	$result = $content->deleteactivity($_GET);
	$_SESSION["msg"] = "Activity deleted successfully.";
	$link=$_GET['page'];
	$url =  "../activities.php?page=".$link." ";
	header("Location: $url");
	die;
}


if($_GET['work']=="activitystatus")
{
if($_GET['status']!="")
{
   // Create an object.
    $content = new content;
    $result = $content->activitystatus($_GET);
    $link=$_GET['page'];
    header("Location: ../activities.php");
    die;
}
}



?>