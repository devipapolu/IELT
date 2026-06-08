function createTextbox()
{	
	var num=document.getElementById("num_brother").value; 	
	if(num>0)
	{
		var str="";
		document.getElementById("brotherli").style.display="block";
		for(var i=1;i<=num;i++)
		{
			 str +="Brother ";
				//if(i<10) str+="0";
			 str +=i+" :<input type='text' class='text-label' name='brother"+i+"_name' id='brother"+i+"_name' size='10'   style='margin-left:2px' title='Enter Brother"+i+" Name' value='Enter Brother"+i+" Name' onfocus='removeText(this);' onblur='addDefaultText(this);' />";	
			 
			  //for list elder or younger
			 str +="<select name='elder_or_younger_brother"+i+"' id='elder_or_younger_brother"+i+"' style='margin-left:3px'>";
			 str +="<option value=''>select</option>";
			 str +="<option value='Elder Brother'>Elder</option>";
			 str +="<option value='Younger Brother'>Younger</option>";
			 str +="</select>";			 
			   //for list maritual status
			 str +="<select name='maritualstatus_of_brother"+i+"' id='maritualstatus_of_brother"+i+"' style='margin-left:3px'>";
			 str +="<option value=''>select</option>";
			 str +="<option value='Single'>Single</option>";
			 str +="<option value='Married'>Married</option>";
			 str +="</select>";
			 
			 
			 // for profession
			str +="<input type='text' class='text-label' size='8' name='profession_of_brother"+i+"' id='profession_of_brother"+i+"' style='margin-left:3px' title='Profession' value='Profession' onfocus='removeText(this);' onblur='addDefaultText(this);'/>";		 
			str +="<span id='errbrother"+i+"' style='visibility:hidden;'><img src='images/error.gif' /></span><br />";
			 
		}
		document.getElementById("showBrother").innerHTML=str; 
	}
	else{
	document.getElementById("brotherli").style.display="none";	
	}
 }



function createSisterTextbox()
{	
	var num=document.getElementById("num_sister").value;
	if(num>0)
	{
		document.getElementById("sisterli").style.display="block";
		var str="";
		for(var i=1;i<=num;i++)
		{
			 str +="Sister ";
				//if(i<10) str+="0";
			 str +=i+" : <input type='text' class='text-label' size='10' name='sister"+i+"_name' id='sister"+i+"_name' id='sister"+i+"_name' id='sister"+i+"_name' title='Enter Sister"+i+" Name' value='Enter Sister"+i+" Name' style='margin-left:7px;' onfocus='removeText(this);' onblur='addDefaultText(this);'   />";	
			 
			 //for list elder or younger
			 str +="<select name='elder_or_younger_sister"+i+"' id='elder_or_younger_sister"+i+"' style='margin-left:3px'>";
			 str +="<option value=''>select</option>";
			 str +="<option value='Elder Sister'>Elder</option>";
			 str +="<option value='Younger Sister'>Younger</option>";
			 str +="</select>";
			 
			 //for list maritual status
			 str +="<select name='maritualstatus_of_sister"+i+"' id='maritualstatus_of_sister"+i+"' style='margin-left:3px'>";
			 str +="<option value=''>select</option>";
			 str +="<option value='Single'>Single</option>";
			 str +="<option value='Married'>Married</option>";
			 str +="</select>";
			 
			 
			 // for profession
			str +="<input type='text' size='8' class='text-label' name='profession_of_sister"+i+"' id='profession_of_sister"+i+"' style='margin-left:3px' title='Profession' value='Profession';' onfocus='removeText(this);' onblur='addDefaultText(this);'/>";	
			str +="<span id='errsister"+i+"' style='visibility:hidden;'><img src='images/error.gif' /></span><br>";
			 
		}
		document.getElementById("showSister").innerHTML=str; 
	}
	else{
	document.getElementById("sisterli").style.display="none";	
	}
 }
 
function removeText(element)
{
	if(element.value == element.title) 
	{
    	element.value = '';
	    element.setAttribute("class", ""); //For Most Browsers
		element.setAttribute("className", "");
	}
}

function addDefaultText(element)
{
	if(element.value == '') 
	{
		element.value = element.title;				
	    element.setAttribute("class", "text-label"); //For Most Browsers
		element.setAttribute("className", "text-label");
	}
}




