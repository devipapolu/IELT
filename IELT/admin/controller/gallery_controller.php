<?php
include_once("../includes/config.php");
include_once("../classes/gallery.class.php");


if($_POST['work']=="GalleryPics")
{
		$content = new content;
		$url="../imagefolder.php";
		$Title=$_POST['Title'];
		$Description = mysql_real_escape_string($_POST['Description']);
		$folderid=$_POST['folderid'];
		$uploadpath="../../images/gallery/";
		$result = $content->AddGallery($Title,$Description,$folderid);	
		if($result)
			{	
				foreach($_FILES['Photos']['name'] as $key=>$value )
					{
						if($_FILES['Photos']['name']!="")
								{
									if($_FILES['Photos']['name']) 
										{
											$Photos=rand(1000,9999)."_".$_FILES['Photos']['name'][$key];
											move_uploaded_file($_FILES['Photos']['tmp_name'][$key],$uploadpath.$Photos);
											$res = $content->AddGalleryPhotos($Photos);				
										}	
				
							    }
					}
					if($result)
				 	{
						 	 $_SESSION["msg"] =  " Images Updated  successfully.";
							if(headers_sent())
								{
									print("<script  language='javascript'>location.href='../uploadmoreimages'</script>");
									die;
								}
							else
							    {		
									header("Location: ../imagefolder.php");
									die;
								}
					  die;
					}
					else 
					{
						$_SESSION["msg"] = "Error! Unable to add Images.";
						header("Location: ../uploadmoreimages.php");
						die;
					}	
			}
				print("<script language='javascript'>location.href = '$url'</script>");
}	


if($_POST['work']=="updategallery")
{
	$content = new content;
	$url="../imagefolder.php";
	
	$uploadpath="../../images/gallery/";
	
	
		foreach($_FILES['UpdatePhotos']['name'] as $key=>$value )
		{
			if($_FILES['UpdatePhotos']['name']!="")
			{
				if($_FILES['UpdatePhotos']['name']) 
				{
					$Photos=rand(1000,9999)."_".$_FILES['UpdatePhotos']['name'][$key];
					move_uploaded_file($_FILES['UpdatePhotos']['tmp_name'][$key],$uploadpath.$Photos);
					$res = $content->UpdateGallery($Photos,$id);				
				}	
				
			}
		}
	
	print("<script language='javascript'>location.href = '$url'</script>");
}



if($_GET['work']=="gallerystatus")
		{
			if($_GET['status']!="")
				{
   // Create an object.
  				  $content = new content;
  				  $result = $content->gallerystatus($_GET);
  				  $link=$_GET['page'];
   				  header("Location: ../imagefolder.php");
  				  die;
				}
		}


if($_GET['work']=="deletion")
{
  		$content = new content;
		$pg=$_GET['page'];
		$id=$_GET['id'];
		$result = $content->deletion($_GET);
		$_SESSION["msg"] = "Image folder deleted successfully.";
		$link=$_GET['page'];
		$url =  "../imagefolder.php?page=".$link." ";
   		header("Location: $url");
		die;
}


if($_GET['work']=="imagedeletion")
{
  		$content = new content;
		$pg=$_GET['page'];
		$id=$_GET['id'];
		$result = $content->imagedeletion($_GET);
		$_SESSION["msg"] = "Image  deleted successfully.";
		$link=$_GET['page'];
		$url =  "../imagefolder.php?page=".$link." ";
   		header("Location: $url");
		die;
}


if($_GET['work']=="multipleimagesdelete")
{
  		$content = new content;
		$pg=$_GET['page'];
		$id=$_GET['id'];
		$dele_id=$_GET['checkbox[]'];
		$result = $content->multipleimagesdelete($_GET,$dele_id);
		$_SESSION["msg"] = " Selected Images  deleted successfully.";
		$link=$_GET['page'];
		$url =  "../imagefolder.php?page=".$link." ";
   		header("Location: $url");
		die;
}



?>