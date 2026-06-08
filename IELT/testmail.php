<html>
   
   <head>
      <title>Sending HTML email using PHP</title>
	  <!-- Global site tag (gtag.js) - Google Ads: 667478499 --> <script async src="https://www.googletagmanager.com/gtag/js?id=AW-667478499"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-667478499'); </script>
   <!-- Event snippet for Lead - submit form conversion page --> <script> gtag('event', 'conversion', {'send_to': 'AW-667478499/v7J9CJq8usoBEOPTo74C'}); </script></head>
   
   <body>
      
      <?php
         $to = "uday@brihaspathi.com";
         $subject = "This is subject";
         
         $message = "<b>This is HTML message.</b>";
         $message .= "<h1>This is headline.</h1>";
         
         $header = "From:abc@somedomain.com \r\n";
         $header = "Cc:afgh@somedomain.com \r\n";
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         
         $retval = mail ($to,$subject,$message,$header);
         
         if( $retval == true ) {
            echo "Message sent successfully...";
         }else {
            echo "Message could not be sent...";
         }
      ?>
      <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/58da3c6bf7bbaa72709c2ce8/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
<!-- Global site tag (gtag) - Google Ads: 667478499 --> <amp-analytics type="gtag" data-credentials="include"> <script type="application/json"> { "vars": { "gtag_id": "AW-667478499", "config": { "AW-667478499": { "groups": "default" } } }, "triggers": { } } </script> </amp-analytics>
   </body>
</html>
Sending attachmen