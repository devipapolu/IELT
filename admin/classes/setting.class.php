<?php
class setting extends functions
{
	function edit($post)  // Edit and update details in database.
	{		
		 extract($post);
	//echo 'hikkk';
		 $sql_edit = "UPDATE tbl_setting SET `company_title`='$company_title',`company_title`='$company_title',`default_email`='$default_email',`mobile`='$mobile',`meta_title`='$meta_title', `meta_desc`='$meta_desc',meta_keywords='$meta_keywords' WHERE setting_id=$id";
			//echo $sql_edit; exit; 
		$result_edit  = mysql_query($sql_edit);
		if(!mysql_error())
		{
			return true;
		}
		else
		{
			return false;
		}
	}
}
?>