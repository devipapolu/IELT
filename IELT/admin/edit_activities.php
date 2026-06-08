<?php include("includes/header.php")?>
<div class="table_hedding">Edit Activities</div>

</div>
	<div class="pan_one">
    	<div class="table_continer">
        	<?php if($_SESSION['msg']!=""){ ?>
              <div class="valid_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
              </div>
            <?php }?>
            
<?php 
$sql="select * from tbl_activities where id=".$_REQUEST['id']."";
$res=mysql_query($sql) or die(mysql_error());
$row=mysql_fetch_assoc($res);
?>
          
            <ul class="add_form">
                   <form action="controller/activities_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm">
                      
                            
                      
                                       
                     
                      <li>
                        <label  for="father_name">Acitivity
                        </label>
                        <label class="divd">:</label>
                         <textarea name="description" id="description" style="width:600px; height:200px;"><?php echo $row['description']?></textarea>  <br/>
                        
                      </li>
                      
                      <li class="chaing_bu">
                          <input type="submit" name="submit" id="submit" value="Submit" />
                          <input type="hidden" name="work" value="edit_activities"/>
                           <input type="hidden" name="id" value="<?=$row['id']?>"/>
                          
                        <input class="butt"type="reset" value="Reset" />
                         <a href="activities.php"><input class="butt"type="button" value="Cancel" /></a>
                      </li>
                    </form>
                  </ul>
            
        </div>
<?php include("includes/footer.php")?>
