<?php 
 
$localhost 	= "184.168.100.205/admin"; 
$username 	= "ieltnew"; 
$password 	= "nRX72A!lXsT&";
$dbname 	= "raja2121_ieltnew"; 
 
$con = new mysqli($localhost, $username, $password, $dbname); 

if($con->connect_error) {
    die("connection failed : " . $con->connect_error);
} 

 
/* end of file */