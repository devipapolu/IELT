<?php
	
class db_connection
{
	var $Connection= "";
	var $Db= "";
	var $Close= "";
	var $Error= "";
		
	function db_connection()
	{		
		global $CONFIG_Server;
		global $CONFIG_Database;
		global $CONFIG_User;
		global $CONFIG_Pass;
		// connect to server
		$this->Connection =@mysql_connect($CONFIG_Server,$CONFIG_User,$CONFIG_Pass);
		$this->Db = @mysql_select_db($CONFIG_Database);
		
		if(!$this->Connection)
			$this->Error = "Failed to connect to MySQL server. Check whehter MySQL server is running or not.";			
		elseif(!$this->Db)
			$this->Error = "Failed to select db. Check whether DB ".$this->Database." exists or not.";
			
		if($this->Error)
			$this->db_show_error();
	}
	
	function db_show_error()
	{
		echo '<table width="100%" border="1" cellspacing="2" cellpadding="2">
			  <tr>
			    <td>
			    	<h4> Error: </h4>
			    ';
				if($this->Error)		echo $this->Error;
				if($this->Query)	echo "<br><br> " .$this->Query;
				if(mysql_error())	echo "<br><br> " .mysql_errno($this->Connection). ": " . mysql_error($this->Connection). "\n";	
		    
		echo '</td>
			  </tr>
			</table>';	
		die;
	}
	
	function db_close()
	{
		if($this->Connection)
			$this->Close = @mysql_close($this->Connection);
	}		
}
?>