<?php include("includes/header.php")?>


<script>
function validateGalleryPics()
{
	var Title=document.getElementById('Title').value;
	var Description=document.getElementById('Description').value;
	var folderid=document.getElementById('folderid').value;
	var Photos=document.getElementById('Photos[]').value;
	if(Title=='')
	{
		alert("Please Enter Title");
		document.getElementById('Title').value='';
		document.getElementById('Title').focus();
		return false;
	}
	else if(Description=='')
	{
		alert("Please Enter Description");
		document.getElementById('Description').value='';
		document.getElementById('Description').focus();
		return false;
	}
	
	else if(folderid=='')
	{
		alert("Please select gallery folder");
		document.getElementById('folderid').value='';
		document.getElementById('folderid').focus();
		return false;
	}
	else if(Photos=='')
	{
		alert("Please Add Photo");
		document.getElementById('Photos[]').value='';
		document.getElementById('Photos[]').focus();
		return false;
	}
}

function GetPics(id)
{		
    var hr = new XMLHttpRequest();
    var url = "getPics.php";
    var vars = "gId="+id;
    hr.open("POST", url, true);
    hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    hr.onreadystatechange = function() 
	{
	    if(hr.readyState == 4 && hr.status == 200) 
		{
		    var return_data = hr.responseText;	
			$("#picsContent").html(return_data);		
	    }
    }
    hr.send(vars); 
}
</script>
<script>
function checkimage()
{
	var upid="Photos[]";
	var uploadedfiletype=document.getElementById(upid).value;	
	var pathLength = uploadedfiletype.length;
	var lastDot = uploadedfiletype.lastIndexOf(".");
	var fileType = uploadedfiletype.substring(lastDot,pathLength);
	var uploadedFile = document.getElementById(upid);
	var fileSize = uploadedFile.files[0].size;
	if((fileType != ".jpg") && (fileType != ".JPG") && (fileType != ".jpeg") && (fileType != ".png") && (fileType != ".pjpeg") && (fileType != ".gif") && (fileType != ".swf") ) 
	{
		alert("Not a valid file type");	
		document.getElementById(upid).value="";
	}	
	else if(fileSize > 50971520)
	{
		alert("File size exceeds 50 MB");
		document.getElementById(upid).value="";
	} 
}
</script>
<div class="table_hedding">Add Gallery</div>

