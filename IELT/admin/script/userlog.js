// JavaScript Document

var xmlHttp
// Start of loading Constituency //
function loadcategories(SectionId)
{
	var value=document.getElementById(SectionId).value;
//	alert(value);
	
	//var lang=document.getElementById("language").value;	
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	 {
	 alert ("Browser does not support HTTP Request");
	 return;
	 }
	var url="controller/category_controller.php";
	url=url+"?work=loadCategories";
	url=url+"&secid="+value;
	//url=url+"&lang_id="+lang;
	xmlHttp.onreadystatechange=addCategories;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}

function addCategories() 
{ 
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	 { 
		val=xmlHttp.responseText;
	//	alert(val);
		document.getElementById("change_categories").innerHTML=xmlHttp.responseText;
		//loadParties('subcat_id');
	 } 
	 
}

function GetXmlHttpObject()
{
	var xmlHttp=null;
	try
	 {
	 // Firefox, Opera 8.0+, Safari
	 xmlHttp=new XMLHttpRequest();
	 }
	catch (e)
	 {
	 //Internet Explorer
	 try
	  {
	  xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
	  }
	 catch (e)
	  {
	  xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
	  }
	 }
	return xmlHttp;
}
