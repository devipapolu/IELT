// JavaScript Document
function validation(frm)
{
	
	if(frm.username.value=="" || frm.username.value=="Name")
	  { 
		  document.getElementById("nameValidator").innerHTML="Please enter your name";
		  frm.username.focus();
		  return false;
	  }
	  else
	  {
		  document.getElementById("nameValidator").innerHTML="";
	  }
	  
	   if(frm.password.value=="")
	  { 
		  document.getElementById("passwordvalidation").innerHTML="Please enter password";
		  frm.password.focus();
		  return false;
	  }
	  
	  else
	  {
		  document.getElementById("passwordvalidation").innerHTML="";
	  }
	  
}


 function displayNmae(obj,err_container)
 {
	if(obj.value=="" || obj.value=="Name")
	{
		document.getElementById(err_container).innerHTML="<span  class='warring_bg'>please enter your name</span>";
	}
	else
	{
			document.getElementById(err_container).innerHTML="";
	}
		  
}


 function displayProfile(obj,err_container)
 {
	if(obj.value=="" || obj.value=="Name")
	{
		document.getElementById(err_container).innerHTML="<span  class='warring_bg'>please enter profile code</span>";
	}
	else if(!(obj.value.match(/^([F-M][0-9][0-9][0-9][0-9])$/)))
		   {
			  document.getElementById(err_container).innerHTML="<span  class='warring_bg'>please enter Valid code</span>";
			  obj.focus();
			  }
	else
	{
			document.getElementById(err_container).innerHTML="";
	}
		  
}



 function dispalyPass(obj,err_container)
 {
	if(obj.value=="" )
	{
		document.getElementById(err_container).innerHTML="<span  class='warring_bg'>please enter your password</span>";
	}
	else
	{
			document.getElementById(err_container).innerHTML="";
	}
		  
}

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
}

function profile_valid(frm)
{
	if(frm.profile_code.value=="")
	{
		document.getElementById("nameValidator").innerHTML="<span  class='warring_bg'>please enter profile code</span>";
		frm.profile_code.focus();
		return false;
	}
	if(!(frm.profile_code.value.match(/^([F-M][0-9][0-9][0-9][0-9])$/)))
	{
		document.getElementById("nameValidator").innerHTML="<span  class='warring_bg'>please enter Profile code</span>";	
		frm.profile_code.focus();
		return false;
	}
}