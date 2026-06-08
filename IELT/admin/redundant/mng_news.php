<? include("includes/header.php")?>

<div class="table_hedding">Manage News</div>
<div class="table_add"><a href="add_news.php"><img src="images/add_table.png" /></a></div>
<div class="table_search">
<form method="post" action="<?=$_SERVER['PHP_SELF']?>" name="search_frm">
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
             <?			
			 						$keyword=$_POST['keyword'];
									$sql="select * from tbl_news ";
									if($keyword !="")
									{
										$sql.=" where title like '$keyword%' or date like '$keyword%'";
									}
									$sql.=" order by date desc";
								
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
        	
            <th width="18%" class="rounded" scope="col">Title</th>
            <th width="18%" class="rounded" scope="col">Date</th> 
             <th width="10%" class="rounded" scope="col" style="text-align:center;">Details</th>
            <th width="10%" class="rounded" scope="col">Status</th>
            <th width="10%" class="rounded" scope="col">Manage</th>
        </tr>
    </thead>
    <tbody>
    <?php 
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
        	
          		<td><?php echo $row['title']?></td>
              <td><?php echo $row['date']?></td>
               <td class="technology"> <a href="#" >&nbsp;</a></td>    
                           
            <td>
            <? if($row['status']=='y'){
					$img="images/star.png";					
					$title="Active";
				}else{
					$img="images/star_dat.png";					
					$title="inactive";
				}?>
              <a href="controller/news_controller.php?status=<?=$row['status']?>&amp;id=<?=$row['news_id']?>&amp;page=<?=$pg?>" title="<?=$title?>"><img src="<?=$img?>" border="0" /></a>
            
            </td>
            <td><a href="edit_news.php?id=<?=$row['news_id']?>&page=<?=$_GET['page']?>"><img src="images/edite.png" /></a>
              <a href="#"><img src="images/delet.png" border="0" onClick="if(warn()) javascript:window.location='controller/news_controller.php?work=delete&amp;id=<?=$row['news_id']?>&amp;page=<?=$pg?>'" /></a>
              
              </td>

        </tr>
        
        
       <tr class="view">
        <td colspan="6" >
        <div class="thelanguage" style="display:none;">
         	<ul class="order-two">
                    
                     <li class="mi_dite">News  Detail</li>
                   
                  
                             
                              
                            <? if($row['description'] !=""){?>
                            <li>
                                <label class="con_la_one">Description</label>
                              <label class="diveder">:</label>
                             <div class="view_tex"><?=$row['description']?></div>
                            </li >
                            <? }?>
                       </ul>                                                        
        </div>
		</td>
       </tr>
      <?php $count++;}?> 
    </tbody>
</table>
           <div class="table_status">
<div class="page_nation">         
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
            <? } else{?>
              <div class="error_box"> Opps No Record Found </div>
              <? }?>
            </div>
            
            

<?php include("includes/footer.php")?>