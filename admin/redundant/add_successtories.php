<?php include("includes/header.php");?>
<script type="text/ecmascript" src="js/validations.js"></script>
<script>

function photocheck(photo)
{
	var ph=photo.value;
	var ext=ph.substring(ph.lastIndexOf('.')+1);
	if(ext=='jpeg' || ext=='JPEG' || ext=='jpg' || ext=='JPG' || ext=='png' || ext=='PNG' || ext=='gif' || ext=='GIF')
	{
		return true;
	}
	else
	{
		return false;
	}
}


function successtories_validation(frm)
{
	if(frm.name.value=="")
	{
		document.getElementById("name_valid").innerHTML="<span class='warring_bg'>Please Enter  Name</span>";	
		frm.name.focus();
		return false;
	}
	else
	{
		document.getElementById("name_valid").innerHTML="";
	}
	
	if(frm.image.value!="")
		{
			if(!photocheck(frm.image))
			{
				document.getElementById("image_valid").innerHTML="<span class='warring_bg'>Please Upload jpg or png or jif or jpeg Images Only</span>";	
				frm.image.focus();
				return false;
			}
			else
			{
				document.getElementById("image_valid").innerHTML="";
			}
		}
	
}

</script>
<div class="table_hedding">Add Sucess Stories Details</div>
</div>
<div class="pan_one">
<div class="table_continer">
  <div class="border2">
    <form name="add_tld" action="controller/successtories_controller.php" method="post"  enctype="multipart/form-data" onsubmit="return successtories_validation(this)">
      <ul class="order">
        <li>
          <?php  if($_SESSION["msg"]!="") {?>
          <div class=" mass" style="color:#F00;">
            <?php 
			echo $_SESSION["msg"];
			$_SESSION["msg"]="";
			?>
          </div>
          <? }?>
         </li>
         <li>
          <label class="sub_hedding">Add Staff Details</label>
          </li>
         
          <li>
          <label>Name</label>
          <label class="diveder">:</label>
          <input class="text" type="text" name="name" id="name" />
          <div id="name_valid"></div>
          </li>
          
          <li>
          <label>Photo</label>
          <label class="diveder"> : </label>
          <input type="file" name="image" id="image ">
          <div id="image_valid"></div>
          </li>
          
          <li>
          <label>Description</label>
          <label class="diveder"> : </label>
          <input type="hidden" id="listendivval" value="0" />
          <textarea name="description" id="details" class="myBasicEditor"></textarea>
          </li>
          
        <li class="sub_butte" style="clear:both; margin-top:20px;">
          <input type="hidden" name="work"   value="add_photos"/>
          <input name="" type="image" src="images/submit.png" />
          <a  href="mng_successtories.php"><img src="images/cancel_but.png" /> </a> </li>
      </ul>
    </form>
  </div>
</div>

<?php include("includes/footer.php")?>