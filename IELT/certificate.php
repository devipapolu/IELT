<?php include "includes/config.php";?>
<script>
function results()
{
 var regNum =/^[0-9\-]+$/;

	
	if(document.res.course.value=="")
	{
		alert("Please enter your Registration number.\n")
		document.res.course.focus();
		return false;
	}
	
		if(document.res.course.value!="")
	  {
		  var y = document.res.course.value;
	   
	        if(isNaN(y)||y.indexOf(" ")!=-1)
	          {
		       alert("Registration Number contatins only numeric values")
		       return false;
	          }
	  	
	  }
	
	
	
	
}


</script>
<!DOCTYPE HTML>
<html>
<head>
<title>IELT</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />


<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
 <link href="css/font-awesome.min.css" rel="stylesheet">
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="js/jquery-1.11.1.min.js"></script>
<!-- Custom Theme files -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<!-- Custom Theme files -->
<link href='http://fonts.googleapis.com/css?family=Playball' rel='stylesheet' type='text/css'>

<!----start-top-nav-script---->
		<script>
			$(function() {
				var pull 		= $('#pull');
					menu 		= $('nav ul');
					menuHeight	= menu.height();
				$(pull).on('click', function(e) {
					e.preventDefault();
					menu.slideToggle();
				});
				$(window).resize(function(){
	        		var w = $(window).width();
	        		if(w > 320 && menu.is(':hidden')) {
	        			menu.removeAttr('style');
	        		}
	    		});
			});
		</script>
		<!----//End-top-nav-script---->
<script src="js/jquery.easydropdown.js"></script>
<!----- start-Share-instantly-slider---->
					 <!-- Prettify -->
						<link href="css/owl.carousel.css" rel="stylesheet">
					    <script src="js/owl.carousel.js"></script>
					    <script>
						    $(document).ready(function() {
						      $("#owl-demo , #owl-demo1").owlCarousel({
						        items : 1,
						        lazyLoad : true,
						        autoPlay : true,
						      });
						    });
					    </script>
					    <script>
						    $(document).ready(function() {
						      $("#owl-demo3").owlCarousel({
						        items : 4,
						        lazyLoad : true,
						        autoPlay : true,
						        navigation: false,
						        pagination: false,
						      });
						    });
					    </script>
					<!----- //End-Share-instantly-slider---->