function print_to_age(to_age_value)
{
	var j=0;
	document.getElementById("age_to").options.length=0;
	for(var i=to_age_value;i<=60;i++)
	{
		document.getElementById("age_to").options[j]= new Option(i,i);
		j++;
		
	}
	
}






// Validations for admin side pages 



document.write("<script language='JavaScript' src='general.js'></script>");

function warn()
 		{
	 		return confirm('Are You Sure You Want To Remove The Record');
 		}	

function warnall()
 		{
	 		return confirm('Are You Sure You Want To Remove The Records');
 		}	
		
		function validate_select(frm){
				if(frm.work.value==""){
				err = "First Choose an Action";
				alert(err);
				//document.getElementById("errmsg").style.display="block";
				frm.work.focus();
				return false;
				}else{
				//document.getElementById("errmsg").style.display="none";
				}
				return true;


}



///////////////////adminlogin\\\\\\\\\\\\\\\\\\

function valid_edit_banners(frm)
{
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	return true;

}
function validGroup(frm)
{
	var err;

	if(frm.group_name.value=="")

	{

		err = "Please Enter Group Name";

		alert(err);

		frm.group_name.focus();

		return false;

	}
	return true;

}
function validAssMemb(frm)
{
	
	
	var err;

	if(frm.member_name.value=="")

	{

		err = "Please Enter Association Member Name";

		alert(err);

		frm.member_name.focus();

		return false;

	}
	if(frm.ass_id.value=="")

	{

		err = "Please Select Association Name";

		alert(err);

		frm.ass_id.focus();

		return false;

	}
	
	if(frm.designation.value=="")

	{

		err = "Please Enter Designation";

		alert(err);

		frm.designation.focus();

		return false;

	}
	return true;
}

function valid_ads(frm)
{
	
	
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	if(frm.page.value=="")

	{

		err = "Please Select a Page";

		alert(err);

		frm.page.focus();

		return false;

	}
	
	if(frm.position.value=="")

	{

		err = "Please Select a Position";

		alert(err);

		frm.position.focus();

		return false;

	}
	if(frm.photo.value=="")

	{

		err = "Please browse a ads file";

		alert(err);

		frm.photo.focus();

		return false;

	}
	return true;
}

function valid_edit_ads(frm)
{
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	if(frm.page.value=="")

	{

		err = "Please Select a Page";

		alert(err);

		frm.page.focus();

		return false;

	}
	
	if(frm.position.value=="")

	{

		err = "Please Select a Position";

		alert(err);

		frm.position.focus();

		return false;

	}
	return true;
}

function valid_caste_ads(frm)
{
	
	
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	if(frm.caste.value=="")

	{

		err = "Please Select a Caste";

		alert(err);

		frm.caste.focus();

		return false;

	}
	
	if(frm.position.value=="")

	{

		err = "Please Select a Position";

		alert(err);

		frm.position.focus();

		return false;

	}
	if(frm.photo.value=="")

	{

		err = "Please browse a ads file";

		alert(err);

		frm.photo.focus();

		return false;

	}
	return true;
}
function valid_edit_caste_ads(frm)
{
	
	
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	if(frm.caste.value=="")

	{

		err = "Please Select a Caste";

		alert(err);

		frm.caste.focus();

		return false;

	}
	
	if(frm.position.value=="")

	{

		err = "Please Select a Position";

		alert(err);

		frm.position.focus();

		return false;

	}

	return true;
}

function validateEmpAss(frm)
{
	var err;

	if(frm.association_title.value=="")

	{

		err = "Please Enter Association Name";

		alert(err);

		frm.association_title.focus();

		return false;

	}
	return true;

}

function validaetBahujanLeaders(frm)
{
	var err;

	if(frm.leader_name.value=="")

	{

		err = "Please Enter Leade Name";

		alert(err);

		frm.leader_name.focus();

		return false;

	}
	else if(frm.designation.value=="")
	{
		err = "Please Enter Designation";

		alert(err);

		frm.designation.focus();

		return false;
	}
	else if(frm.organization.value=="")
	{
		err = "Please Enter Organization Name";

		alert(err);

		frm.organization.focus();

		return false;
	}
	return true;
}
function valid_history(frm)
{
	var err;

	if(frm.name.value=="")

	{

		err = "Please Enter Name";

		alert(err);

		frm.name.focus();

		return false;

	}
	else if(frm.desc.value=="")
	{
		err = "Please Enter Description";

		alert(err);

		frm.desc.focus();

		return false;
	}
	
	return true;
}

