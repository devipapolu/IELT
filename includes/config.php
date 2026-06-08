<?php 
 
$localhost 	= "184.168.100.205"; 
$username 	= "ieltnew"; 
$password 	= ".%Z~pzx~Y)Ug";
$dbname 	= "raja2121_ieltnew"; 
 
$con = new mysqli($localhost, $username, $password, $dbname); 

if($con->connect_error) {
    die("connection failed : " . $con->connect_error);
} 

 
/* end of file */