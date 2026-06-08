<?php
require_once("db_connection.class.php");
class functions extends db_connection

{

	function get_data($tbl,$sort)
	{
		$sql="SELECT * FROM ".$tbl." WHERE status='Active' ORDER BY $sort ASC";
		$result=mysql_query($sql);
		$data = array();
		while($row=mysql_fetch_assoc($result))
		{
			array_push($data, $row);
		}
		if($data)
		return $data;
		else
		return false;
	}
	
	function get_data1($tbl,$sort)
    {
		$sql="SELECT * FROM ".$tbl." WHERE status='y' ORDER BY $sort ASC";
		$result=mysql_query($sql);
		$data = array();
		while($row=mysql_fetch_assoc($result))
		{
			array_push($data, $row);
		}
		if($data)
		return $data;
		else
		return false;
	}
	
	/*---------is_dynamic menu---------*/
	
	function get_datam1($tbl,$sort)
    {
		$sql="SELECT * FROM ".$tbl." WHERE is_dynamic='n' ORDER BY $sort ASC";
		$result=mysql_query($sql);
		$data = array();
		while($row=mysql_fetch_assoc($result))
		{
			array_push($data, $row);
		}
		if($data)
		return $data;
		else
		return false;
	}
	
	/*----------end--------------*/
	
	
	
	function check_user_login($name)
	{
			$sql="SELECT * FROM `tbl_users` WHERE name = '$name' ";
			$result=mysql_query($sql) or die(mysql_error());
			$num_rows=mysql_num_rows($result);
			if($num_rows>0)
			{
			return true;
			}
			else
			{
			return false;
			}
	}
	function check_user_login1($mail)
	{
			$sql="SELECT * FROM `tbl_users` WHERE email= '$mail' ";
			$result=mysql_query($sql) or die(mysql_error());
			$num_rows=mysql_num_rows($result);
			if($num_rows>0)
			{
			return true;
			}
			else
			{
			return false;
			}
	}

	

	
	
	function encode_pgs($gpc=NULL)

	{

		if($gpc){

			foreach($gpc as $k => $v){

				$gpc[$k] = htmlspecialchars($v, ENT_QUOTES);		

			}

		}

		return $gpc;

	}

	

	function collect_pgs($gpc=NULL)

	{

		if($gpc){

			foreach($gpc as $k => $v){

				$_SESSION[$k] = $v;		

			}

		}

	}	



	function wraptext($str)

	{

		$result = substr($str,0, 150)."...";

		$result = wordwrap($result, 50, "<br />",1);

		return $result;

	}

	

	function wraptext1($str,$len1,$len2)

	{

		$result = substr($str,0,$len1)."...";

		$result = wordwrap($result,$len2, "<br />");

		return $result;

	}

	function wraptext2($str)

	{

		$result = wordwrap($str, 50, "<br />",1);

		return $result;

	}

	

	




	function setsession($values)

	{

		foreach($values as $k => $v){

			$_SESSION["$k"] = $v;

		}

		return true;

	}

	

	function unsetsession($values)

	{

		foreach($values as $v){

			session_unregister($v);

		}

		return true;

	}

	

	function findfilename()

	{

		return basename($_SERVER['REQUEST_URI']);

	}

	

	
	/*

	* Send Email

	*/

	function send_mail($fromname, $fromemail, $toname, $toemail,$bcc="", $subject, $message) 

	{

		 $headers  = "X-Priority: 1\r\n";

		 $headers .= "From: ".$fromname." <".$fromemail.">\r\n";

		 $headers .= "Bcc: <".$bcc.">\r\n";

		 $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";

		 $headers .= "Reply-To: ".$fromname." <".$fromemail.">\r\n";

		 $headers .= "X-Mailer: Linux Server";

		 $email=$toname . "<". $toemail . ">" ;

		 return mail($email, $subject, $message, $headers); 

	}



	/*

	* Random password generation

	*/

	function generatePassword($plength=8,$include_letters=true,$include_capitals=true,$include_numbers=true,$include_punctuation=false)

