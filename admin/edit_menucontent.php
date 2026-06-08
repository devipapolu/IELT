<?php include("includes/header.php")?>
<div class="table_hedding">Edit Menu Content</div>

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
$sql="select * from tbl_content where id=".$_REQUEST['id']."";
$res=mysql_query($sql) or die(mysql_error());
$row=mysql_fetch_assoc($res);
?>
          
            <ul class="add_form">
                   <form action="controller/menucontent_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm">
                      
                      
                       <li>
               
                     <label>Menu Title<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" name="menu_title"  id="menu_title" value="<?php echo $row['menu_title']?>"  />
                      </li>
                      
                                           
                      
                                       
                     
                      <li>
                        <label  for="father_name">Description
                        </label>
                        <label class="divd">:</label>
                         <textarea name="description" id="description"  class="myBasicEditor"><?php echo $row['description']?></textarea>  <br/>
                        
                      </li>
                      
                      <li class="chaing_bu">
                          <input type="submit" name="submit" id="submit" value="Submit" />
                          <input type="hidden" name="work" value="edit_menucontent"/>
                           <input type="hidden" name="id" value="<?=$row['id']?>"/>
                          
                        <input class="butt"type="reset" value="Reset" />
                         <a href="menucontent.php"><input class="butt"type="button" value="Cancel" /></a>
                      </li>
                    </form>
                  </ul>
            
        </div>
<?php include("../../Nagamma1/admin/includes/footer.php")?>
