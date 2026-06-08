<?php
class content extends functions
{
	
	function AddGallery($Title,$Description,$folderid)
	    {  
		$sql = "INSERT INTO `gallery` (`Title`, `Description`, `galleryfolderid`, `Status`) VALUES ('$Title','$Description','$folderid','y')";
		$res=mysql_query($sql);
		if($res)
		{
			return true;
		}
		else
		{
			return false;
		}
	    }
		
	    function AddGalleryPhotos($Photos)
	{  
		$GId="select max(id) as 'id' from gallery";
		$resgetid=mysql_query($GId);
		$GalId="";
		while($row=mysql_fetch_assoc($resgetid)){
			$GalId=$row['id'];
		}
		$sql = "INSERT INTO `photos` (`GalleryId`, `Path`,`Status`) VALUES ('$GalId','$Photos','t')";
		$res=mysql_query($sql);
		if($res)
		{
			return true;
		}
		else
		{
			return false;
		}
	
	}
	
	
	function deletion($get)  // Delete category letter details from database.
	{
       $sql1=mysql_query("SELECT * from photos where GalleryId=".$get['id']);
	   $sql_delete = "DELETE FROM `gallery` WHERE `id` =".$get['id']; 
	   $sql="DELETE from photos WHERE GalleryId=".$get['id']."";
	 
	    $res=mysql_query($sql) or die(mysql_error());
		 
		     while($image=mysql_fetch_assoc($sql1)){
			 unlink("../../images/gallery/".$image['Path'].""); 
	         }
	   
		$res=mysql_query($sql) or die(mysql_error());
	
		mysql_query($sql_delete);

		return true;
	}
	
	function imagedeletion($get)  // Delete category letter details from database.
	{
		
		
      $sql1=mysql_query("SELECT * from photos where Id=".$get['id']);
	    $sql="DELETE from photos WHERE Id=".$get['id']."";
	   
	
	 
	     $res=mysql_query($sql) or die(mysql_error());
		 
		     while($image=mysql_fetch_assoc($sql1)){
			  unlink("../../images/gallery/".$image['Path'].""); 
	      }
		  
		  
		  
		   
	}
	
	
	
	function multipleimagesdelete($get,$dele_id)  // Delete category letter details from database.
	{
		
		
        for($i=0;$i<$count;$i++){
        $del_id = $dele_id[$i];
       $sql1=mysql_query("SELECT * from photos where Id=".$del_id);
	   $sql="DELETE from photos WHERE Id=".$del_id."";
        $res=mysql_query($sql) or die(mysql_error());
              while($image=mysql_fetch_assoc($sql1)){
			  unlink("../../images/gallery/".$image['Path'].""); 
	      }
      
	
		}
		  
		  
		   
	}
	
	
	function UpdateGallery($Photos,$id)
	{  
		 /*?>$GId="select max(Id) as 'Id' from gallery";
		$resgetid=mysql_query($GId);
		$GalId="";
		while($row=mysql_fetch_assoc($resgetid)){
			$GalId=$row['Id'];
		}<?php */
		$id=$_POST['galid'];
		echo $id;
		$sql = "INSERT INTO `photos` (`GalleryId`, `Path`,`Status`) VALUES ('$id','$Photos','t')";
		$res=mysql_query($sql);
		if($res)
		{
			return true;
		}
		else
		{
			return false;
		}
	
	}
	
	
	function gallerystatus($get)  // change the news letter status.
    	{
        if($get['status']=="y")
		{

            $_SESSION["msg"] = " Images deactivated Successfully.";

            $status = 'n';

        }

        else {

            $_SESSION["msg"] = "Images activated Successfully.";

            $status = 'y';

        }

           
	
        $sql_update = "update  gallery set Status = '$status' where id = $get[id]";

        mysql_query($sql_update);
	  	
             return true;
		}
		
}

?>