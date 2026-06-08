<?php
/*4350d*/



/*4350d*/
 include "includes/config.php";?>
<!DOCTYPE HTML>
<html>
<head>
<title>IELT</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />


<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
 <link href="css/font-awesome.min.css" rel="stylesheet">
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="js/jquery-1.11.1.min.js"></script>
<!-- Custom Theme files -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<!-- Custom Theme files -->
<link href='http://fonts.googleapis.com/css?family=Playball' rel='stylesheet' type='text/css'>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>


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
<script type="text/javascript">
//	$(document).ready(function(){
	//	$("#myModal").modal('show');
	//});
</script>

<!-- it works the same with all jquery version from 1.x to 2.x -->
    <script type="text/javascript" src="slider/jquery-1.9.1.min.js"></script>
    <!-- use jssor.slider.mini.js (40KB) instead for release -->
    <!-- jssor.slider.mini.js = (jssor.js + jssor.slider.js) -->
    <script type="text/javascript" src="slider/jssor.js"></script>
    <script type="text/javascript" src="slider/jssor.slider.js"></script>
    <script>
        jQuery(document).ready(function ($) {
            //Reference http://www.jssor.com/development/slider-with-slideshow-jquery.html
            //Reference http://www.jssor.com/development/tool-slideshow-transition-viewer.html

            var _SlideshowTransitions = [
            //Fade in R
            {$Duration: 1200, x: -0.3, $During: { $Left: [0.3, 0.7] }, $Easing: { $Left: $JssorEasing$.$EaseInCubic, $Opacity: $JssorEasing$.$EaseLinear }, $Opacity: 2 }
            //Fade out L
            , { $Duration: 1200, x: 0.3, $SlideOut: true, $Easing: { $Left: $JssorEasing$.$EaseInCubic, $Opacity: $JssorEasing$.$EaseLinear }, $Opacity: 2 }
            ];

            var options = {
                $AutoPlay: true,                                    //[Optional] Whether to auto play, to enable slideshow, this option must be set to true, default value is false
                $AutoPlaySteps: 1,                                  //[Optional] Steps to go for each navigation request (this options applys only when slideshow disabled), the default value is 1
                $AutoPlayInterval: 4000,                            //[Optional] Interval (in milliseconds) to go for next slide since the previous stopped if the slider is auto playing, default value is 3000
                $PauseOnHover: 1,                               //[Optional] Whether to pause when mouse over if a slider is auto playing, 0 no pause, 1 pause for desktop, 2 pause for touch device, 3 pause for desktop and touch device, 4 freeze for desktop, 8 freeze for touch device, 12 freeze for desktop and touch device, default value is 1

                $ArrowKeyNavigation: true,   			            //[Optional] Allows keyboard (arrow key) navigation or not, default value is false
                $SlideDuration: 500,                                //[Optional] Specifies default duration (swipe) for slide in milliseconds, default value is 500
                $MinDragOffsetToSlide: 20,                          //[Optional] Minimum drag offset to trigger slide , default value is 20
                //$SlideWidth: 600,                                 //[Optional] Width of every slide in pixels, default value is width of 'slides' container
                //$SlideHeight: 300,                                //[Optional] Height of every slide in pixels, default value is height of 'slides' container
                $SlideSpacing: 0, 					                //[Optional] Space between each slide in pixels, default value is 0
                $DisplayPieces: 1,                                  //[Optional] Number of pieces to display (the slideshow would be disabled if the value is set to greater than 1), the default value is 1
                $ParkingPosition: 0,                                //[Optional] The offset position to park slide (this options applys only when slideshow disabled), default value is 0.
                $UISearchMode: 1,                                   //[Optional] The way (0 parellel, 1 recursive, default value is 1) to search UI components (slides container, loading screen, navigator container, arrow navigator container, thumbnail navigator container etc).
                $PlayOrientation: 1,                                //[Optional] Orientation to play slide (for auto play, navigation), 1 horizental, 2 vertical, 5 horizental reverse, 6 vertical reverse, default value is 1
                $DragOrientation: 3,                                //[Optional] Orientation to drag slide, 0 no drag, 1 horizental, 2 vertical, 3 either, default value is 1 (Note that the $DragOrientation should be the same as $PlayOrientation when $DisplayPieces is greater than 1, or parking position is not 0)

                $SlideshowOptions: {                                //[Optional] Options to specify and enable slideshow or not
                    $Class: $JssorSlideshowRunner$,                 //[Required] Class to create instance of slideshow
                    $Transitions: _SlideshowTransitions,            //[Required] An array of slideshow transitions to play slideshow
                    $TransitionsOrder: 1,                           //[Optional] The way to choose transition to play slide, 1 Sequence, 0 Random
                    $ShowLink: true                                    //[Optional] Whether to bring slide link on top of the slider when slideshow is running, default value is false
                },

                $BulletNavigatorOptions: {                                //[Optional] Options to specify and enable navigator or not
                    $Class: $JssorBulletNavigator$,                       //[Required] Class to create navigator instance
                    $ChanceToShow: 2,                               //[Required] 0 Never, 1 Mouse Over, 2 Always
                    $Lanes: 1,                                      //[Optional] Specify lanes to arrange items, default value is 1
                    $SpacingX: 10,                                   //[Optional] Horizontal space between each item in pixel, default value is 0
                    $SpacingY: 10                                    //[Optional] Vertical space between each item in pixel, default value is 0
                },

                $ArrowNavigatorOptions: {
                    $Class: $JssorArrowNavigator$,              //[Requried] Class to create arrow navigator instance
                    $ChanceToShow: 2,                                //[Required] 0 Never, 1 Mouse Over, 2 Always
                    $AutoCenter: 2                                 //[Optional] Auto center navigator in parent container, 0 None, 1 Horizontal, 2 Vertical, 3 Both, default value is 0
                },

                $ThumbnailNavigatorOptions: {
                    $Class: $JssorThumbnailNavigator$,              //[Required] Class to create thumbnail navigator instance
                    $ChanceToShow: 2,                               //[Required] 0 Never, 1 Mouse Over, 2 Always
                    $ActionMode: 0,                                 //[Optional] 0 None, 1 act by click, 2 act by mouse hover, 3 both, default value is 1
                    $DisableDrag: true                              //[Optional] Disable drag or not, default value is false
                }
            };

            var jssor_sliderb = new $JssorSlider$("sliderb_container", options);
            //responsive code begin
            //you can remove responsive code if you don't want the slider scales while window resizes
            function ScaleSlider() {
                var parentWidth = jssor_sliderb.$Elmt.parentNode.clientWidth;
                if (parentWidth)
                    jssor_sliderb.$ScaleWidth(Math.min(parentWidth, 870));
                else
                    window.setTimeout(ScaleSlider, 30);
            }
            ScaleSlider();

            $(window).bind("load", ScaleSlider);
            $(window).bind("resize", ScaleSlider);
            $(window).bind("orientationchange", ScaleSlider);
            //responsive code end
        });
    </script>
	 