</div>
	<div class="pan_one">
    	<div class="table_continer">
        	<?php if($_SESSION['msg']!=""){ ?>
              <div class="valid_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
              </div>
            <?php }?>
            
            
            
            
            <ul class="add_form" style="margin-left:150px; margin-top:70px; font-weight:bold; ">
            		  <form  method="post" action="controller/gallery_controller.php" enctype="multipart/form-data" onSubmit="return validateGalleryPics();">
    			<div class="modal-content">
      				<div class="modal-header">
             
           
            </div>
                <div class="modal-body">
						<div class="panel-body">                    
                        
              <div class="row show-grid">
                <div class="span2" data-original-title="" title="">
                 Title
                </div>
                <div class="span3">
                 <input name="Title" type="text" id="Title"  style="width:200px; height:30px; border:1px solid #cecece;  margin-bottom:20px;" placeholder="Title">
                </div>
              </div> 
              <div class="row show-grid">
                          
             <div class="span2" data-original-title="" title="">
            
							Description</div>
                <div class="span3">
                <textarea  name="Description" id="Description" style="width:500px; height:200px;  margin-bottom:20px;"></textarea>
                
                </div>
                
               
                
                 
              </div>
              
              <div class="row show-grid">
              <div class="span2" data-original-title="" title="">
                         choose Images</div>
                <div class="span3">
                                <input name="Photos[]"type="file" id="Photos[]" style="width:200px; height:30px; border:1px solid #cecece;  margin-bottom:20px;" onChange="checkimage()" multiple/>
                            </div>
           </div>                 
                            
                            
                  <button class="btn" type="button" data-dismiss="modal" aria-hidden="true">Close</button>
    <input type="hidden" name="work" value="GalleryPics" />
    <input type="submit" class="btn btn-primary" type="submit" value="Save changes" />
            
          </form>  
            </ul>

          
           <?php /*?> <ul class="add_form">
                   <form action="controller/images_controller.php" method="post" enctype="multipart/form-data" name="frm" id="frm">
                   
                     <li> <label  for="father_name">Event Name: 
                        </label>
                        <label class="divd">:</label>
                       
                        <input type="text" name="foldername" id="foldername" />
                        
           
                        
                        </select>
                                            
                
                      </li>
                      
                <div id="other" style="display:none;">
                        <li>
                        <label  for="father_name">Banner 
                        </label>
                        <label class="divd">:</label>
                        <input type="file" class="drop5" name="photogallery[]" id="photogallery[]" /><br /> 
                        <span style="color:#F00; font-size:10px;">(Image Size Should Be 950 X 250)</span>
                      </li>
                      </div>
                      <div id="banner_home">
                     
                      <li>
                            <label>Gallery Images</label>
                            <label class="divd">:</label>
                           <div id="listendiv" style="float:left;" >
                            <input type="hidden" id="listendivval" value="0" />
                            <input type="file" name="photogallery[]" id="title"><input type="button" value="+" onClick="addListen('')" />
                           </div>
                             <div style="clear:both"></div>
                             <span style="color:#F00; font-size:10px;"></span>
                       </li>
                       </div>
                       <li style="clear:both;"></li>
                      <li class="chaing_bu">
                          <input type="submit" name="submit" id="submit" value="Submit" />
                          <input type="hidden" name="work" value="add_gallery"/>
                          <input type="hidden" name="clients_title" value="gallery" />
                        <input class="butt"type="reset" value="Reset" />
                         <a href="gallery.php"><input class="butt"type="button" value="Cancel" /></a>
                      </li>
                    </form>
                  </ul><?php */?>
            
        </div>
<?php include("includes/footer.php")?>
<script >
function loadimagediv(val)
{
	var val;
	var divname=document.getElementById('other');
	if(val=="2")
	{
		divname.style.display='none';
		document.getElementById('banner_home').style.display='block';
	}
	else{
		document.getElementById('banner_home').style.display='none';
		divname.style.display='block';
	}
	
}
</script>
<script language="javascript">
function addListen(val)
{
	var olddiv = document.getElementById('listendiv');
	var num = +document.getElementById("listendivval").value+1;
	document.getElementById('listendivval').value = num;
	var divIdName = "listen"+num;
	
	var newdiv = document.createElement('div');
	newdiv.id = divIdName;
	//newdiv.style.backgroundColor="#0FF";
	
	//add text box
	var otext = document.createElement('input');
	otext.type = 'file';
	otext.value = val;	
	otext.className='';
	otext.name='photogallery['+num+']';
	
	otext.maxlength=29;
	newdiv.appendChild(otext);
	
	
	//add space
	var onbsp = document.createTextNode(" ");
	newdiv.appendChild(onbsp);
	
	//add minus button
	var oBut = document.createElement('input');
	oBut.type = 'button';
	oBut.value = '-';
	oBut.onclick = function() {removeListen(divIdName);};
	newdiv.appendChild(oBut);
	
	//add plus button
	oBut = document.createElement('input');
	oBut.type = 'button';
	oBut.value = '+';
	oBut.onclick = function() {addListen("");};
	newdiv.appendChild(oBut);
	
	olddiv.appendChild(newdiv);
}

//remove a listen textfield in the apache config form
function removeListen(divNum)
{
	var d = document.getElementById('listendiv');
	var olddiv = document.getElementById(divNum);
	d.removeChild(olddiv);
}

//check listen values
function verifyListens()
{
	var d=document.apacheconfig;
	var i=0;
	var listenPattern=/^listen/;
	for(;d[i]!=null;i++)
	{
		if( d[i].name.match(listenPattern))
		{
			if(!verifyListenValue(d[i]))
			{
				d[i].focus();
				return false;
			}
		}
	}
}

</script>
