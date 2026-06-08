<? include("includes/header.php")?>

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


function staff_validation(frm)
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
	
	if(frm.phone_num.value !="")
	{//alert("hi");
		if(isNaN(frm.phone_num.value))
		{
			document.getElementById("phone_valid").innerHTML="<span class='warring_bg'>Please Enter Valid Mobile Number</span>";	
			frm.phone_num.focus();
			return false;
		}
		else if(frm.phone_num.value.length<10)
		{
			document.getElementById("phone_valid").innerHTML="<span class='warring_bg'>Mobile Number Should Not Be Less Than 10 Digits</span>";	
			frm.phone_num.focus();
			return false;
		}
		else
		{
			document.getElementById("phone_valid").innerHTML="";
		}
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


<div class="table_hedding">Edit Staff Details</div>
</div>
<div class="pan_one">
<div class="table_continer">
  <div class="border2">
    <form name="add_tld" action="controller/staff_controller.php" method="post"  enctype="multipart/form-data" onsubmit="return staff_validation(this)">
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
            <?
                    $sql = "select * from tbl_staff where  id = ".$_GET['id'];
                    $result = mysql_query($sql);
					$row = mysql_fetch_array($result);
					?>
         <li>
          <label class="sub_hedding">Edit Staff Details</label>
          </li>
        
          <li>
          <label>Name</label>
          <label class="diveder">:</label>
          <input class="text" type="text" name="name" id="name"  value="<?=$row['name']?>"/>
          <div id="name_valid"></div>
          </li>
          <li>
          <label>Desigination</label>
          <label class="diveder">:</label>
          <input class="text" type="text" name="designation" id="desigination" value="<?=$row['designation']?>"/>
           <div id="desigination_valid"></div>
          </li>
          <li>
          <label>Mobile Number</label>
          <label class="diveder">:</label>
          <input class="text" type="text" name="phone_num" id="phone_num"  value="<?=$row['phone_num']?>"/>
          <div id="phone_valid"></div>
          </li>
           <li>
          <label>Photo</label>
          <label class="diveder">:</label>
          <input name="image" id="image" type="file"   />
          	<div id="image_valid"></div>
          </li>
          <li>
          <label>Old Photo</label>
          <label class="diveder">:</label>
          <img src="../staff/<?= $row['image'] ?>" alt="photo" style="width:125px;" />
          </li>
          <li>
          <label>Description</label>
          <label class="diveder"> : </label>
          <textarea name="description" id="details" class="myBasicEditor"><?=$row['description']?></textarea>
          </li>
          
          <li class="chaing_bu">
          <input type="image" name="submit" id="submit" src="images/submit.png" />
          <input type="hidden" name="work" value="edit_staff"/>
          <input type="hidden" name="id" value="<?=$_GET['id']?>"/>
           <input type="hidden" name="page" value="<?=$_GET['page']?>"/>
          <input type="hidden" name="old_photo" value="<?=$_GET['image']?>"/>
          <input type="hidden" name="old_pdf" value="<?=$_GET['details']?>"/>
          <a href="mng_staff.php"><input  type="image" src="images/cancel_but.png" /></a>
          </li>
      </ul>
    </form>
  </div>
</div>
<? include("includes/footer.php")?>