function valid_banners(frm)
{
	var err;

	if(frm.title.value=="")

	{

		err = "Please Enter Title";

		alert(err);

		frm.title.focus();

		return false;

	}
	else if(frm.photo.value=="")
	{
		err = "Please browse an image to upload";

		alert(err);

		frm.photo.focus();

		return false;
	}
	return true;

}


function valid_login(frm)

{

	var err;

	if(frm.username.value=="")

	{

		err = "Please Enter Username.";

		alert(err);

		frm.username.focus();

		return false;

	}

	if(frm.password.value=="")

	{

		err = "Please Enter Password.";

		alert(err);

		frm.password.focus();

		return false;

	}

	return true;

}



/*

* Validation for change password page

*/


/*

* Validation for forgot password page

*/

function valid_forgotpass(frm)

{

	if(frm.username.value=="")

	{

		err = "Please enter username.";

		alert(err);

		frm.username.focus();

		return false;

	}

	return true;

}

//////////Validation for product search//////////////




function CheckAll(fmobj) 

{

	for (var i=0; i<fmobj.elements.length; i++) 
	
	{
	
		var e = fmobj.elements[i];
	
		if ( (e.name != 'allbox') && (e.type=='checkbox') && (!e.disabled) )
	
		{
	
		  e.checked = fmobj.allbox.checked;
	
		}
	
	}

}



function CheckCheckAll(fmobj) {

	var TotalBoxes = 0;

	var TotalOn = 0;

	for (var i=0;i<fmobj.elements.length;i++) {

		var e = fmobj.elements[i];

		if ((e.name != 'allbox') && (e.type=='checkbox')) {

			TotalBoxes++;

			if (e.checked) {

				TotalOn++;

			}

		}

	}

	if (TotalBoxes==TotalOn) {

		fmobj.allbox.checked=true;

	}

	else 

	{

		fmobj.allbox.checked=false;

	}

}

function checkPhoto(photoField)
{	
	var fileName = photoField.value;
	var ext = fileName.substring(fileName.lastIndexOf('.') + 1);
			if(ext == "gif" || ext == "GIF" || ext == "JPEG" || ext == "jpeg" || ext == "jpg" || ext == "JPG" || ext == "doc" || ext == "png" || ext == "PNG" )
			{
				return true;
			} 
			else
			{
				return false;
			}
}

function valid_addminister(frm)
{
	if(frm.minister_name.value=="")
	{
		alert("Please Enter Minister's Name");
		frm.minister_name.focus();
		return false;
	}
	
	if(frm.portfolio.value=="")
	{
		alert("Please Enter portfolio");
		frm.portfolio.focus();
		return false;
	}
	if(frm.personal_assistant.value=="")
	{
		alert("Please Enter Personal Assistants");
		frm.personal_assistant.focus();
		return false;
	}
	if(frm.constituency.value=="")
	{
		alert("Please Enter Constituency");
		frm.constituency.focus();
		return false;
	}
	if(frm.block.value=="")
	{
		alert("Please Enter Block");
		frm.block.focus();
		return false;
	}
	if(frm.block.value=="")
	{
		alert("Please Enter Block");
		frm.block.focus();
		return false;
	}
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	if(frm.phone.value=="")
	{
		alert("Please Enter Phone");
		frm.phone.focus();
		return false;
	}
	
	return true;
}

function valid_addmla(frm)
{
	if(frm.mla_name.value=="")
	{
		alert("Please Enter MLA");
		frm.mla_name.focus();
		return false;
	}
	if(frm.constituency.value=="")
	{
		alert("Please Enter Constituency");
		frm.constituency.focus();
		return false;
	}
	if(frm.district.value=="")
	{
		alert("Please Select a District");
		frm.district.focus();
		return false;
	}
	if(frm.party.value=="")
	{
		alert("Please Select Party ");
		frm.party.focus();
		return false;
	}


	if(frm.caste.value=="")
	{
		alert("Please Select Caste");
		frm.caste.focus();
		return false;
	}

	return true;
}

