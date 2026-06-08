<?php
require_once('phpmailer/class.phpmailer.php');
require_once('phpmailer/class.smtp.php');
               if(isset($_POST['submit']))
{
		 					
		  $fname=$_POST['name'];
		  $email=$_POST['city'];
		  $phone=$_POST['country'];
		  $address=$_POST['mobile'];
		  $subject=$_POST['subject'];
           $message=$_POST['mes'];
		  
					
										
										$message = "<table>
										<tr><td>Name:</td><td>".$fname."</td></tr>
									        <tr><td>Email:</td><td>".$email."</td></tr>
									        <tr><td>Phone Number:</td><td>".$phone."</td></tr>
											<tr><td>Address:</td><td>".$address."</td></tr>
											<tr><td>Address:</td><td>".$subject."</td></tr>
											<tr><td>Complaint/Suggestion:</td><td>".$message."</td></tr>
                                         
													</table>";
$mail = new PHPMailer(); // create a new object
// Now you only need to add the necessary stuff
 
// HTML body
 
$mail->isSMTP();                            // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';             // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                     // Enable SMTP authentication
$mail->Username = 'ieltnew@gmail.com';          // SMTP username
$mail->Password = 'ielt123ielt'; // SMTP password				   
//$mail->Username = 'phpdeveloper@brihaspathi.com';          // SMTP username
//$mail->Password = 'brihaspathi123'; // SMTP password
$mail->SMTPSecure = 'ssl';                  // Enable TLS encryption, `ssl` also accepted
$mail->Port = 465;                          // TCP port to connect to 587
 
$mail->setFrom('resume@ielt.in', 'Enquiry');

// And the absolute required configurations for sending HTML with attachement
 
 //$mail->AddAddress("webdesigner@brihaspathi.com");
$mail->AddAddress("resume@ielt.in");//email sent to this address
//$mail->addCC("phani@brihaspathi.com");//cc email sent to this address
//$mail->addBCC("cmit@apgvbank.in");
$mail->Subject = "Enquiry";
$mail->MsgHTML($message);

//$mail->AddAttachment( $_FILES['file']['tmp_name'], $_FILES['file']['name'] );
//$mail->AddAttachment( $_FILES['file1']['tmp_name'], $_FILES['file1']['name'] );
if(!$mail->Send()) {
  
     	?>
		<script type="text/javascript">
					alert("Thankyou for Contacting us...we will get back you soon.....");
											
			                </script>
                                        <script language="javascript"> location.href="contact.html"; </script>
				<?php
				
    }else{ ?>
		<script type="text/javascript">
					alert("Thankyou for Contacting us...we will get back you soon.....");
											
			                </script>
       
                                        <script language="javascript"> location.href="contact.html"; </script>
				<?php
	
}

}
?>