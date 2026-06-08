<?php include("includes/header.php")?>
<script>
function validateeditsetting(a)
{
//alert('ih');
//alert(a.category.value);
if(a.company_title.value=="")
{
alert('Companytitle should not be empty');
a.company_title.focus();
return false;
}
else if(a.default_email.value=="")
{

alert('Mail  should not be empty');
a.default_email.focus();
return false;
}
else if(a.cust.value=="")
{
alert("Customer Care Number should not be empty");
a.cust.focus();
return false;
}
else if(a.meta_title.value=="")
{
alert("Meta Title should not be empty");
a.meta_title.focus();
return false;
}
else if(a.meta_desc.value=="")
{
alert("MetaDescription should not be empty");
a.meta_desc.focus();
return false;
}
else if(a.meta_keywords.value=="")
{
alert("Meta Keywords should not be empty");
a.meta_keywords.focus();
return false;
}
return true;
}

</script>
<div class="table_hedding">Edit Settings</div>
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
				$_REQUEST['id']=1;
            	$sql="select * from tbl_setting";// where setting_id='".$_REQUEST['id']."'";
				//echo $sql;
				$res=mysql_query($sql);
				//$fl=mysql_fetch_row($res);
				//print_r($fl);exit;
				if(mysql_num_rows($res)>0)
				{
					$row=mysql_fetch_assoc($res);
					//print_r($row);
			
			?>
               
            <div class="border2">
           <ul class="add_form" style="margin-left:20px;">
                <form action="controller/setting_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm" onSubmit="return validateeditsetting(this);" >
                <li style="color:#F00;"><?php if($_SESSION['msg'] !=""){ echo $_SESSION['msg'];$_SESSION['msg']="";}?></li>                  
                
                
                   <li>
                    <label>Company Title<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" class="text" name="company_title" id="company_title" value="<?=$row['company_title']?>" />                     
                    
                  </li>
                  
                  <li>
                    <label>Default Email<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" class="text" name="default_email" id="default_email" value="<?=$row['default_email']?>" />                     
                    
                  </li>
                  <!-- <li>
                    <label>Mobile Number<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" class="text" name="mobile" id="mobile" value="<?=$row['mobile']?>" />                     
                    
                  </li>-->
           <!--        <li>
                    <label>Scrolling Update<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <textarea name="scrolling" id="scrolling"> <?=$row['scrolling_msg']?></textarea>                     
                    
                  </li>-->
                 
                   <li>
                    <label>Meta Title<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" class="text" name="meta_title" id="meta_title" value="<?=$row['meta_title']?>" />                     
                    
                  </li>
                   
                  <li>
                    <label> Description<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <textarea class="textarea" name="meta_desc" id="meta_desc" ><?=$row['meta_desc']?></textarea>                     
                    
                  </li> 
                  
                                  
                   <li>
                    <label> Meta Keywords<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <textarea class="textarea" name="meta_keywords" id="meta_keywords" ><?=$row['meta_keywords']?></textarea>                     
                    
                  </li>  
                          
                      <li class="chaing_bu" style="clear:both; width:280px;">
                    <input type="image"  src="images/submit.png" />
                    <input type="hidden" name="work" value="editsetting"/>
                    <input type="hidden" name="id" value="<?=$row['setting_id']?>" />
                    
                       
                         </li>
                    </form>
              </ul>
              <?php }?>
            </div>
        </div>
   
<?php include("includes/footer.php")?>