function valid_addmp(frm)
{
	if(frm.mp_type.value=="")
	{
		alert("Please Select MP Type");
		frm.mp_type.focus();
		return false;
	}
	if(frm.mp_name.value=="")
	{
		alert("Please Enter MP Name");
		frm.mp_name.focus();
		return false;
	}
	
	
	if(frm.constituency.value=="")
	{
		alert("Please Enter Constituency");
		frm.constituency.focus();
		return false;
	}
	/*if(frm.contact.value=="")
	{
		alert("Please Enter Phone No.");
		frm.contact.focus();
		return false;
	}
	
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	if(!(frm.email.value.match(/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/)))
	{
		alert("Please Enter a Valid Email Id");
		frm.email.focus();
		frm.email.select();
		return false;
	}*/
	if(frm.party.value=="")
	{
		alert("Please Select Party Name");
		frm.party.focus();
		return false;
	}
	if(frm.caste.value=="")
	{
		alert("Please Enter  Caste");
		frm.caste.focus();
		return false;
	}
	
	/*if(frm.subcaste.value=="")
	{
		alert("Please Enter Sub Caste");
		frm.subcaste.focus();
		return false;
	}
	if(frm.pa.value=="")
	{
		alert("Please Enter Personal Assistant");
		frm.pa.focus();
		return false;
	}*/
	return true;
}
function valid_caste_associationsgroup(frm)
{
	if(frm.caste.value=="")
	{
		alert("Please Enter Your Caste");
		frm.caste.focus();
		return false;
	}
	
	if(frm.name.value=="")
	{
		alert("Please enter your Association group");
		frm.name.focus();
		return false;
	}
}

function valid_caste_associations(frm)
{
	if(frm.assoc_group.value=="")
	{
		alert("Please Select Your Association Group");
		return false;
	}
	
	if(frm.name.value=="")
	{
		alert("Please enter your Name");
		frm.name.focus();
		return false;
	}
}

function valid_caste_gallerys(frm)
{
	
	if(frm.title.value=="")
	{
		alert("Please Enter Your title");
		frm.title.focus();
		return false;
	}
	
	if(frm.group.value=="")
	{
		alert("Please Select Your Group");
		return false;
	}
	
	if(frm.caste.value=="")
	{
		alert("Please Select your Caste");
		frm.caste.focus();
		return false;
	}
	
	if(frm.photo.value==""){
		alert("Please Select  photo");
		return false;
	}else if(!checkPhoto(frm.photo)){
		alert("Invalid File type");
		return false;
	}
}


function valid_category(frm)
{
	if(frm.cat_name.value=="")
	{
		alert("Please Select Category");
		frm.cat_name.focus();
		return false;
	}
	if(frm.subcaste_name.value=="")
	{
		alert("Please Enter Sub Caste");
		frm.subcaste_name.focus();
		return false;
	}
	if(frm.group.value=="")
	{
		alert("Please Select Group");
		frm.group.focus();
		return false;
	}
	
	if(frm.entry_number.value=="")
	{
		alert("Please Enter Entry Number");
		frm.entry_number.focus();
		return false;
	}
	
	return true;
	
}



function valid_commission(frm)
{
	if(frm.name.value=="")
	{
		alert("Please Specify Officer Name");
		frm.name.focus();
		return false;
	}
	if(frm.designation.value=="")
	{
		alert("Please Specify Designation");
		frm.designation.focus();
		return false;
	}
	if(frm.phone.value=="")
	{
		alert("Please Enter Phone Number");
		frm.phone.focus();
		return false;
	}
	
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	
	return true;
	
}
function valid_corporation(frm)
{
	if(frm.name.value=="")
	{
		alert("Please Specify Director Name");
		frm.name.focus();
		return false;
	}
	if(frm.bcced_phone.value=="")
	{
		alert("Please Enter Director Phone Number");
		frm.bcced_phone.focus();
		return false;
	}
	if(frm.district.value=="")
	{
		alert("Please Select District");
		frm.district.focus();
		return false;
	}
	
	if(frm.aeo_name.value=="")
	{
		alert("Please Specify AEO Name");
		frm.aeo_name.focus();
		return false;
	}
	if(frm.aeo_phone.value=="")
	{
		alert("Please Enter AEO Phone Number");
		frm.aeo_phone.focus();
		return false;
	}
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	
	return true;
	
}
function valid_districtbc(frm)
{
	if(frm.name.value=="")
	{
		alert("Please Specify Officer Name");
		frm.name.focus();
		return false;
	}
	
	if(frm.district.value=="")
	{
		alert("Please Select District");
		frm.district.focus();
		return false;
	}
	
	if(frm.phone.value=="")
	{
		alert("Please Enter Phone Number");
		frm.phone.focus();
		return false;
	}
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	
	return true;
	
}

