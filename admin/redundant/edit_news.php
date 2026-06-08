<?php include("includes/header.php")?>
<div class="table_hedding">Edit News</div>

</div>
	<div class="pan_one">    

   
    	<div class="table_continer">
        	<?php if($_SESSION['msg']!=""){ ?>
              <div class="error_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
              </div>
            <?php }?>
            <?
            	$sql="select * from tbl_testmonial where news_id ='".$_REQUEST['id']."'";
				$res=mysql_query($sql);
				if(mysql_num_rows($res)>0)
				{
				$row=mysql_fetch_assoc($res);
			?>
               
            
           <ul class="add_form" style="margin-left:20px;">
                <form action="controller/news_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm"  onsubmit="return validation_content(this);">
                  <li style="color:#F00;"><? if($_SESSION['msg'] !=""){ echo $_SESSION['msg'];$_SESSION['msg']="";}?></li>
             
                   
                   <li>
                    <label>Title<span class="mdntry">*</span></label><label class="divd"> : </label>
          
                    <textarea cols="2" rows="2" name="title" id="title" style="width:250px; height:50px;"><?=$row['title']?></textarea>
                 
                  </li>
             
                   
                  
             
                 
                  <li>
                     <label>Answer<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <textarea name="description" id="description"  class="myBasicEditor"><?=$row['description']?></textarea>      
                  </li>
                      <li>
<label for="father_name" >Publish Date</label>
<label class="divd">:</label>
<input class="text2" type="text" name="dob" id="dob" readonly="readonly"  value="<?=$row['date']?>" />
<div id="bdayverfification" ></div>

</li>    
                 
        			<li class="chaing_bu" style="clear:both; width:280px;">
                    <input type="submit" name="submit" id="submit" value="Submit" />
                    <input type="hidden" name="work" value="editnews"/>
                    <input type="hidden" name="id" value="<?=$row['news_id']?>">
                    <input type="hidden" name="page" value="<?=$_GET['page']?>" />
                    <a href="mng_faq.php">
                        <input class="butt"type="button" value="Cancel" />
                        </a> </li>
                    </form>
              </ul>
              <? }?>
            
        </div>
   
<?php include("includes/footer.php")?>
<script>
function validation_content(frm)
{
	if(frm.title.value=="")
	{
		alert("Title Should Not Be Empty");
		frm.title.focus();
		return false;
	}
	
	
		
	return true;
}
</script>
<script type="text/javascript" src="scripts/jquery.js" ></script>
<link href="scripts/datepicker.css" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="scripts/ui.datepicker.js"></script>

<script>
$(document).ready(
function()
{
init();
});
function init()
{
//datetimepicker
$.datepicker.setDefaults({dateFormat: "yy-mm-dd",showOn: 'both', buttonImageOnly: true,
buttonImage: 'scripts/cal.gif', buttonText: 'Calendar', yearRange: '-100:+100'});
$('#dob').datepicker();

$('#dob').focus(function(){$('#bdayverfification').html('')});
}
</script>