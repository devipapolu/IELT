<?php
include_once("../includes/config.php");
include_once("../classes/galfolder.class.php");

if($_POST['work']=="add_galleryfolder")
{
  
	// Create an object.
	      $content = new content;
		         $result=$content->add_galleryfolder($_POST);
	             if($result)
				 	{
					 
				     $_SESSION["msg"] =  "gallery folder created successfully.";
						if(headers_sent())
						{
							print("<script  language='javascript'>location.href='../add_galleryfolder.php'</script>");
							die;
						}
						else
						 {		
							header("Location: ../galleryfolder.php");
							die;
						}
						die;
					}
					else 
					{
						$_SESSION["msg"] = "Error! Unable to create gallery folder.";
						header("Location: ../add_galleryfolder.php");
						die;
					}	
	
}

 if($_POST['work']=="edit_galleryfolder")
{
    // Create an object.
	$content = new content;

		
	$result = $content->edit_galleryfolder($_POST); 
	if($result){
		$_SESSION["msg"] =  "gallery folder updated successfully.";
		if(headers_sent()){
			print("<script  language='javascript'>location.href='../galleryfolder.php'</script>");
			die;
		}
		else {
		$_SESSION["msg"] =  "gallery folder updated successfully.";
			header("Location: ../galleryfolder.php");
			die;
		}
		die;
	}
	else {
		$_SESSION["msg"] = "Error! unable to update gallery folder .";
		header("Location: ../edit_galleryfolder.php?id=$id");
		die;
	}		
}

if($_GET['work']=="deletegalleryfolder")
{
  	$content = new content;
	$pg=$_GET['page'];
	$id=$_GET['id'];
	
	$result = $content->deletegalleryfolder($_GET);
	$_SESSION["msg"] = "gallery folder deleted successfully.";
	$link=$_GET['page'];
	$url =  "../galleryfolder.php?page=".$link." ";
	header("Location: $url");
	die;
}


if($_GET['work']=="galleryfolderstatus")
{
if($_GET['status']!="")
{
   // Create an object.
    $content = new content;
    $result = $content->galleryfolderstatus($_GET);
    $link=$_GET['page'];
    header("Location: ../galleryfolder.php");
    die;
}
}



?>