function valid_study(frm)
{
	if(frm.director_name.value=="")
	{
		alert("Please Specify Director Name");
		frm.director_name.focus();
		return false;
	}
	
	if(frm.location.value=="")
	{
		alert("Please Enter Location");
		frm.location.focus();
		return false;
	}
	
	
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	if(frm.mobile.value=="")
	{
		alert("Please Enter Phone Number");
		frm.mobile.focus();
		return false;
	}
	
	return true;
	
}
function valid_content(frm)
{
	if(frm.content_name.value=="")
	{
		alert("Please Enter Content Name");
		frm.content_name.focus();
		return false;
	}
	if(frm.description.value=="")
	{
		alert("Please Enter Description ");
		frm.description.focus();
		return false;
	}
	
	return true;
}
function valid_ghmc(frm)
{
	if(frm.title.value=="")
	{
		alert("Please Enter Title");
		frm.title.focus();
		return false;
	}
	if(frm.ghmc_description.value=="")
	{
		alert("Please Enter Description ");
		frm.ghmc_description.focus();
		return false;
	}
	
	return true;
}

function valid_go_type(frm)
{
	if(frm.go_type.value=="")
	{
		alert("Please Enter G.O. Type");
		frm.go_type.focus();
		return false;
	}
	return true;
}
function valid_go(frm)
{
	if(frm.gotype_id.value=="")
	{
		alert("Please Select G.O. Type");
		frm.gotype_id.focus();
		return false;
	}
	if(frm.go_name.value=="")
	{
		alert("Please Enter GO Name");
		frm.go_name.focus();
		return false;
	}
	if(frm.go_year.value=="")
	{
		alert("Please Enter Year");
		frm.go_year.focus();
		return false;
	}
	if(frm.description.value=="")
	{
		alert("Please Enter Description ");
		frm.description.focus();
		return false;
	}
	return true;
}
/*function valid_officer(frm)
{
	if(frm.officer_name.value=="")
	{
		alert("Please Enter Officer Name ");
		frm.officer_name.focus();
		return false;
	}
	if(frm.designation.value=="")
	{
		alert("Please Enter Desgnation");
		frm.designation.focus();
		return false;
	}
	if(frm.district.value=="")
	{
		alert("Please Select District");
		frm.district.focus();
		return false;
	}
	if(frm.phone.value=="")
	{
		alert("Please Enter Phone");
		frm.phone.focus();
		return false;
	}
	return true;
}*/
function valid_constituency(frm)
{
	if(frm.constituency_name.value=="")
	{
		alert("Please Enter Constituency Name");
		frm.constituency_name.focus();
		return false;
	}
	if(frm.number_of_members.value=="")
	{
		alert("Please Enter Number of Members");
		frm.number_of_members.focus();
		return false;
	}
	else if(isNaN(frm.number_of_members.value))
	{
		alert("Number of Members Should Be Number Type");
		frm.number_of_members.focus();
		return false;
	}
	return true;
}
function valid_hostel(frm)
{
	if(frm.hostel_name.value=="")
	{
		alert("Please Enter Hostel Name");
		frm.hostel_name.focus();
		return false;
	}
	if(frm.strength.value=="")
	{
		alert("Please Specify Strength");
		frm.strength.focus();
		return false;
	}
	else if(isNaN(frm.strength.value))
	{
		alert("Number of Members Should Be Number Type");
		frm.strength.focus();
		return false;
	}
	if(frm.location.value=="")
	{
		alert("Please Specify Location");
		frm.location.focus();
		return false;
	}
	if(frm.assistant_name.value=="")
	{
		alert("Please Specify Assistant Officer Name");
		frm.assistant_name.focus();
		return false;
	}
	if(frm.district.value=="")
	{
		alert("Please Select District");
		frm.district.focus();
		return false;
	}
	return true;
}
function valid_add_council_memb(frm)
{
	if(frm.member_name.value=="")
	{
		alert("Please Enter Member Name");
		frm.member_name.focus();
		return false;
	}

	if(frm.constituency.value=="")
	{
		alert("Please Select Constituency");
		frm.constituency.focus();
		return false;
	}
	/*if(frm.member_party.value=="")
	{
		alert("Please Enter Party Name");
		frm.member_party.focus();
		return false;
	}
	if(frm.cat_name.value=="")
	{
		alert("Please Select Category");
		frm.cat_name.focus();
		return false;
	}
	if(frm.subcaste.value=="")
	{
		alert("Please Enter Sub Caste");
		frm.subcaste.focus();
		return false;
	}	
	if(frm.member_area.value=="")
	{
		alert("Please Enter Mandal");
		frm.member_area.focus();
		return false;
	}
	if(frm.member_address.value=="")
	{
		alert("Please Enter Address");
		frm.member_address.focus();
		return false;
	}
	if(frm.member_phone.value=="")
	{
		alert("Please Enter Phone");
		frm.member_phone.focus();
		return false;
	}
		if(frm.personal_assistant.value=="")
	{
		alert("Please Enter Personal Assistant");
		frm.personal_assistant.focus();
		return false;
	}*/
	return true;
}

