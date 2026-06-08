<?php include("includes/header.php")?>

<div class="table_hedding">Online Enquiry Details</div>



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
			 						$keyword=$_POST['keyword'];
									$sql="select * from tbl_offers";
								$sql.=" order by id asc";
								
									$res=mysql_query($sql);
								    $total_records=mysql_num_rows($res);
									$record_per_page=20;
									$scroll=10;
									$sno_11 = 0;
									$page=new Page(); ///creating new instance of Class Page
									$links = "bN=".$_GET['bN'];
									$page->set_qry_string($links);
									$page->set_page_data($_SERVER['PHP_SELF'],$total_records,$record_per_page,$scroll,true,true,true);
									$res = mysql_query($page->get_limit_query($sql));
					// For paging purpose 
									if($_GET['page']=="" || !isset($_GET['page']) || $_GET['page']==0)
										$sno=1;
									else
										$sno = ($record_per_page*$_GET['page'])+1;
									// Check the total records and set the status.
									if($total_records>0)
									{?>
            
            
            <form name="product" id="product" method="post" action="controller/product_category_controller.php" onSubmit="return validate_select(this)">  
             <!-- if() {return validate_select(this); }"    -->  
                       
                        <table border="0" id="rounded-corner" >
    <thead>
    	<tr>
        	
           <th width="18%" class="rounded" style="text-align:center;" scope="col">S.NO</th>
             <th width="18%" class="rounded" style="text-align:center;" scope="col">Name</th>
             <th width="18%" class="rounded" style="text-align:center;" scope="col">Mobile</th>
			 <th width="10%" class="rounded"  style="text-align:center;" scope="col">Interested Course</th>
            <th width="10%" class="rounded" style="text-align:center;"  scope="col">Delete</th>
        </tr>
    </thead>
        
    <tbody>
    
    			<?php 
					$serialno=1;
									while($row = mysql_fetch_array($res))
										{
											$sno_11++;
												  if($row['status']=='y')
												  {
													  $img="images/star_active.png";
													  $title="Active";
												  }
												  else
												  {
													  $img="images/star_deactive.png";
													  $tilte="Deactive";
												  }
												if($_GET['page']=="")
												$pg=0;
												else
												$pg=$_GET['page'];
									
                              
	
	
		
		?>
    	<tr <?php if($count%2==0) echo'class="color"';?>>
        	
          		 <td style="text-align:center;" ><?=$serialno;?></td>
                 <td style="text-align:center;" ><?=$row['name'];?></td>
                 <td style="text-align:center;" ><?=$row['mobile'];?></td> 
                
           <td style="text-align:center;" ><?=$row['course'];?></td> 
            <td style="text-align:center;">
              <a href="#"><img src="images/delet.png" border="0" onClick="if(warn()) javascript:window.location='controller/online_controller.php?work=deletestudent&amp;page=student&amp;id=<?=$row['id']?>'" /></a>
              
              </td>

        </tr>
        
        
       <tr class="view">
        <td colspan="6" >
        <div class="thelanguage" style="display:none;">
         	<ul class="order-two">
                    
                     <li class="mi_dite">Content Detail</li>
                   
                  
                             
                            
                            <? if($row['name'] !=""){?>
                            <li>
                                <label class="con_la_one">Title</label>
                              <label class="diveder">:</label>
                             <div class="view_tex"><?=$row['name']?></div>
                            </li >
                            <? }?>
                            
                             <? if($row['qualification'] !=""){?>
                            <li>
                                <label class="con_la_one">Qualification</label>
                              <label class="diveder">:</label>
                             <div class="view_tex"><?=$row['qualification']?></div>
                            </li >
                            <? }?>
                            
                             <? if($row['designation'] !=""){?>
                            <li>
                                <label class="con_la_one">Designation</label>
                              <label class="diveder">:</label>
                             <div class="view_tex"><?=$row['designation']?></div>
                            </li >
                            <? }?>
                           
                             <? if($row['image'] !=""){?>
                            <li>
                                <label class="con_la_one">Photo</label>
                              <label class="diveder">:</label>
                             <img src="../images/<?=$row['image']?>" width="100" height="100" />
                            </li >
                            <? }?>
                            
                            
                             <? if($row['content'] !=""){?>
                            <li>
                                <label class="con_la_one">Description</label>
                              <label class="diveder">:</label>
                             <div class="view_tex"><?=$row['content']?></div>
                            </li >
                            <? }?>
                                          
                       </ul>                                                        
        </div>
		</td>
       </tr>
       
            
      <?php $count++;
	  $serialno++;}?> 
    </tbody>
</table>
                        
                        
             <div class="table_status">
               <!--<div class="table_status_cont">
                 <select name="work" id="work" class="ta_drop">
                     <option value="" selected="selected">-Choose an Action-</option>
                   <option value="deleteall">Delete</option>
                 </select>
                 <input name="apply" value="apply" type="image" class="app_to" src="images/add_to_select.png" onClick="return check(product,this)" />
               </div>--><div class="page_nation">         
                         <div class="pagination">
        <?php 
							echo $page->get_prev_page_nav("&#171; ");
							echo $page->get_number_page_nav();
							echo $page->get_next_page_nav(" &#187;");
		
		?>
        </div> 
              </div>
               
         <div class="page_nation">         
                         <div class="pagination">
        </div> 
              </div>
              
              
 

              
              
              
              
              
               
             </div>  
             
                       
           
            </form>
            <?php } else{?>
              <div class="error_box"> Opps No Record Found </div>
              <?php }?>
            </div>
            
            

<?php include("includes/footer.php")?>