    {

		

        // First we need to validate the argument that was given to this function

        // If need be, we will change it to a more appropriate value.

        if(!is_numeric($plength) || $plength <= 0)

        {

            $plength = 8;

        }

        if($plength > 32)

        {

            $plength = 32;

        }



        // This is the array of allowable characters.

		$chars = "";



		if ($include_letters == true) { $chars .= 'abcdefghijklmnopqrstuvwxyz'; }

		//if ($include_capitals == true) { $chars .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'; }

		if ($include_capitals == true) { $chars .= 'T'; }

		if ($include_numbers == true) { $chars .= '0123456789'; }

		if ($include_punctuation == true) { $chars .= '`¬£$%^&*()-_=+[{]};:@#~,<.>/?'; }



		// If nothing selected just display 0's

		if ($include_letters == false && $include_capitals == true && $include_numbers == true && $include_punctuation == false) {

			$chars .= '0';

		}



        // This is important:  we need to seed the random number generator

        mt_srand(microtime() * 1000000);



        // Now we simply generate a random string based on the length that was

        // requested in the function argument

        for($i = 0; $i < $plength; $i++)

        {

            $key = mt_rand(0,strlen($chars)-1);

            $pwd = $pwd . $chars{$key};

        }



        // Finally to make it a bit more random, we switch some characters around

        for($i = 0; $i < $plength; $i++)

        {

            $key1 = mt_rand(0,strlen($pwd)-1);

            $key2 = mt_rand(0,strlen($pwd)-1);



            $tmp = $pwd{$key1};

            $pwd{$key1} = $pwd{$key2};

            $pwd{$key2} = $tmp;

        }



        // Convert into HTML

        $pwd = htmlentities($pwd, ENT_QUOTES);



        return $pwd;

    }

	

	function imageResize2($width, $height, $target)

	{

	

	//takes the larger size of the width and height and applies the  formula accordingly...this is so this script will work  

	//dynamically with any size image

	

	if ($width > $height) {

	$percentage = ($target / $width);

	} else {

	$percentage = ($target / $height);

	}

	

	//gets the new value and applies the percentage, then rounds the value

	$width = round($width * $percentage);

	$height = round($height * $percentage);

	

	//returns the new sizes in html image tag format...this is so you can plug this function inside an image tag and just get the

	

	

	return "width=\"$width\" height=\"$height\"";

	

	} 

	function alphasort($filename)

	{

	//echo "srinivas";

		if($_GET['bN']=='All' || $_GET['bN']=='')

		{

		$str = '<a href="'.$filename.'?bN=All&cat_id='.$_GET['cat_id'].'&subcat_id='.$_GET['subcat_id'].'"  class="pageActiveNumber" title="All">All</a> ';

		}

		else

		{

		$str = '<a href="'.$filename.'?bN=All&cat_id='.$_GET['cat_id'].'&subcat_id='.$_GET['subcat_id'].'"  class="alphabet" title="All">All</a> ';

		}

		

		for($a=65;$a<=90;$a++)

		{

			//echo $_GET['bN'];

			

			if($_GET['bN']==chr($a))

			{

			$str .= '<a href="'.$filename.'?bN='.chr($a).'&cat_id='.$_GET['cat_id'].'&subcat_id='.$_GET['subcat_id'].'" class="pageActiveNumber" title="'.chr($a).'">'.chr($a).'</a> ';

			}

			else 

			{

			   $str .= '<a href="'.$filename.'?bN='.chr($a).'&cat_id='.$_GET['cat_id'].'&subcat_id='.$_GET['subcat_id'].'"  class="alphabet" title="'.chr($a).'">'.chr($a).'</a> ';

			}

			

		}

		return $str;

	}


	

	
	function getFieldValuedByPky($tbl,$pkycol,$pkyval,$retfield)
	{
		$sql="SELECT * FROM `$tbl` WHERE `$pkycol` ='$pkyval'";
		$res=mysql_query($sql);
		if(mysql_num_rows($res)>0)
		{
			$row=mysql_fetch_assoc($res);
			if($row["$retfield"] !="")
			{
				return $row["$retfield"];
			}
			else
			{
				return false;
			}
		}
		else
		{
			return false;
		}
	}
	
	
	