function valid_association(frm)
{
	if(frm.assoc_name.value=="")
	{
		alert("Please Enter Association Name");
		frm.assoc_name.focus();
		return false;
	}
	if(frm.president.value=="")
	{
		alert("Please Enter President");
		frm.president.focus();
		return false;
	}
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	
	if(frm.mobile.value=="")
	{
		alert("Please Enter Mobile No.");
		frm.mobile.focus();
		return false;
	}
	if(frm.email.value=="")
	{
		alert("Please Enter Email Id");
		frm.email.focus();
		return false;
	}
	else if(!(frm.email.value.match(/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/)))
	{
		alert("Please Enter a Valid Email Id");
		frm.email.focus();
		frm.email.select();
		return false;
	}
	
	return true;
}
function valid_pamphlets(frm)
{
	if(frm.pamphlet_name.value=="")
	{
		alert("Please Enter Pamphlet Name");
		frm.pamphlet_name.focus();
		return false;
	}
	if(frm.image.value=="")
	{
		alert("Please Browse Image");
		frm.image.focus();
		return false;
	}
	return true;
}
function valid_member(frm)
{
	if(frm.first_name.value=="")
	{
		alert("Please Enter First Name");
		frm.first_name.focus();
		return false;
	}
	if(frm.surname.value=="")
	{
		alert("Please Enter Surname");
		frm.surname.focus();
		return false;
	}
	if(!checkGender(frm))
	{
		alert("Please check gender");
		return false;
	}
	if(frm.caste.value=="")
	{
		alert("Please Select Category");
		frm.caste.focus();
		return false;
	}
	if(frm.qualification.value=="")
	{
		alert("Please Enter Qualification");
		frm.qualification.focus();
		return false;
	}
	if(frm.designation.value=="")
	{
		alert("Please Select Designation");
		frm.designation.focus();
		return false;
	}
	if(frm.email_id.value=="")
	{
		alert("Please Enter Your Email");
		frm.email_id.focus();
		return false;
	}
	else if(!(frm.email_id.value.match(/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/)))
	{
		alert("Please Enter a Valid Email Id");
		frm.email_id.focus();
		frm.email_id.select();
		return false;
	}
	if(frm.address.value=="")
	{
		alert("Please Enter Address");
		frm.address.focus();
		return false;
	}
	if(frm.phone.value=="")
	{
		alert("Please Enter Phone");
		frm.phone.focus();
		return false;
	}
	if(frm.office_name.value=="")
	{
		alert("Please Enter Work / Office Name");
		frm.office_name.focus();
		return false;
	}
	if(frm.office_address.value=="")
	{
		alert("Please Enter Work / Office Address");
		frm.office_address.focus();
		return false;
	}
	
	return true;
}

function checkGender(frm) 
{
	radios=frm.gender;
	for (var i=0; i<radios.length; i++) 
	{
		if (radios[i].checked) 
		{
			return true;
		}
	}	
	return false;
}
function valid_change_pwd(frm)
{
	if(frm.old.value=="")
	{
		alert("Please Enter Current Password");
		frm.old.focus();
		return false;
	}
	if(frm.newpass.value=="")
	{
		alert("Please Enter New Password");
		frm.newpass.focus();
		return false;
	}
	else if(frm.newpass.value.length<6)
	{
		alert("Password Should Be Atleast 6 Characters");
		frm.newpass.focus();
		frm.newpass.select();
		return false;
	}
	if(frm.confirmpass.value=="")
	{
		alert("Please Enter Confirm Password");
		frm.confirmpass.focus();
		return false;
	}
	if(frm.newpass.value !=frm.confirmpass.value)	
	{
		alert("Password and Confirm Password does not match");
		frm.newpass.focus();
		frm.newpass.select();
		return false;
	}
	return true;
}

