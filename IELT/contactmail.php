<?php



if($_POST['submit']){
$txtstudentname=$_POST['fname'];
$lname=$_POST['lname'];

$email=$_POST['email'];
$mobile=$_POST['mobile'];
$mes=$_POST['mes'];



$to = 'info@kite.ac.in';
$subject = 'Contact/Feedback-Kite.ac.in';
$from = $_POST['email'];
 
// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
 
// Create email headers
$headers .= 'From: '.$email."\r\n".
    'Reply-To: '.$email."\r\n" .
    'X-Mailer: PHP/' . phpversion();
 
// Compose a simple HTML email message
$message = '<html><body>';
$message .= '<h1 style="color:#f40;">Hai Sir/Madam,</h1>';
$message .= '<table align="center" style="width:80%; border:1px solid #333;">
 <tr style="background:#cecece;">
    <td>First Name</td>
    <td>'.$txtstudentname.'</td>

 </tr>


 <tr>
    <td>Last Name</td>
    <td>'.$lname.'</td>

 </tr>



 <tr style="background:#cecece;">
    <td>Email</td>
    <td>'.$email.'</td>

 </tr>



 <tr>
    <td>Mobile</td>
    <td>'.$mobile.'</td>

 </tr>


 <tr style="background:#cecece;">
    <td>Comment</td>
    <td>'.$mes.'</td>

 </tr>





</table>';
$message .= '</body></html>';
 
// Sending email
if(mail($to, $subject, $message, $headers)){
     	?>
		<script type="text/javascript">
					alert("Thankyou for Contacting us...we will get back you soon.....");
											
			                </script>
                                        <script language="javascript"> location.href="index.php"; </script>
				<?php
				
    }else{ ?>
       <script type="text/javascript">
					alert("Your message is not sent, please send again.....");
											
			                </script>
                                        <script language="javascript"> location.href="index.php"; </script>
				<?php
	
}



}
?>