	function upload_file($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		$name=$file["name"];

		$name1="'".$name."'";

		$size = getimagesize($tempName);        // Get the actual width/height of the image...

		

		$width = $size[0];

		$height = $size[1];

		function resize($v_pic) {                // This is our main function

				

				$largestside = 180;                        // This is the size of the LARGEST SIZE we want either our width or height to be

				

				if ($width == $height) {                // If the height == width

				$dimensions[0] = $largestside;        // Assign both width and height the value of $largestsize

				$dimensions[1] = $largestside;

				} elseif ($width > $height) {                // If the width is greater than the height

				$divisor = $width / $largestside;

				$height = $height / $divisor;

				$dimensions[0] = $largestsize;        // Assign $largestsize to width

				$dimensions[1] = intval ($height);        // and assign $height a proportionate value to $height

				} elseif ($width < $height) {                // If width is less than height

				$divisor = $height / 180;

				$width = $width / $divisor;

				$dimensions[0] = intval ($width);        // Set width to be proportionate to height

				$dimensions[1] = 120;                // Set height to be $largestsize

				}

				return $dimensions;

		}

		$dimensions = resize($file);   // Here we call our function to get newheight/width for the image.

		

		$new_w = $dimensions[0];

		$new_h = $dimensions[1]; 



		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	

function upload_filenew($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		$name=$file["name"];

		$size = getimagesize($tempName);        // Get the actual width/height of the image...

		

		$width = $size[0];

		$height = $size[1];

		function resize($v_pic) {                // This is our main function

				

				$largestside = 110;                        // This is the size of the LARGEST SIZE we want either our width or height to be

				

				if ($width == $height) {                // If the height == width

				$dimensions[0] = $largestside;        // Assign both width and height the value of $largestsize

				$dimensions[1] = $largestside;

				} elseif ($width > $height) {                // If the width is greater than the height

				$divisor = $width / $largestside;

				$height = $height / $divisor;

				$dimensions[0] = $largestsize;        // Assign $largestsize to width

				$dimensions[1] = intval ($height);        // and assign $height a proportionate value to $height

				} elseif ($width < $height) {                // If width is less than height

				$divisor = $height / 147;

				$width = $width / $divisor;

				$dimensions[0] = intval ($width);        // Set width to be proportionate to height

				$dimensions[1] = 147;                // Set height to be $largestsize

				}

				return $dimensions;

		}

		$dimensions = resize($file);   // Here we call our function to get newheight/width for the image.

		

		$new_w = $dimensions[0];

		$new_h = $dimensions[1]; 

		

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}	

	function upload_file_category($file,$newname,$path)

	{	

		if($newname!="")

		{

		$fullpath=$path.$file["name"];
         //echo $fullpath;exit;
		

		$file_ext = $this->getExtension($fullpath);
        //echo $file_ext;exit;
		

		 $filename =$newname.'.'.$file_ext;

		//$filename =$newname;

		//echo $filename;exit;

		}

		else

		{

			$filename = rand(1000,9999)."_".$file["name"];

		}

		

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		

		$new_w = 270;

		$new_h = 181; 

		
      //echo $UPLOAD_FILE;exit;
		ini_set('memory_limit', '50M');

		if($tempName){
              
			if(move_uploaded_file($tempName, $UPLOAD_FILE))
             
			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;
              //echo $filename;exit;
			}

			else

				return false;

		}

		else{

			return false;

		}

	}
	
	
	function upload_caste_gallery($file,$newname,$path)

	{	

		if($newname!="")

		{

		$fullpath=$path.$file["name"];
         //echo $fullpath;exit;
		

		$file_ext = $this->getExtension($fullpath);
        //echo $file_ext;exit;
		

		 $filename =$newname.'.'.$file_ext;

		//$filename =$newname;

		//echo $filename;exit;

		}

		else

		{

			$filename = rand(1000,9999)."_".$file["name"];

		}

		

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		

		$new_w = 190;

		$new_h = 110; 

		
      //echo $UPLOAD_FILE;exit;
		ini_set('memory_limit', '50M');

		if($tempName){
              
			if(move_uploaded_file($tempName, $UPLOAD_FILE))
             
			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;
              //echo $filename;exit;
			}

			else

				return false;

		}

