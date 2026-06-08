<?php include("includes/header.php")?>
<div class="table_hedding">Add Certification details</div>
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
                  <form action="controller/certification_controller.php" method="post" enctype="multipart/form-data" name="fm" id="fm"  onsubmit="return formvalid();">
                  <li style="color:#F00;"><? if($_SESSION['msg'] !=""){ echo $_SESSION['msg'];$_SESSION['msg']="";}?></li>
             
               
                 <li>
                        <label  for="father_name">Image
                        </label>
                        <label class="divd">:</label>
                        <input type="file" class="drop5" name="image[]" id="image" /><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="title" id="title" ;/><br /> 
                        
                      </li>
                      
                      <li>
                        <label  for="father_name">father Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="father_name" id="father_name" ;/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> Course Name
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="course_name" id="course_name" ;/><br /> 
                        
                      </li>
                      
                      <li>
                        <label  for="father_name"> grade
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="grade" id="grade" ;/><br /> 
                        
                      </li>
                      
                         <li>
                        <label  for="father_name"> Registration Id
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="registration" id="registration" ;/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> date from
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="datefrom" id="datefrom" ;/><br /> 
                        
                      </li>
                      
                       <li>
                        <label  for="father_name"> date to
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="dateto" id="dateto" ;/><br /> 
                        
                      </li>
                      
                        <li>
                        <label  for="father_name"> months
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="months" id="months" ;/><br /> 
                        
                      </li>
                      <li>
                        <label  for="father_name"> details
                        </label>
                        <label class="divd">:</label>
                        <input type="text" class="drop5" name="details" id="details" ;/><br /> 
                        
                      </li>
                      
                      
                      
                      
                   
                
                      
                      
                 
             
                  <li style="clear:both">
                  </li>
                   <input type="hidden" name="status" value="y" />  	
                 
        		
                  <input type="image" src="images/submit.png" />
                    <input type="hidden" name="work" value="add_certification"/>
                    
                    </form>
              </ul>
            
        </div>
   
<?php include("includes/footer.php")?>
<script type="text/javascript">

function formvalid()
{
var regImage = /^.*\.(jpg|jpeg|gif|JPG|png|PNG)$/;  

if(document.fm.image.value=="")
	{
		alert("Please upload an image.\n")
		document.fm.image.focus();
		return false;
	}
	if(!regImage.test(document.fm.image.value))
	{
		alert("Only JPG, jpg, png, PNG and GIF format images are allowed.\n")
		document.fm.image.focus();
		return false;
	} 
	
	if(document.fm.title.value=="")
	{
		alert("Please enter the title.\n")
		document.fm.title.focus();
		return false;
	}
	
	if(document.fm.content.value=="")
	{
		alert("Please enter content.\n")
		document.fm.content.focus();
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