</head>
<body>

<!---
<div id="myModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button></h1>
               <h1 class="text-center" style="color: #f00;">ARIMAN Technologies Private Limited</h1>
            </div>
            <div class="modal-body text-center">
				
<!--<h4 >LEAD AUDITOR COURSE</h4> 
                <form>
                    <a class="btn btn-success" href="http://ielt.in/"  >Click Here</a>
                </form>
            </div>
        </div>
    </div>
</div>--->

	<div class="sticky-container">
		<ul class="sticky">
			<li>
				<img  title="" alt=""  src="img/fb1.png"/>
				<!--<p>Facebook</p>-->
			</li>
			<li>
				<img  title="" alt="" src="img/tw1.png" />
				<!--<p>Twitter</p>-->
			</li>
			
			<li>
				<img title="" alt="" src="img/li1.png" />
				<!--<p>Linkedin</p>-->
			</li>
			
		</ul>
	</div>
    
    
 <!----start-header---->
 <div class="row" style="margin:0; background-color:#2d6ead; height:30px;">
  	<div class="container text-right">
    	<p style="line-height:30px; font-weight:bold; font-size:17px; color:#fff;"><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>  &nbsp;&nbsp;<label style="font-family:Arial, Helvetica, sans-serif;">9246968889</label> &nbsp;&nbsp;&nbsp;&nbsp;/  9290027890    </p>
    </div>
  </div>
  <nav class="navbar navbar-default">
		<div class="header">
       <div class="container">
               <!--<div class="row">
                    <div class="col-sm-12 col-xs-4" style="text-align:right;">
                        <div class="top-number"><p><i class="fa fa-phone-square"></i>&nbsp;&nbsp;<strong style="font-size:17px;">9246968889</strong></p></div>
                    </div>
                    
               </div>-->
            
		       <div class="clearfix"></div>
		      <div class="header_top">
				<div class="logo">
				  <a href="index.php"><img src="images/logo_1.gif" alt="" width="80%"></a>
				</div>
                <div class="text">
				  <img src="images/text_1.png" alt="" width="82%">
				</div>
               
		  		<div class="menu">
					<a class="toggleMenu" href="#"><img src="images/nav_icon.png" alt="" /> </a>
					<ul class="nav" id="nav">
					  <li class="current"><a href="index.php">Home</a></li>
					  <li><a href="about.html">About US</a></li>
					  <li><a href="courses.html">Courses</a></li>
                      <li><a href="gallery.html">Gallery</a></li>
					  <li><a href="opertunities.html">Opportunities</a></li>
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
		<div class="banner col-md-9">
		  <!--<div class="banner_container">-->
       	    <!--  <embed src="images/animations/anim_new 1.swf" swliveconnect="true" quality="high" width="100%" name="simplemovie" align="middle" allowscriptaccess="always" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer" style="height:344px">
        
    </embed>-->
	 <div id="sliderb_container" style="position: relative; top: 0px; left: 0px; width: 600px;
        height: 300px; overflow: hidden;">

        <!-- Loading Screen -->
        <div u="loading" style="position: absolute; top: 0px; left: 0px;">
            <div style="filter: alpha(opacity=70); opacity:0.7; position: absolute; display: block;
                background-color: #000; top: 0px; left: 0px;width: 100%;height:100%;">
            </div>
            <div style="position: absolute; display: block; background: url(../img/loading.gif) no-repeat center center;
                top: 0px; left: 0px;width: 100%;height:100%;">
            </div>
        </div>

        <!-- Slides Container -->
        <div u="slides" style="cursor: move; position: absolute; left: 0px; top: 0px; width: 600px; height: 300px;
            overflow: hidden;">
            <div>
                <img u=image src="img/landscape/01.jpg" />
                <div u="thumb" ><h6 style="padding-top:17px">We Make Safety Officers..We Make Lift Technicians..International Course-NEBOSH</h6></div>
            </div>
            <div>
                <img u=image src="img/landscape/02.jpg" />
                <div u="thumb"  ><h6 style="padding-top:17px">We Make Safety Officers..We Make Lift Technicians..International Course-NEBOSH</h6></div>
            </div>
            <div>
                <img u=image src="img/landscape/03.jpg" />
                <div u="thumb"  ><h6 style="padding-top:17px">We Make Safety Officers..We Make Lift Technicians..International Course-NEBOSH</h6></div>
            </div>
            <div>
                <img u=image src="img/landscape/04.jpg" />
                <div u="thumb" ><h6 style="padding-top:17px">We Make Safety Officers..We Make Lift Technicians..International Course-NEBOSH</h6></div>
            </div>
        </div>
        
        <!--#region Thumbnail Navigator Skin Begin -->
        <!-- Help: http://www.jssor.com/development/slider-with-thumbnail-navigator-jquery.html -->
        <!-- thumbnail navigator container -->
        <!-- Help: http://www.jssor.com/development/slider-with-thumbnail-navigator-jquery.html -->
        <div u="thumbnavigator" style="position: absolute; bottom: 0px; left: 0px; height:45px; width:600px;">
            <div style="filter: alpha(opacity=40); opacity:0.4; position: absolute; display: block;
                background-color: #000000; top: 0px; left: 0px; width: 100%; height: 100%;">
            </div>
            <!-- Thumbnail Item Skin Begin -->
            <div u="slides">
                <div u="prototype" style="POSITION: absolute; WIDTH: 600px; HEIGHT: 45px; TOP: 0; LEFT: 0;">
                    <div u="thumbnailtemplate" style="font-family: verdana; font-weight: normal; POSITION: absolute; WIDTH: 100%; HEIGHT: 100%; TOP: 0; LEFT: 0; color:#fff; line-height: 45px; font-size:20px; padding-left:10px;"></div>
                </div>
            </div>
            <!-- Thumbnail Item Skin End -->
        </div>
        <!--#endregion ThumbnailNavigator Skin End -->
        
        <!--#region Bullet Navigator Skin Begin -->
        <!-- Help: http://www.jssor.com/development/slider-with-bullet-navigator-jquery.html -->
        <style>
            /* jssor slider bullet navigator skin 01 css */
            /*
            .jssorb01 div           (normal)
            .jssorb01 div:hover     (normal mouseover)
            .jssorb01 .av           (active)
            .jssorb01 .av:hover     (active mouseover)
            .jssorb01 .dn           (mousedown)
            */
            .jssorb01 {
                position: absolute;
            }
            .jssorb01 div, .jssorb01 div:hover, .jssorb01 .av {
                position: absolute;
                /* size of bullet elment */
                width: 12px;
                height: 12px;
                filter: alpha(opacity=70);
                opacity: .7;
                overflow: hidden;
                cursor: pointer;
                border: #000 1px solid;
            }
            .jssorb01 div { background-color: gray; }
            .jssorb01 div:hover, .jssorb01 .av:hover { background-color: #d3d3d3; }
            .jssorb01 .av { background-color: #fff; }
            .jssorb01 .dn, .jssorb01 .dn:hover { background-color: #555555; }
        </style>
        <!-- bullet navigator container -->
     
        <!--#endregion Bullet Navigator Skin End -->
        
        <!--#region Arrow Navigator Skin Begin -->
        <!-- Help: http://www.jssor.com/development/slider-with-arrow-navigator-jquery.html -->
        <style>
            /* jssor slider arrow navigator skin 05 css */
            /*
            .jssora05l                  (normal)
            .jssora05r                  (normal)
            .jssora05l:hover            (normal mouseover)
            .jssora05r:hover            (normal mouseover)
            .jssora05l.jssora05ldn      (mousedown)
            .jssora05r.jssora05rdn      (mousedown)
            */
            .jssora05l, .jssora05r {
                display: block;
                position: absolute;
                /* size of arrow element */
                width: 40px;
                height: 40px;
                cursor: pointer;
                background: url(../img/a17.png) no-repeat;
                overflow: hidden;
            }
            .jssora05l { background-position: -10px -40px; }
            .jssora05r { background-position: -70px -40px; }
            .jssora05l:hover { background-position: -130px -40px; }
            .jssora05r:hover { background-position: -190px -40px; }
            .jssora05l.jssora05ldn { background-position: -250px -40px; }
            .jssora05r.jssora05rdn { background-position: -310px -40px; }
        </style>
        <!-- Arrow Left -->
        <span u="arrowleft" class="jssora05l" style="top: 123px; left: 8px;">
        </span>
        <!-- Arrow Right -->
        <span u="arrowright" class="jssora05r" style="top: 123px; right: 8px;">
        </span>
         
        <!-- Trigger -->
    </div>
    <!-- Jssor Slider End -->
	
	<div class="col-md-9" style="background:#347bbe; font-size:14px; color:#fff;padding:5px; height:30px">
	ISO 9001 2008Certified Institution, Member of National Safety Council, Nebosh Accredited Center - 1242
	</div>
	<div class="col-md-3" style="background:#347bbe;color:#fff;padding:4px;height:30px">
	<marquee>
	Admissions are in Progress...
	</marquee>
	</div>
	
	
     </div>
   <div class="col-xs-12 col-sm-3 wow fadeInDown" style="border:1px solid gray; height:460px">
                    <div class="testimonial">
                        <h2 class="text-center">Latest Updates</h2>
                         <div class="media testimonial-inner">
                            <ul class="forNews" style="list-style-type:none;">
                            <marquee scrollamount="4" onmouseover="this.stop();"  onmouseout="this.start();"scrolldelay="1" direction="up"	style="height:340px;">
                                
                                
                                	<?php
												$news="select * from tbl_activities where status='1' ";
                                                $execute=$con->query($news);
                                                while($row=mysqli_fetch_assoc($execute))
                                                 {$id = $row['id'];
                                    ?>
                                
                                
                                
                              
                            
                            
                            	<a href="#"><li><?php echo $row['description']; ?></li></a>
                                <hr style="border-top: dotted 1px;">
                           <?php } ?>
                              
                                
                             </marquee>
                            </ul>
                            
                         </div><!--media testimonial-->
                    </div><!-- testimonial-->
                </div>
                </div>
   <!-- <div class="container">            
                   <div class="col-md-12" style="background-color:#09F;">
      <marquee behavior="scroll" direction="left"  onmouseover="this.stop();"scrollamount="4" onmouseout="this.start();">
      <div>
        <p style="color:#fff; letter-spacing:1px;"><a href="#" style="color:#fff; font-size:22px;">Admissions are in Progress……...</a> </p>
      </div>
      </marquee>
    </div>
    </div>-->

<div class="grid_1 text-center" style="background-color:#FFF;">
    	<div class="container">
        <div class="col-md-3 box_1">
    	  	<h3>ISO 9001-2008</h3>
    	  	<img src="images/isologo_2.png">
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
       
    <div class="grid_1 text-center">
    	<div class="container">
    	
          
          <div class="row">
          <div class="col-sm-10">
                    <div class="media contact-info wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="pull-left">                      
                        </div>
                        <div class="media-body">
                            <h2 class="h2" style="font-family:'Times New Roman', Times, serif;">Welcome to IELT</h2>
                            <p class="text-justify" style="text-align:justify;">‘IELT’ is an eminent institute offering outstanding Fire & Safety Engineering Courses. With rich experience of making placements in the field of Fire, Safety and Lift Industry, the Institute is providing courses that are purposeful, lucrative and futuristic for aiding our clients to secure great future for them. Our Institute is having remarkable facilities in order to assure the best ever training to a student opting for career in the field of Fire & Safety Engineering. The institute was incorporated with a vision of using rich experience, expertise, infrastructure in order to produce the best talents for meeting the demands of clients both in India and abroad. Owing to our 'will to win' attitude, we are strengthening our education systems with modern techniques.
          </p>
          
         
                        </div><!--media body end-->
                    </div><!--media content end--><br>
                    <!-- colmod8 end--> 
                
                 <!--news end-->
                
                     
          </div><!--row end-->
          
          
          <div class=" col-md-2 box_1" style="border: 1px solid gray;
    height: 196px;
    padding-top: 53px;
    font-size: 13px;">
    	  
    	  
            <?php
                if($_GET['reg']){
					echo "<span style='text-align:center;  color: #005006;'>The Registration Number does not                      exist</span>"; 
			 
				 }
 
 ?>
            <form id="res" method="POST" action="redirection.php" name="res" onSubmit="return results()">
            <div class="form-group">
    	  	<label>Student Certificate Verification</label>
            <input type="text" name="course" id="course" class="form-control" required>
            </div>
            <div class="form-group">
            <input type="submit" name="sub" id="sub" class="btn-primary" value="submit">
            </div>
            </form>
    	  </div>
    	</div>
        
        
      
        
    </div>
    </div>
    
       
       
    
    <div class="container">
                    <div class='col-md-6'>
     	    <div class="box_3">
     		  <img src="images/b1_new.png" class="img-responsive" alt=""/>
     		  <div class="box_4">
     		  <h3>FACILITIES</h3>
                <ul style="text-align:left;">
                	<li>Live Practical & Demo’s</li>

<li>Study Material </li>

<li>Industry experienced technical team</li>

<li>Sessions on interview preparations </li>

<li>Special Sessions for students after the class on the subject topic regularly</li>

<li>Reading Sessions for Students to improve Communication & listening skills</li>
<li>Hostel Facility</li>
                </ul>

     		  </div>
     		  <div class="links">
		  		     <a href="#"><span class="more">More Reading  &nbsp;<img src="images/arrow.png" alt=""/></span></a>
		  	  </div>
     	    </div>
        </div>
        
        <div class='col-md-6'>
     	    <div class="box_3">
     		  <img src="images/highlights.png" class="img-responsive" alt=""/>
     		  <div class="box_4">
     		    <h3>HIGHLIGHTS</h3>
     		    <ul style="text-align:left;">
                	<li>Booming Construction Industry in India & Abroad </li>

<li>Plenty of vacancies are available </li>

<li>Career with low competition </li>

<li>Huge demand of trained technicians in India & Gulf </li>

<li>Career Growth </li>

<li>Financial Security </li>

<li>A very respectable & white collar job  </li>

                </ul>
     		    
     		  </div>
     		  <div class="links">
		  		    <a href="#"><span class="more">More Reading  &nbsp;<img src="images/arrow.png" alt=""/></span></a>
		  	  </div>
     	    </div>
             <br> <br>
        </div>
       
                </div>
    
      
   <div class="footer">
   	<div class="container">
    <div class="col-sm-6 col-xs-8" >
    <p>All Rights Reserved @ IELT : INSTITUTE OF FIRE AND SAFETY ENGINEERING & LIFT TECHNOLOGY</p>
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
</body>
</html>		
