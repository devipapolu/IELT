   
<form action="sms.php" method="post" name="enquiry" onSubmit="return Validations(this)">
<table width="100%" border="0">
  
  <tr>
    <td>Name:</td>
    <td>&nbsp;</td>
    <td><input type="text" name="fname" id="fname" class="textB"></td>
  </tr>
  <tr>
    <td>Designation:</td>
    <td>&nbsp;</td>
    <td><input type="text"  name="des" id="des"  class="textB"></td>
  </tr>
  <tr>
    <td>Experience:</td>
    <td>&nbsp;</td>
    <td><input type="text"  name="exp" id="exp"  class="textB"></td>
  </tr>
   <tr>
    <td>Contact No:</td>
    <td>&nbsp;</td>
    <td><input type="text" name="contactno" id="contactno"   class="textB"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><button type="submit" name="submit" id="submit" class="butt">SUBMIT</button></td>
  </tr>
</table>
</form>
</div>
</div>

</section>
<div class="clf"></div>
<script type="text/javascript" language="javascript">
	function Validations()
	{
		var patt=new RegExp("^[a-zA-Z ]+$");
			var fname=document.getElementById('fname').value;
			if(fname=='')
			{
				alert("Please Enter name");
				document.getElementById('fname').value='';
				document.getElementById('fname').focus();
				return false;
			}
			

var plan=document.getElementById('plan').value;
			if(plan=='')
			{
				alert("Please Enter plan");
				document.getElementById('plan').value='';
				document.getElementById('plan').focus();
				return false;
			}
			
var premium=document.getElementById('premium').value;
			if(premium=='')
			{
				alert("Please Enter premium");
				document.getElementById('premium').value='';
				document.getElementById('premium').focus();
				return false;
			}
			
var mode=document.getElementById('mode').value;
			if(mode=='')
			{
				alert("Please Enter mode");
				document.getElementById('mode').value='';
				document.getElementById('mode').focus();
				return false;
			}
			
var term=document.getElementById('term').value;
			if(term=='')
			{
				alert("Please Enter term");
				document.getElementById('term').value='';
				document.getElementById('term').focus();
				return false;
			}
var ppt=document.getElementById('ppt').value;
			if(ppt=='')
			{
				alert("Please Enter ppt");
				document.getElementById('ppt').value='';
				document.getElementById('ppt').focus();
				return false;
			}
			
var code=document.getElementById('code').value;
			if(code=='')
			{
				alert("Please Enter code");
				document.getElementById('code').value='';
				document.getElementById('code').focus();
				return false;
			}
			
			
			
			
		
			var contactno=document.getElementById('contactno').value;
			if(contactno=='')
			{
				alert("Please Enter Mobile number");
				 document.getElementById('contactno').focus();
				 return false;
			}
			else if(isNaN(contactno))
			{
						  alert("Invalid Mobile No.");
						  document.getElementById('contactno').focus();
						  return false;
			}
		else if(contactno.length!=10)
		{
			alert("Mobile Number must be  10 digits");
                        document.getElementById('contactno').focus();
			return false;
		}
		

		
	}
</script>
<? include'includes/footer.php'?>