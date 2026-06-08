// JavaScript Document


//this function for name validation in madd_member program
 function displayNmae(obj,err_container)
 {
	if(obj.value=="" || obj.value=="Name")
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>please enter your name</div>";
	}
	else
	{
			document.getElementById(err_container).innerHTML="";
	}
		  
}

//this function for name validation in madd_member program
 function displayProfile(obj,err_container)
 {
	if(obj.value=="")
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>please enter Profile code</div>";
	}
	else
	{
			document.getElementById(err_container).innerHTML="";
	}
		  
}

function profile_valid(frm)
{
	if(frm.profile_code.value=="")
	{
		document.getElementById("profile_code").innerHTML="<div  class='warring_bg'>please enter Profile code</div>";
		frm.profile_code.focus();
		return false;
	}
}


//image type validator
function checkPhoto(photoField)
{

var fileName = photoField.value;
var ext = fileName.substring(fileName.lastIndexOf('.') + 1);
//alert(ext);
if(ext == "gif" || ext == "GIF" || ext == "JPEG" || ext == "jpeg" || ext == "jpg" || ext == "JPG" )
{
return true;
}
else
{
return false;
}
}


//*********image size********
function showFileSize(im,error) {
    var input, file;

    if (typeof window.FileReader !== 'function') {
        document.getElementById(error).innerHTML="<div class='warring_bg'>The file API isn't supported on this browser yet. </div>";
        return false;
    }

    input = im;//document.getElementById('photo1');
    if (!input) {
       document.getElementById(error).innerHTML="<div class='warring_bg'>Um, couldn't find the fileinput element.</div>";
	   return false;
    }
    else if (!input.files) {
       document.getElementById(error).innerHTML="<div class='warring_bg'>This browser doesn't seem to support the `files` property of file inputs.</div>";
	   return false;
    }
    else if (!input.files[0]) {
        document.getElementById(error).innerHTML="<div class='warring_bg'>Please select a file before clicking 'Load' </div>";
		return false;
    }
    else {
        file = input.files[0];
        a=file.size;
		b=(a)/(1024);
		c=Math.round((b)/(1024));
		return (c);
    }
}



//this is also date of birth and name validation in add member program
function validate_add_member(frm)
{
	
	if(frm.firstname.value=="" || frm.firstname.value=="Name")
	  { 
		  document.getElementById("nameValidator").innerHTML="Please enter your name";
		  frm.firstname.focus();
		  return false;
	  }
	  else
	  {
		  document.getElementById("nameValidator").innerHTML="";
	  }
	  
	  if(frm.dob.value=="")
	  {
		  document.getElementById("dobValidatior").innerHTML="";
		  frm.dob.focus();
		  return false;
	  }
	  //mobile validator
	 
	  if(frm.mobile_no.value=="")
	  { 
		  document.getElementById("mobile_number").innerHTML="Please Enter Mobile Number";
		  frm.mobile_no.focus();
		  return false;
	  }
	  else
	  {
		  if(isNaN(frm.mobile_no.value))
		  {
			  
			 
			  document.getElementById("mobile_number").innerHTML="Please Enter Valid Mobile Number";
		      frm.mobile_no.focus();
		      return false;
			  
		  }
		  else if(frm.mobile_no.value.length<10)
			  {
			   document.getElementById("mobile_number").innerHTML="Please Enter Valid Mobile Number";
		      frm.mobile_no.focus();
		      return false;

			  }
		  else
		  {
		  document.getElementById("mobile_number").innerHTML="";
		  }
	  }
	  //close
	   //**************Email validation*****
 
	if(frm.mail_id.value=="" || frm.mail_id.value=="Name")
	{
		document.getElementById("email_Validator").innerHTML="<div  class='warring_bg'>please enter Email</div>";
		frm.mail_id.focus();
		return false;
	}
	
	else
	{
		if(!frm.mail_id.value.match(/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/))
			{
				document.getElementById("email_Validator").innerHTML="<div  class='warring_bg'>please enter valid Email address</div>";
				frm.mail_id.focus();
				return false;
			}
			else
			{
				document.getElementById("email_Validator").innerHTML="";
			}
	}
//**********password**********		  
	if(frm.password.value=="")
	{
		document.getElementById("password_Validator").innerHTML="<div class='warring_bg'>Please Enter Password</div>";
		frm.password.focus();
		return false;
	}
	else
	{
		if(frm.password.value.length<6)
		{
			document.getElementById("password_Validator").innerHTML="<div class='warring_bg'>Password Should be more than 6 characters</div>";
			frm.password.focus();
			return false;
		}
		else
		{
			document.getElementById("password_Validator").innerHTML="";
		}
	}
	
/*********************Image validation***********/
//*******photo1-----
   	if(frm.photo1.value != "")
	{
		imagesize=showFileSize(frm.photo1,photo1_Validator);
		if(imgsize>1)
		{
			document.getElementById("photo1_Validator").innerHTML="<div class='warring_bg'>your image size is"+imgsize+"MB Image shoul not be more than 1 MB </div>";
			return false;
		}
		if(!checkPhoto(frm.photo1))
		{
			document.getElementById("photo1_Validator").innerHTML="<div class='warring_bg'>Only gif or jpg files can be added into your profile</div>";
			frm.photo1.focus();
			return false;
		}
		else
		{
			document.getElementById("photo1_Validator").innerHTML="";
		}
	}
	
	
	//photo2
	if(frm.photo2.value != "")
	{
		imagesize=showFileSize(frm.photo2,photo2_Validator);
		if(imgsize>1)
		{
			document.getElementById("photo2_Validator").innerHTML="<div class='warring_bg'>your image size is"+imgsize+"MB Image shoul not be more than 1 MB </div>";
			return false;
		}
		if(!checkPhoto(frm.photo2))
		{
			document.getElementById("photo2_Validator").innerHTML="<div class='warring_bg'>Only gif or jpg files can be added into your profile</div>";
			frm.photo2.focus();
			return false;
		}
		else
		{
			document.getElementById("photo2_Validator").innerHTML="";
		}
	}
	
	
	//photo3
	if(frm.photo3.value != "")
	{
		imagesize=showFileSize(frm.photo3,photo3_Validator);
		if(imgsize>1)
		{
			document.getElementById("photo3_Validator").innerHTML="<div class='warring_bg'>your image size is"+imgsize+"MB Image shoul not be more than 1 MB </div>";
			return false;
		}
		if(!checkPhoto(frm.photo3))
		{
			document.getElementById("photo3_Validator").innerHTML="<div class='warring_bg'>Only gif or jpg files can be added into your profile</div>";
			frm.photo3.focus();
			return false;
		}
		else
		{
			document.getElementById("photo3_Validator").innerHTML="";
		}
	}
	 
	
}



