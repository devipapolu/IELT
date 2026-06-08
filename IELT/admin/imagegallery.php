<?php include("includes/header.php")?>

<div class="table_hedding">Images</div>
<div class="table_add"><a href="add_gallery.php"><img src="images/add_table.png" /></a></div>

</div>





	<div class="pan_one">
     
    <div class="table_continer">
    
     <?php
        $d= mysql_query("SELECT * FROM gallery where Id=".$_GET['gal']);
	  	$fetchd=mysql_fetch_array($d);
		echo "<h2>Gallery Folder Name:&nbsp;&nbsp;&nbsp;".$fetchd['Title']."</h2><div style=' margin-bottom:10px;'></div>";
		 $gal=mysql_query("select * from photos where GalleryId=".$_GET['gal']);
   while($galleryfetch=mysql_fetch_assoc($gal)){
	   
   echo "<div style='width:180px; height:150px; float:left; border:1px solid #e68801; padding:6px; margin-left:10px; margin-top:10px;'>
<img src='../images/gallery/".$galleryfetch['Path']."' style='width:150px; height:120px; margin-left:10px;  margin-bottom:10px; border:2px solid #666;' />   <a href='controller/gallery_controller.php?work=imagedeletion&amp;id=".$galleryfetch['Id']."'><h5 style='float:right; margin-right:30px; color:red;' > Delete</h5></a>	 </div>";
   }		
					
	
				?>
   
    </div>
   
  

<?php include("includes/footer.php")?>


<script type="text/javascript">

  function ConfirmDelete()
{
  var x = confirm("Are you sure you want to delete?");
  if (x)
      return true;
  else
    return false;
}
     

</script>