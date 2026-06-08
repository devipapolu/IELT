<?php include("includes/header.php")?>


<script type="text/javascript" src="js/jquery-1.8.2.js"></script>
<script type="text/javascript" src="js/print.js"></script>
<script type="text/javascript">
$(function() {
$("#hrefPrint").click(function() {
// Print the DIV.
$("#printdiv").print();
return (false);
});
});
</script>
<style>
  .printable {

padding: 100px 10px 10px 20px ;
width:842px;
height:595px;
margin-left:50px;
line-height:2em;



}

</style>
<div class="table_hedding">View Certificate</div>
<div class="table_add"><a href="add_certification.php"><img src="images/add_table.png" /></a></div>
<div class="table_search">
<form method="post" action="<?php echo $_SERVER['PHP_SELF']?>" name="search_frm">
<input name="keyword" type="text" class="ta_ser" />
<input name="input" type="image" class="ta_bu" src="images/search_table_icon.png" />
</form>

</div>

</div>
	<div class="pan_one">
    	<div class="table_continer">
        	<?php if($_SESSION['msg']!=""){ ?>
              <div class="valid_box"> <?php echo $_SESSION['msg'];
                            $_SESSION['msg']="";
                            ?> 
              </div>
            <?php }?>
             <?php	
			   		
			 						
									$sql="select * from tbl_certificate where id=".$_GET['id']."";
								
								  
									$res=mysql_query($sql);
								    $certfetch=mysql_fetch_assoc($res);
									 $certfetch['name'];
									?>
               
                                    
                                    
                                   
            
            
            <form name="product" id="product" method="post" action="controller/product_category_controller.php" onSubmit="return validate_select(this)">  
             <!-- if() {return validate_select(this); }"    -->  
     
     <div id="printdiv" class="printable">                 
                        

		
        <p style="line-height:3em;">
		<img src="images/spacer.gif" width="415" height="3"><br>
		
		<aside style="float:right;"><img src="../images/<?php echo $certfetch['image'];?>" width="100" height="100"  style="border-radius:3px;"/></aside>
		This is to certify Mrs/Miss/Mrs<br />
        
		<strong><?php echo $certfetch['name'];?></strong><br>
        has successfully completed the Diploma Certificate Course in<br />
        <strong><?php echo $certfetch['course_name'];?></strong> <br />
        passed in grade <strong><?php echo $certfetch['grade'];?></strong>&nbsp;&nbsp;subject to successful assignment in training<br />
        period from<strong> <?php echo $certfetch['date_from'];?></strong>&nbsp;&nbsp;to&nbsp;&nbsp;<strong><?php echo $certfetch['date_to'];?></strong> &nbsp; &nbsp;&nbsp;<strong><?php echo $certfetch['months'];?></strong><br />
         Details<strong> <?php echo $certfetch['details'];?></strong>&nbsp;&nbsp;to&nbsp;&nbsp;
        in Microsoftech Computer Education Centre
		
						
		
		<img src="images/spacer.gif" width="415" height="20">
        </p>
	
</center>
</div>  
<a href="#" style="color:#900; float:right; margin-right:450px;" id="hrefPrint"><strong>Print</strong></a>                      
                        
             <div class="table_status">
               <!--<div class="table_status_cont">
                 <select name="work" id="work" class="ta_drop">
                     <option value="" selected="selected">-Choose an Action-</option>
                   <option value="deleteall">Delete</option>
                 </select>
                 <input name="apply" value="apply" type="image" class="app_to" src="images/add_to_select.png" onClick="return check(product,this)" />
               </div>--><div class="page_nation">         
                         <div class="pagination">
      
        </div> 
              </div>
               
         <div class="page_nation">         
                         <div class="pagination">
        </div> 
              </div>
              
              
 

              
              
              
              
              
               
             </div>  
             
                       
           
            </form>
          
            </div>
            
            

<?php include("includes/footer.php")?>


