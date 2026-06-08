<?php include("includes/header.php")?>
<div class="table_hedding">Add Activities</div>
<script type="text/javascript" src="js/calendarDateInput.js"></script>
</div>
     	<div class="pan_one">    

   
    	   <div class="table_continer">
        	 <?php if($_SESSION['msg']!=""){ ?>
               <div class="valid_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
               </div>
             <?php }?>
             	
               
            
                  <ul class="add_form" style="margin-left:20px;">
                  <form action="controller/activities_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm"  onsubmit="return validation_content(this);">
                  <li style="color:#F00;"><? if($_SESSION['msg'] !=""){ echo $_SESSION['msg'];$_SESSION['msg']="";}?></li>
             
               
                   <li>
                   
                   
                  
                    <li>
               
                     <label>Activity<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <textarea name="description"  id="description" style="width:600px; height:200px;"></textarea>      
                  </li>
             
                  
                  
             
                  <li style="clear:both">
                  </li>
                   <input type="hidden" name="status" value="y" />  	
                 
        		
                  <input type="image" src="images/submit.png" />
                    <input type="hidden" name="work" value="add_activities"/>
                    <a href="activities.php">
                        <img src="images/cancel_but.png" />
                        </a>
                    </form>
              </ul>
            
        </div>
   
<?php include("includes/footer.php")?>
<script>
function validation_content(frm)
{
	if(frm.menu_id.value=="")
	{
		alert("Please select  the menu");
		frm.menu_id.focus();
		return false;
	}
	if(frm.title.value=="")
	{
		alert("Please enter the title");
		frm.title.focus();
		return false;
	}
	
	
}
//ajax code to get sub menu list

function loadimagediv(val)
{
	var val;
	var divname=document.getElementById('imagediv');
	if(val==3)
	{
		divname.style.display='block';
	}
	else
	{
		divname.style.display='none';
	}
}
</script>