<script type="text/javascript" src="js/hover_pack.js"></script>
<!-- Event snippet for Lead - submit form conversion page --> <script> gtag('event', 'conversion', {'send_to': 'AW-667478499/v7J9CJq8usoBEOPTo74C'}); </script></head>
<body>

	<div class="sticky-container">
		<ul class="sticky">
			<li>
				<img width="32" height="32" title="" alt="" src="img/fb1.png" />
				<p>Facebook</p>
			</li>
			<li>
				<img width="32" height="32" title="" alt="" src="img/tw1.png" />
				<p>Twitter</p>
			</li>
			
			<li>
				<img width="32" height="32" title="" alt="" src="img/li1.png" />
				<p>Linkedin</p>
			</li>
			
		</ul>
	</div>
    
    
 <!----start-header---->
 <div class="row" style="margin:0; background-color:#2d6ead; height:30px;">
  	<div class="container text-right">
    	<p style="line-height:30px; font-weight:bold; font-size:17px; color:#fff;"><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>  &nbsp;&nbsp;<label style="font-family:Arial, Helvetica, sans-serif;"><a href="tel:9290027890" style="color:#fff !important">9290027890 &nbsp;&nbsp;/ &nbsp;&nbsp 9246968889</a></label> &nbsp;&nbsp;&nbsp;&nbsp;</p>
    </div>
  </div>
  <nav class="navbar navbar-default">
		<div class="header">
       <div class="container">
               <!--<div class="row">
                    <div class="col-sm-12 col-xs-4" style="text-align:right;">
                        <div class="top-number"><p><i class="fa fa-phone-square"></i>&nbsp;&nbsp;<strong style="font-size:17px;"><a href="tel:9290027890" style="color:#fff !important">9290027890 &nbsp;&nbsp;/ &nbsp;&nbsp 9246968889</a></strong></p></div>
                    </div>
                    
               </div>-->
            
		       <div class="clearfix"></div>
		      <div class="header_top">
				<div class="logo">
				  <a href="index.php"><img src="images/logo_1.png" alt="" ></a>
				</div>
                <div class="text">
				 <a href="index.php"> <img src="images/text_1.png" alt="" width="75%"></a>
				</div>
               
		  		<div class="menu">
					<a class="toggleMenu" href="#"><img src="images/nav_icon.png" alt="" /> </a>
					<ul class="nav" id="nav">
					  <li class="current"><a href="index.php">Home</a></li>
					  <li><a href="about.html">About US</a></li>
					  <li><a href="courses.html">Courses</a></li>
                      <li><a href="gallery.html">Gallery</a></li>
					  <li><a href="opertunities.html">Oportunities</a></li>
					  <li><a href="placements.html">placements</a></li>
					  <li><a href="contact.html">Contacts</a></li>								
					</ul>
					<script type="text/javascript" src="js/responsive-nav.js"></script>
				</div>							
	  			<div class="clearfix"> </div>
			    <!----//End-top-nav---->
			 </div>
			</div>
		</div>
		<!----//End-header---->
       
       </div>
       </nav>
       
       <div class="container">
          
          <div class="row">
        
                    
                            <h2 class="h2">ONLINE RESULTS</h2>
                       <div style="width: 100%;
    height: auto;
    overflow: hidden;
    background:rgba(226, 217, 192, 0.5);
    margin: auto;
    padding: 50px 50px 55px 110px;
    border-radius: 5px;
    border: 4px solid #3C599F;">	      
    <h1 style="text-align:left; >IELT Education</h1>
    
    <h4 style="text-align:left;  color:#F90;">Online Certification</h4> 
    <h4 style="text-align: left; padding-left: 0px; color: #41940F;">Congratulations!!</h4>
             
           <?php
		        

			
				 $query="SELECT * FROM tbl_certificate WHERE  random = ".$_GET['reg'];
				 $result=$con->query($query);
		         $certificatefetch=mysqli_fetch_assoc($result);
		       ?>  
			
              <table style="width:70%; float:left;margin-top: 23px;font-size: 20px;">
             <tr class="one">
                <td><strong>Name</strong></td>
                <td><?php echo $certificatefetch['name']; ?></td>
                
            </tr>
            
           <tr class="two">
                <td><strong>Father Name</strong></td>
                <td><?php echo $certificatefetch['father_name']; ?></td>
               
           
           </tr>
           
           <tr class="one">
                 <td><strong>Grade</strong></td>
                 <td><?php echo $certificatefetch['grade']; ?></td>
                
           
           </tr>
           
           <tr class="two">
                 <td><strong>Registration Number</strong></td>
                 <td><?php echo $certificatefetch['registration']; ?></td>
                 
           
           </tr>
           
           
           <tr class="one">
                 <td><strong>Name of the Course</strong></td>
                 <td><?php echo $certificatefetch['course_name']; ?></td>
                
           
           </tr>
           
            <tr class="two">
                 <td><strong>Duration of the Course</strong></td>
                 <td><?php echo $certificatefetch['months']; ?></td>
                 
           
           </tr>
           
             
              <tr class="two text-center" >
                  <br>
                 <td><span style="color:red;"><strong><?php echo $certificatefetch['details']; ?></strong></span></td>
                 
           
           </tr>
          </table>
          
           <aside class="certificatinimage"><img      src="images/<?php echo $certificatefetch['image']; ?>" width="150" height="160" style="float:left; border-radius:3px;"></aside>
             
             
            
    </div>      
      
       

     </div>    
      </div>

<div class="grid_1 text-center" style="background-color:#FFF;">
    	<div class="container">
        <div class="col-md-3 box_1">
    	  	<h3>ISO 9001-2008</h3>
    	  	<img src="images/isologo_1.png" width="160">
    	  </div>
    	  <div class="col-md-3 box_1">
    	    <h3>NEBOSH</h3>
    	  	<img src="images/nebosh.png">
    	  </div>
          <div class="col-md-3 box_1">
    	    <h3>PRODUCT MEMBER</h3>
    	  	<img src="images/product.png">
    	  </div>
           <div class="col-md-3 box_1">
    	    <h3></h3>
    	  	<a href="http://www.oasisinstitutes.com/"><img src="images/oasis.png"></a>
    	  </div>
          
        </div>
        
        
 </div>
       
 
    
         
                     
       
    
   <div class="footer">
   	<div class="container">
    <div class="col-sm-6 col-xs-8" >
    <p>All Rights Reserved @ IELT</p>
    </div>
    <div class="col-sm-6 col-xs-8" style="text-align:center;">
    <ul class="banner_box">
    		 <li class="box_but"><a href="images/Brochure.pdf" title="Brochure" class="btn1 btn1-primary1" target="_self">Download Brochure</a></li>
    		   <div class="clearfix"> </div>
    		</ul>
            </div>
      	</div>
    </div>
   </div>
   <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/58da3c6bf7bbaa72709c2ce8/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
<!-- Global site tag (gtag) - Google Ads: 667478499 --> <amp-analytics type="gtag" data-credentials="include"> <script type="application/json"> { "vars": { "gtag_id": "AW-667478499", "config": { "AW-667478499": { "groups": "default" } } }, "triggers": { } } </script> </amp-analytics>
</body>
</html>		