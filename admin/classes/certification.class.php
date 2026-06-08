<?php

function gen_ran($digits) 
	{
		$n = "";
  		for ($x = 1; $x <= $digits; $x++)
		 {
  			$n.=mt_rand(0,9);
 	 	}
		return $n;
		
	}
     $codes = gen_ran(8);
	 
class content extends functions
{
	

	
	function add_certification($image,$post)  // Add the user details to the database.
			{
				extract($post);
				$title=$_POST['title'];
				$fname=$_POST['father_name'];
				$grade=$_POST['grade'];
				$reg=$_POST['registration'];
				$course=$_POST['course_name'];
				$datefrom=$_POST['datefrom'];
				$dateto=$_POST['dateto'];
				$months=$_POST['months'];
				$details=$_POST['details'];
			     $codes = gen_ran(8);
				
				$sql_add="INSERT INTO `tbl_certificate` (`name`, `father_name`, `grade`, `registration`, `course_name`, `image`, `date_from`, `date_to`, `months`,`details`,`random`, `status`) VALUES ( '$title', '$fname', '$grade', '$reg', '$course',  '$image', '$datefrom', '$dateto', '$months','$details','$codes', 'y');";
				//echo $sql_add;
				//exit;
		        $res=mysql_query($sql_add);
				if($res)
					{
						return true;
					}
				else
					{
						return false;
					}
	        }
	
	
	 function edit_certification($post,$imagename)  // Add the user details to the database.
		 {
			 
			 extract($post,$pdf);			
			    $title=$_POST['title'];
				$fname=$_POST['father_name'];
				$grade=$_POST['grade'];
				$reg=$_POST['registration'];
				$course=$_POST['course_name'];
				$datefrom=$_POST['datefrom'];
				$dateto=$_POST['dateto'];
				$months=$_POST['months'];
				$details=$_POST['details'];
				$id=$_POST['id'];
				
			 $sql_edit ="update tbl_certificate set name='".$title."', father_name='".$fname."', grade='".$grade."', registration='".$reg."', course_name='".$course."', image='".$imagename."', date_from='".$datefrom."', date_to='".$dateto."',  months='".$months."', details='".$details."' where id=".$id."";
			 $sql_edit;
			 
			 $res=mysql_query($sql_edit) or die(mysql_error());
			if($res)
				{
					return true;
				}
			else
				{
					return false;
				}
		}
	
	function deletecertification($get)  // Delete category letter details from database.
	{
	$sql1=mysql_query("SELECT * FROM `tbl_certificate` WHERE `id`=".$get['id']);
	
	 while($image=mysql_fetch_assoc($sql1)){
			 unlink("../../images/".$image['image'].""); 
	         }
		
	      $sql_delete = "DELETE FROM `tbl_certificate` WHERE `id` =".$get['id']; 
	      mysql_query($sql_delete);
	  

		return true;
	}
	
	
	
	 function certificationstatus($get)  // change the news letter status.
      {
          if($get['status']=="y")
		    {
                $_SESSION["msg"] = " Student details deactivated Successfully.";

                $status = 'n';

            }

         else{

            $_SESSION["msg"] = "Student details activated Successfully.";

            $status = 'y';

           }

           $sql_update = "update  tbl_certificate set status = '$status' where id = $get[id]";

            mysql_query($sql_update);
	  	
            return true;
		}
		
}

?>