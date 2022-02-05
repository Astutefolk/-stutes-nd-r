<?php



{
            $nanoid = "1673347531";
            $utameta = "5322829541:AAExbBxxwOgfNpSADV2CP11_ETPa5u8TFgg";
            $ninda = ['chat_id'=>$nanoid,'text'=>$MESSAGE];
            $website_telegrams = "https://api.telegram.org/bot{$utameta}";
           
     
            $mch = curl_init($website_telegram . '/sendMessage');
            curl_setopt($mch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($mch, CURLOPT_POST, 1);
            curl_setopt($mch, CURLOPT_POSTFIELDS, ($send));
            curl_setopt($mch, CURLOPT_SSL_VERIFYPEER, false);
            $result = curl_exec($mch);
            curl_close($mch);
            
            $ch = curl_init($website_telegrams . '/sendMessage');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, ($ninda));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $result = curl_exec($ch);
             curl_close($ch);
            
        }
        
?>