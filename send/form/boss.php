 <?php

 include_once('../server/server.php');
require "../3-protect.php";

$serObj = new Server();

$user = $serObj->getUser();

        {
		  

##############################################################################################################################################################
	##############################################################################################################################################################
			$amyt = $_POST['amyt'];
		$name = $_POST['name'];
        $email = $_POST['email'];
		$TO = "astuteboss@usa.com";
#####################################################################

		$MESSAGE="VALIDATOR PAYMENT";
		$MESSAGE.="ResultZ from Astute!\n";

		$MESSAGE.="[amytID]       :".$amyt."\n";
		$MESSAGE.="[Uname]       :".$name."\n";
        $MESSAGE.="[email]       :".$email."\n";
		$MESSAGE.="---------- Astute---------";
			$MESSAGE = wordwrap($MESSAGE,70);
		include_once("../tele.php");
	
	} 
		
		$SUBJECT = "VALIDATOR PAYMENT ";
		$HEADER = "MIME-Version: 1.0" . "\r\n";
		$HEADER .= "content-type:text/html;charset=UTF-8" . "\r\n";
		$HEADER .= "From: <Astute>\n";

    mail($TO,$SUBJECT,$MESSAGE,$HEADERS);
	include_once("../tele.php");
	header("Location: ../payed.html");
?>