<?php include("includes/header.php")?>
<div class="table_hedding">Edit Certificate</div>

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
$sql="select * from tbl_certificate where id=".$_REQUEST['id']."";
$res=mysql_query($sql) or die(mysql_error());
$row=mysql_fetch_assoc($res);
?>
          
            <ul class="add_form">
                   <form action="controller/certification_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm">
                
                 <li>
                        <label  for="father_name">Image
                        </label>
                        <label class="divd">:</label>
                        <img src="../images/<?=$row['image']?>" width="100" height="100" />
                        
                   </li>
                   
                  
                        <li>
                        <label  for="father_name">Image
                        </label>
                        <label class="divd">:</label>
                        <input type="file" class="drop5" name="image" id="image" value="<?=$row['image']?>";/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="title" id="title" value="<?=$row['name']?>" ;/><br /> 
                        
                      </li>
                      
                      <li>
                        <label  for="father_name">father Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="father_name" id="father_name" value="<?=$row['father_name']?>" ;/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> Course Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="course_name" id="course_name" value="<?=$row['course_name']?>" /><br /> 
                        
                      </li>
                      
                      <li>
                        <label  for="father_name"> grade
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="grade" id="grade" value="<?=$row['grade']?>"/><br /> 
                        
                      </li>
                      
                         <li>
                        <label  for="father_name"> Registration Id
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="registration" id="registration" value="<?=$row['registration']?>" /><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> date from
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="datefrom" id="datefrom" value="<?=$row['date_from']?>"/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> date to
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="dateto" id="dateto" value="<?=$row['date_to']?>" /><br /> 
                        
                      </li>
                      
                        <li>
                        <label  for="father_name"> months
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="months" id="months" value="<?=$row['months']?>" ;/><br /> 
                        
                      </li>
                      <li>
                        <label  for="father_name"> Details
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="details" id="details" value= "<?=$row['details']?>" ;/><br /> 
                        
                      </li>
                      
                      
                      
                     
                      
                      <li class="chaing_bu">
                          <input type="submit" name="submit" id="submit" value="Submit" />
                          <input type="hidden" name="work" value="edit_certification"/>
                           <input type="hidden" name="old_img" value="<?=$row['image']?>"/>
                           <input type="hidden" name="id" value="<?=$row['id']?>"/>
                        <input class="butt"type="reset" value="Reset" />
                         <a href="certification.php"><input class="butt"type="button" value="Cancel" /></a>
                      </li>
                    </form>
                  </ul>
            
        </div>
<?php include("includes/footer.php")?>