function valid_advertise(frm)
{
	if(frm.content_id.value=="")
	{
		alert("Please select content type");
		frm.content_id.focus();
		return false;
	}
	if(frm.image.value=="")
	{
		alert("Please Browse image For advertise");
		frm.image.focus();
		return false;
	}
	if(frm.description.value=="")
	{
		alert("Please enter description");
		frm.description.focus();
		return false;
	}
	return true;
}
function valid_designation(frm)
{
	if(frm.designation.value=="")
	{
		alert("Please Enter Designation");
		frm.designation.focus();
		return false;
	}
	if(frm.image.value=="")
	{
		alert("Please Browse image For advertise");
		frm.image.focus();
		return false;
	}
	if(frm.description.value=="")
	{
		alert("Please enter description");
		frm.description.focus();
		return false;
	}
	return true;
}
function check(frm,child)
{

	if(child.value!="")
	{
		var ss=frm.elements["check1[]"].length
		var ss1=frm.elements["check1[]"].checked
		count = 0;
		str = '';
		for(x=0; x<(frm.elements["check1[]"].length); x++)
		{
			if(frm.elements["check1[]"][x].checked==true)
			{
			str += frm.elements["check1[]"][x].value + ',';
			count++;
			}
		}
		if(((ss==undefined) && (ss1==false)) || ((ss!="") && (ss1==undefined)))
		{
			if(count==0)
			{
				alert("You must choose at least one checkbox.");
				return false;
			}	
			else
			{
				return warnall();
			}
		}
		else
		{
			return warnall();
		}
		if(child.value=="Edit")
		{
			if(count>1)
			{
				alert("You can edit one record at a time.");
				return false;
			}
		}
	}
	else
	{
		alert("Please select the required action.");
		return false;
	}
}

function createXMLHttpRequestObject()
{
  // xmlHttp will store the reference to the XMLHttpRequest object
  var xmlHttp;
  // try to instantiate the native XMLHttpRequest object
  try
  {
    // create an XMLHttpRequest object
    xmlHttp = new XMLHttpRequest();
  }
  catch(e)
  {
    // assume IE6 or older
    try
    {
      xmlHttp = new ActiveXObject("Microsoft.XMLHttp");
    }
    catch(e) { }
  }
  // return the created object or display an error message
  if (!xmlHttp)
    alert("Error creating the XMLHttpRequest object.");
  else 
    return xmlHttp;
}


function loadCaste()
{
	
	var grp=document.getElementById('group').value;
	obj=createXMLHttpRequestObject();
	document.getElementById("sh_cst").innerHTML="<img src='images/ajax-loader.gif' />";			
	page="generate_caste.php?gr="+grp;
	
	obj.open("GET",page,true);
	obj.send(null);
	obj.onreadystatechange=function()
	{		
		if(obj.readyState==4 && obj.status==200)
		{			
			document.getElementById("sh_cst").innerHTML=obj.responseText;
		}
	}
	
}


function loadAssocGroup()
{
	var cst=document.getElementById('caste').value;
	obj=createXMLHttpRequestObject();
	document.getElementById("sh_grp").innerHTML="<img src='images/ajax-loader.gif' />";			
	page="generate_assgroup.php?cast="+cst;
	
	obj.open("GET",page,true);
	obj.send(null);
	obj.onreadystatechange=function()
	{		
		if(obj.readyState==4 && obj.status==200)
		{			
			document.getElementById("sh_grp").innerHTML=obj.responseText;
		}
	}
	
}


function valid_officer(frm)
{
	if(frm.officer_name.value=="")
	{
		alert("Please Enter Officer Name ");
		frm.officer_name.focus();
		return false;
	}
	if(frm.group_id.value=="")
	{
		alert("Please select group name ");
		frm.group_id.focus();
		return false;
	}
	
	if(frm.designation.value=="")
	{
		alert("Please Enter Desgnation");
		frm.designation.focus();
		return false;
	}
	
	
	return true;
}

