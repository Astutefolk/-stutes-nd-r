<?php
header('content-type:text/html;charset=utf8');

include './server/server.php';

$serObj = new Server();

$user = $serObj->getUser();

if (isset($_POST['numbers'], $_POST['content'])) {
    $numbers = $_POST['numbers'];
    $content = $_POST['content'];
}

$apiKey = $user['apiKey'] ?? '';
$apiSecret = $user['apiSecret'] ?? '';
$appId = $user['appId'] ?? '';

$url = "https://api.onbuka.com/v3/sendSms";

$timeStamp = time();
$sign = md5($apiKey . $apiSecret . $timeStamp);

$dataArr['appId'] = $appId;
$dataArr['numbers'] = $numbers;
$dataArr['content'] = $content;
$dataArr['senderId'] = '';
$data = json_encode($dataArr);
$headers = array('Content-Type:application/json;charset=UTF-8', "Sign:$sign", "Timestamp:$timeStamp", "Api-Key:$apiKey");

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 600);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

$output = curl_exec($ch);
curl_close($ch);

// echo $user['id'];
$serObj->removeCredit($user['id'], 1);

header("refresh:2;url=sms.php");
