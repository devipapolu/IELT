// JavaScript Document
	function validate_join(frm)
		{
			if(frm.user_name.value=="")
			{
				alert("Please Enter Your name");
				frm.first_name.focus();
				return false;
			}
		
			else if(frm.email_id.value =="")
			{
				alert("Please Enter Your Email Id");	
				frm.email_id.focus();		
				return false;
			}
			else if(!(frm.email_id.value.match(/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/)))
			{
				err = "Please Enter a Valid Email Id.";
				alert(err);		
				frm.email_id.focus();
				frm.email_id.select();
				return false;
			}
		
		
						else if(frm.password.value=="")
			{
				alert("Please Enter Password");	
				frm.password.focus();
				return false;
			}
			else if(frm.password.value.length < 6)
			{
				alert("Password Should Not Be Less Than 6 Characters");	
				frm.password.focus();
				frm.password.select();
				return false;
			}
					else if(frm.phone_number.value =="")
			{
				alert("Please Enter Your Mobile Number");	
				frm.phone_number.focus();		
				return false;
			}	/*
			else if(!frm.phone_number.value.match(/^\(?(\d{3})\)?[- ]?(\d{3})[- ]?(\d{4})$/; ))
			{
				alert("Please Enter Your Mobile Number");	
				frm.phone_number.focus();		
				return false;
			}	*/
			
			
			else if(!checkGender(frm))
			{
				alert("Please Select Gender");				
				return false;
			}
			
			else if(frm.age.value =="")
			{
				alert("Please Enter Your Age");	
				frm.age.focus();		
				return false;
			}
			else if(isNaN(frm.age.value))
			{
				alert("Age should be a number");	
				frm.age.focus();
				frm.age.select();
				return false;
			}
			
			
			
			
			return true;
		}