		else{

			return false;

		}

	}	

	

	function upload_file_banner($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

	//	$target = $path."thumb/";

		

		 

		ini_set('memory_limit', '50M');

		

		//$new_w = 270;

		//$new_h = 181; 

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				//$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}	

	function upload_banner($file, $path)

	{	


		$filename = rand(1000,9999)."_".$file["name"];
		
		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;			

		ini_set('memory_limit', '50M');

		if($tempName){

			if(move_uploaded_file($tempName, $UPLOAD_FILE))
			{
				

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}



	function upload_file_product($file,$newname, $path)

	{	

		if($newname!="")

		{

		$fullpath=$path.$file["name"];

		

		$file_ext = $this->getExtension($fullpath);

		

		 $filename =$newname.'.'.$file_ext;

		

		}

		else

		{

			$filename = rand(1000,9999)."_".$file["name"];

		}

		

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		

		$new_w = 180;

		$new_h = 104; 

		

		ini_set('memory_limit', '50M');

		if($tempName){

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}	

	function createthumb($name,$dest,$target,$new_w,$new_h)
	{ 
		$system=explode(".",$name);

		$filename = $target.$name;

		echo $name,$dest,$target,$new_w,$new_h;exit;

		$name = $dest.$name;

		

		if (preg_match("/pdf|doc|docx/",$system[1])){$src_img=imagecreatefromjpeg($name);}

		if (preg_match("/doc/",$system[1])){$src_img=imagecreatefromgif($name);}

		if (preg_match("/docx/",$system[1])){$src_img=imagecreatefrompng($name);}

		$old_x=imageSX($src_img);

		$old_y=imageSY($src_img);

		if ($old_x > $old_y) 

		{

			$thumb_w=$new_w;

			$thumb_h=$old_y*($new_h/$old_x);

		}

		if ($old_x < $old_y) 

		{

			$thumb_w=$old_x*($new_w/$old_y);

			$thumb_h=$new_h;

		}

		if ($old_x == $old_y) 

		{

			$thumb_w=$new_w;

			$thumb_h=$new_h;

		}

		

		

		$dst_img=ImageCreateTrueColor($thumb_w,$thumb_h);

		

		imagecopyresampled($dst_img,$src_img,0,0,0,0,$thumb_w,$thumb_h,$old_x,$old_y); 

		if (preg_match("/png/",$system[1]))
		{

			imagepng($dst_img,$filename); 

		} elseif (preg_match("/gif/",$system[1]))

		{

			imagegif($dst_img,$filename); 

		} else {

			imagejpeg($dst_img,$filename); 

		}

		//echo $filename; exit;

		imagedestroy($dst_img); 

		imagedestroy($src_img); 

	}

	

	

	

	

function upload_file1($file, $path)

{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		

		

		

		$new_w = 110;

		$new_h = 147; 

		

		

		ini_set('memory_limit', '50M');

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				

				/*$thumb = imagecreate($newwidth, $newheight);

				$source = imagecreatefromjpeg($file);

				

				imagecopyresized($thumb, $source, 0, 0, 0, 0, $new_w, $new_h, $width, $height);*/

				

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	function upload_file_art($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		$new_w = 120;

		$new_h = 115; 

		ini_set('memory_limit', '50M');

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	function upload_file_art1($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		$target = $path."thumb/";

		$new_w = 220;

		$new_h = 215; 

		ini_set('memory_limit', '50M');

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	function upload_file_art12($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		//$target = $path."thumb/";

		$new_w = 120;

		$new_h = 115; 

		ini_set('memory_limit', '50M');

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				//$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	function upload_file2($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];

		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	

		//$target = $path."thumb/";

		$new_w = 95;

		$new_h = 80; 

		ini_set('memory_limit', '50M');

		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				//$this->createthumb($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}

	function getExtension($filename) 

	{

         $i = strrpos($filename,".");

         if (!$i) 

		 { 

		 return ""; 

		 }

         $l = strlen($filename) - $i;

         $ext = substr($filename,$i+1,$l);

         return $ext;

 }
 
 	function deletefile($path,$file)

	{

		$target_path = $path;

		$target_path = $target_path . $file; 

		if(file_exists($target_path)) {

			if(unlink($target_path))

				return true;

			else

				return false;

		}

		return true;

	}

/*---------------uploadigno---------------*/

function upload_ignofile($file, $path)

{

$filename = rand(1000,9999)."_".$file["name"];

$tempName = $file["tmp_name"];

$UPLOAD_FILE = $path."/".$filename;

$name=$file["name"];





if($tempName){
//system("chmod 0777 $UPLOAD_FILE");

if(move_uploaded_file($tempName, $UPLOAD_FILE))

{

return $filename;

}

else

return false;

}

else{

return false;

}

}



function upload_file_staff($file, $path)

	{	

		$filename = rand(1000,9999)."_".$file["name"];
        //echo $filename;echo "shgckj";
		$tempName = $file["tmp_name"];

		$UPLOAD_FILE =  $path."/".$filename;	
       // echo $UPLOAD_FILE; exit;
		$target = $path."thumb/";

		$name=$file["name"];

		$name1="'".$name."'";

		$size = getimagesize($tempName);        // Get the actual width/height of the image...

		

		$width = $size[0];

		$height = $size[1];

		function resize($v_pic) {                // This is our main function

				

				$largestside = 180;                        // This is the size of the LARGEST SIZE we want either our width or height to be

				

				if ($width == $height) {                // If the height == width

				$dimensions[0] = $largestside;        // Assign both width and height the value of $largestsize

				$dimensions[1] = $largestside;

				} elseif ($width > $height) {                // If the width is greater than the height

				$divisor = $width / $largestside;

				$height = $height / $divisor;

				$dimensions[0] = $largestsize;        // Assign $largestsize to width

				$dimensions[1] = intval ($height);        // and assign $height a proportionate value to $height

				} elseif ($width < $height) {                // If width is less than height

				$divisor = $height / 180;

				$width = $width / $divisor;

				$dimensions[0] = intval ($width);        // Set width to be proportionate to height

				$dimensions[1] = 120;                // Set height to be $largestsize

				}

				return $dimensions;

		}

		$dimensions = resize($file);   // Here we call our function to get newheight/width for the image.

		

		$new_w = 195;

		$new_h = 120; 



		if($tempName){

			//system("chmod 7777 $UPLOAD_FILE");

			if(move_uploaded_file($tempName, $UPLOAD_FILE))

			{

				$this->createthumb_staff($filename,$path,$target,$new_w,$new_h);

				return  $filename;

			}

			else

				return false;

		}

		else{

			return false;

		}

	}



function createthumb_staff($name,$dest,$target,$new_w,$new_h) //this function using the cretae the thumb images 
{ 
		$system=explode(".",$name);
		$filename = $target.$name;
		//echo $filename;exit;
		$name = $dest.$name;
		if (preg_match("/jpg|jpeg|JPG|JPEG/",$system[1])){$src_img=imagecreatefromjpeg($name);}
		if (preg_match("/gif|GIF/",$system[1])){$src_img=imagecreatefromgif($name);}
		if (preg_match("/png|PNG/",$system[1])){$src_img=imagecreatefrompng($name);}
		$old_x=imageSX($src_img);
		$old_y=imageSY($src_img);
		if ($old_x > $old_y) 
		{
			$thumb_w=$new_w;
			$thumb_h=$old_y*($new_h/$old_x);
		}
		if ($old_x < $old_y) 
		{
			$thumb_w=$old_x*($new_w/$old_y);
			$thumb_h=$new_h;
		}
		if ($old_x == $old_y) 
		{
			$thumb_w=$new_w;
			$thumb_h=$new_h;
		}
		$dst_img=ImageCreateTrueColor($thumb_w,$thumb_h);
		imagecopyresampled($dst_img,$src_img,0,0,0,0,$thumb_w,$thumb_h,$old_x,$old_y); 
		if (preg_match("/png/",$system[1]))
		{
			imagepng($dst_img,$filename); 
		} elseif (preg_match("/gif/",$system[1]))
		{
			imagegif($dst_img,$filename); 
		} else {
			imagejpeg($dst_img,$filename); 
		}
		//echo $filename; exit;
		imagedestroy($dst_img); 
		imagedestroy($src_img); 
}




/*-------------------end-----------*/



}

?>