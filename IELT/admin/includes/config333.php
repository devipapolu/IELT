<?php

session_start();

error_reporting(E_ALL ^(E_WARNING | E_NOTICE));

$LocalServer=1;

if($LocalServer==1){



	$CONFIG_Server	= "localhost";



	$CONFIG_Database = "raja2121_ielt";



	$CONFIG_User		= "root";



	$CONFIG_Pass		= ""; 



	$CONF_COMPANY	= "http://localhost//admin/";



	$CONF_COMPANY_URL_OUT	= "http://localhost/ielt/admin/";



	$CONF_COMPANY_NAME = "ielt";



	$CONFIG_SERVER_ROOT = $_SERVER['DOCUMENT_ROOT']."/ielt/admin/";



	$CONFIG_URL_CLASS = "http://localhost/ielt/admin/classes/";



	$CONFIG_URL_CONTROLLER = "http://localhost/ielt/admin/controller/";



}

if($LocalServer==2)

{

	$CONFIG_Server	= "localhost";

	$CONFIG_Database = "raja2121_ielt";

	$CONFIG_User		= "root";

	$CONFIG_Pass		= "root";

	$CONF_COMPANY	= "http://ielt/admin/";

	$CONF_COMPANY_URL_OUT	= "http://ielt/admin/";

	$CONF_COMPANY_NAME = "amritha";

	$CONFIG_SERVER_ROOT = $_SERVER['DOCUMENT_ROOT']."/admin/";

	$CONFIG_URL_CLASS = "http://ielt/admin/classes/";

	$CONFIG_URL_CONTROLLER = "http://ielt/admin/controller/";





}



require $CONFIG_SERVER_ROOT."classes/db_connection.class.php";

require $CONFIG_SERVER_ROOT."classes/functions.class.php";

require $CONFIG_SERVER_ROOT."includes/pagedresults.php";

require $CONFIG_SERVER_ROOT."includes/pagedresults1.php";





$fun = new functions;

//$settings=$fun->get_settings();

?>


<?php /*?><?php
session_start();
$LocalServer=1;
error_reporting(E_ALL ^(E_NOTICE | E_WARNING));
if($LocalServer==1){
	$CONFIG_Server= "localhost";
	$CONFIG_Database= "raja2121_itdepot";
	$CONFIG_User= "root";
	$CONFIG_Pass= ""; 
	$CONF_COMPANY	= "http://localhost/ittechdepot.com/admindepot/";
	$CONF_COMPANY_URL_OUT	= "http://localhost/ittechdepot.com/admindepot/";
	$CONF_COMPANY_NAME = "IT TECH DEPOT";
	$CONFIG_SERVER_ROOT = $_SERVER['DOCUMENT_ROOT']."/admindepot/";
	$CONFIG_URL_CLASS = "http://localhost/ittechdepot.com/admindepot/classes/";
	$CONFIG_URL_CONTROLLER = "http://localhost/ittechdepot.com/admindepot/controller/";
}
if($LocalServer==2)
{
	$CONFIG_Server	= "localhost";
	$CONFIG_Database = "raja2121_itdepot";
	$CONFIG_User= "root";
	$CONFIG_Pass= ""; 
	$CONF_COMPANY= "http://localhost/ittechdepot.com/";
	$CONF_COMPANY_URL_OUT= "http://localhost/ittechdepot.com/";
	$CONF_COMPANY_NAME = "IT TECH DEPOT";
	$CONFIG_SERVER_ROOT = $_SERVER['DOCUMENT_ROOT']."/";
	$CONFIG_URL_CLASS = "http://localhost/ittechdepot.com/classes/";
	$CONFIG_URL_CONTROLLER = "http://localhost/ittechdepot.com/controller/";
}
require $CONFIG_SERVER_ROOT."../classes/db_connection.class.php";
require $CONFIG_SERVER_ROOT."classes/functions.class.php";
require $CONFIG_SERVER_ROOT."includes/pagedresults.php";
require $CONFIG_SERVER_ROOT."includes/pagedresults1.php";


$fun = new functions;
//$settings=$fun->get_settings();
?>
<?php */?>