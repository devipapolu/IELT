<?php include("includes/header.php")?>
<div class="table_hedding">Add gallery folder</div>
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
                  <form action="controller/galfolder_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm"  onsubmit="return validation_content(this);">
                  <li style="color:#F00;"><? if($_SESSION['msg'] !=""){ echo $_SESSION['msg'];$_SESSION['msg']="";}?></li>
             
               
                   <li>
                   
                   
                  
                    <li>
               
                     <label>gallery folder name<span class="mdntry">*</span></label><label class="divd"> : </label>
                    <input type="text" name="foldername"  id="foldername" style="width:400px;"/>
                  </li>
             
                  
                  
             
                  <li style="clear:both">
                  </li>
                   <input type="hidden" name="status" value="y" />  	
                 
        		
                  <input type="image" src="images/submit.png" />
                    <input type="hidden" name="work" value="add_galleryfolder"/>
                    <a href="galleryfolder.php">
                        <img src="images/cancel_but.png" />
                        </a>
                    </form>
              </ul>
            
        </div>
   
<?php include("includes/footer.php")?>
<script>
function validation_content(frm)
{
	if(frm.foldername.value=="")
	{
		alert("Please enter folder name");
		frm.foldername.focus();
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



