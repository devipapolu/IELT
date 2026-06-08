<?php
include "includes/config.php";
 
//$localhost 	= "184.168.100.205"; 
//$username 	= "ieltnew"; 
//$password 	= "Brihaspathi@123";
//$dbname 	= "raja2121_ieltnew"; 
 
//$con = new mysqli($localhost, $username, $password, $dbname); 

//if($con->connect_error) {
  //  die("connection failed : " . $con->connect_error);
//} 


$id=$_POST['course'];

$query="select * from tbl_certificate WHERE random=" .$id  ;

$result=$con->query("$query");
// {
  //echo "Returned rows are: " . $result -> num_rows;
  
//}
//header("Location:test.php");
if($result -> num_rows== 0){
	
header('Location: index.php?reg=fail');
}
else{
	header("Location:certificate.php?reg='".$id."'");
}

?>