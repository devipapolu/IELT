<?php include("includes/config.php");

if($_SESSION['adminid']=='' || $_SESSION['loginsession']!="exists")
{
	if(headers_sent())
		print("<script language='javascript'>location.href = 'login.php'</script>");
	else	
		header("Location: login.php");
	die;	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
<title>IELT</title>
<script type="text/JavaScript" src="js/curvy.corners.trunk.js"></script>
<script type="text/JavaScript" src="js/curvs.js"></script>
<link href="css/admin_style_sheet.css" rel="stylesheet" type="text/css" />
<link href="css/forms.css" rel="stylesheet" type="text/css" />

<script type="text/javascript" src="js/main.js"></script>
<script type="text/javascript" src="script/general.js" language="javascript"></script>

<script type="text/javascript" src="tiny_mce/tiny_mce.js"></script>
<script type="text/javascript" src="tiny_mce/tiny.js"></script>
<script src="script/scriptaculous.js" type="text/javascript"></script> 

<script type="text/javascript" src="script/jquery-1.2.2.pack.js"></script>
<script type="text/javascript" src="script/ddaccordion.js"></script>
<script src="js/jquery.js"></script>


<script type="text/javascript">
//Initialize 2nd demo:
ddaccordion.init({
headerclass: "technology ", //Shared CSS class name of headers group
contentclass: "thelanguage " , //Shared CSS class name of contents group
collapseprev: true, //Collapse previous content (so only one open at any time)? true/false
defaultexpanded: [], //index of content(s) open by default [index1, index2, etc]. [] denotes no content.
animatedefault: false, //Should contents open by default be animated into view?
persiststate: true, //persist state of opened contents within browser session?
toggleclass: ["closedlanguage", "openlanguage"], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
togglehtml: ["prefix", "View", "Close"], //Additional HTML added to the header when it's collapsed and expanded, respectively ["position", "html1", "html2"] (see docs)
animatespeed: "slow", //speed of animation: "fast", "normal", or "slow"
oninit:function(expandedindices){ //custom code to run when headers have initalized
//do nothing
},
onopenclose:function(header, index, state, isclicked){ //custom code to run whenever a header is opened or closed
//do nothing
}
})

</script>


<script type="text/javascript" src="js/jquery.min.js"></script>

<script type="text/javascript">
ddaccordion.init({
headerclass: "submenuheader", //Shared CSS class name of headers group
contentclass: "submenu", //Shared CSS class name of contents group
revealtype: "click", //Reveal content when user clicks or onmouseover the header? Valid value: "click", "clickgo", or "mouseover"
mouseoverdelay: 200, //if revealtype="mouseover", set delay in milliseconds before header expands onMouseover
collapseprev: true, //Collapse previous content (so only one open at any time)? true/false
defaultexpanded: [], //index of content(s) open by default [index1, index2, etc] [] denotes no content
onemustopen: false, //Specify whether at least one header should be open always (so never all headers closed)
animatedefault: false, //Should contents open by default be animated into view?
persiststate: true, //persist state of opened contents within browser session?
toggleclass: ["", ""], //Two CSS classes to be applied to the header when it's collapsed and expanded, respectively ["class1", "class2"]
togglehtml: ["suffix", "<img src='images/plus.png' class='statusicon' />", "<img src='images/minus.png' class='statusicon' />"], //Additional HTML added to the header when it's collapsed and expanded, respectively ["position", "html1", "html2"] (see docs)
animatespeed: "fast", //speed of animation: integer in milliseconds (ie: 200), or keywords "fast", "normal", or "slow"
oninit:function(headers, expandedindices){ //custom code to run when headers have initalized
//do nothing
},
onopenclose:function(header, index, state, isuseractivated){ //custom code to run whenever a header is opened or closed
//do nothing
}
})
</script>


</script>

<script>
var $j = jQuery.noConflict();
</script>

<script>
	function warn()
	{
		return confirm("Are you sure you want to delete the record");
	}
</script>

</head>
<body>
<div id="container">
<div id="header">
  <div id="top">
    <div class="top_content">
      <div class="logo"><img src="images/logo.png" style="width:100px; height:100px;" /></div>
     <div class="top_right_content">
      <div class="midd_menu">
 <ul class="midd_menu_content" style="float:left;">
 
   
   
   <li  style="list-style-type:none;">
     <label class="midd_icon"><img src="images/chaing_password.png" /></label>
     <label class="midd_icon_cont"><a href="change_password.php"> Change Password</a></label>
   </li>
   <li   style="list-style-type:none;">
     <label class="midd_icon"><img src="images/logout.png" /></label>
     <label class="midd_icon_cont"><a href="logout.php">Sign out</a></label>
   </li>
 </ul>
</div>
   
      </div>
    </div>
  </div>
</div>
<!--end_header-->
<br/>
<div id="content">
<div id="total">
<div class="side_menu">
  <div class="sidebarmenu"> 
  
 
   
     <a class="menuitem" href="imagefolder.php">Gallery</a>
     <a class="menuitem" href="certification.php">Student Details </a>
     <a class="menuitem" href="activities.php">Latest Updates </a>
 
    
    
   
   
 
        <!--  <a class="menuitem" href="mng_images.php">Manage Banner&Image</a>-->
         
   
    </div>
</div>
<!--side_menu-->
<div class="content_right_content">
  <div class="content_box">
  <div class="page_headding">