function password(obj,err_container)
{
	if(obj.value=="")
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>please enter your old password</div>";
	}
	
else	if(obj.value.length<4)
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>password should not be 4 char</div>";
	}
	else
	{
		document.getElementById(err_container).innerHTML="";
	}
}



function newpassword(obj,err_container)
{
	if(obj.value=="")
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>please enter your new password</div>";
	}
	
else	if(obj.value.length<4)
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>password should not be 4 char</div>";
	}
	else
	{
		document.getElementById(err_container).innerHTML="";
	}
}



function conformpassword(obj,err_container)
{
	if(obj.value=="")
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>please enter conform password</div>";
	}
	
else	if(obj.value.length<4)
	{
		document.getElementById(err_container).innerHTML="<div  class='warring_bg'>password should not be 4 char</div>";
	}
	else
	{
		document.getElementById(err_container).innerHTML="";
	}
}





function validate_change_pwd(frm)
{
	if(frm.old.value=="")
	{
		document.getElementById("passwordValidation").innerHTML="<div  class='warring_bg'>please enter  password</div>";
		frm.old.focus();
		return false;
	}
	if(frm.newpass.value=="")
	{
		document.getElementById("newpasswordValid").innerHTML="<div  class='warring_bg'>please enter  password</div>";
		frm.newpass.focus();
		return false;
	}
		if(frm.confirmpass.value=="")
	{
		document.getElementById("conformpasswordValid").innerHTML="<div  class='warring_bg'>please enter  password</div>";
		frm.confirmpass.focus();
		return false;
	}
		if(frm.confirmpass.value != frm.newpass.value)
	{
		//alert("hai");
		document.getElementById("conformpasswordValid1").innerHTML="<div  class='warring_bg'>passwords does not match</div>";
		frm.confirmpass.focus();
		return false;
	}
	
}	


/*********************Image validation***********/

function checkPhoto(photoField)
{

var fileName = photoField.value;
var ext = fileName.substring(fileName.lastIndexOf('.') + 1);
//alert(ext);
if(ext == "gif" || ext == "GIF" || ext == "JPEG" || ext == "jpeg" || ext == "jpg" || ext == "JPG")
{
return true;
}
else
{
return false;
}
}


function bodyAppend(tagName, innerHTML) {
    var elm;

    elm = document.createElement(tagName);
    elm.innerHTML = innerHTML;
    document.body.appendChild(elm);
}

function showFileSize(im,error) {
    var input, file;

    if (typeof window.FileReader !== 'function') {
        document.getElementById(error).innerHTML="<span class='warring_bg'>The file API isn't supported on this browser yet. </span>";
        return false;
    }

    input = im;//document.getElementById('photo1');
    if (!input) {
       document.getElementById(error).innerHTML="<span class='warring_bg'>Um, couldn't find the fileinput element.</span>";
	   return false;
    }
    else if (!input.files) {
       document.getElementById(error).innerHTML="<span class='warring_bg'>This browser doesn't seem to support the `files` property of file inputs.</span>";
	   return false;
    }
    else if (!input.files[0]) {
        document.getElementById(error).innerHTML="<span class='warring_bg'>Please select a file before clicking 'Load' </span>";
		return false;
    }
    else {
        file = input.files[0];
        a=file.size;
		b=(a)/(1024);
		c=Math.round((b)/(1024));
		return (c);
    }
}



function image(frm,error)
{	
	if(frm.value=="")
	{
		document.getElementById(error).innerHTML="<span class='warring_bg'>Image shoul not be empty</span>";
	}
	
if(frm.value != "")
	{
		imgsize=showFileSize(frm,error);
		if(imgsize>1)
		{
			document.getElementById(error).innerHTML="<span class='warring_bg'>your image size is"+imgsize+"MB Image shoul not be more than 1 MB </span>";
			return false;
		}
		if(!checkPhoto(frm))
		{
			document.getElementById(error).innerHTML="<span class='warring_bg'>Only gif or jpg files can be added into your profile </span>";
			//alert(err);
			//document.getElementById("photo1").style.visibility="visible";
			frm.photo1.focus();
			return false;
		}
		else
		{
			document.getElementById(error).innerHTML="";
		}
	}
}
  