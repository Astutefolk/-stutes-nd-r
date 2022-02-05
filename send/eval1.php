<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
  // get the API key and email file from the user input
  $key = $_POST['api_key'];
  $file_contents = file_get_contents($_FILES['email_file']['tmp_name']);
  
  // make the API request to verify the emails
  $url = 'https://apps.emaillistverify.com/api/verifyApiFile?secret='.$key.'&filename=my_emails.txt';
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, array('file_contents' => $file_contents));
  $file_id = curl_exec($ch);
  curl_close($ch);

  // get the status of the verified email file
  $url = 'https://apps.emaillistverify.com/api/getStatusApi?secret='.$key.'&file_id='.$file_id;
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $status = curl_exec($ch);
  curl_close($ch);

  // get the report for the verified email file
  $url = 'https://apps.emaillistverify.com/api/getReportApi?secret='.$key.'&file_id='.$file_id.'&report_type=valid';
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $report = curl_exec($ch);
  curl_close($ch);

  // save the valid emails in a text file
  $filename = 'valid_emails_'.date('Y-m-d_H:i:s').'.txt';
  file_put_contents($filename, $report);

  // offer the text file for download
  header('Content-Type: application/octet-stream');
  header('Content-Disposition: attachment; filename="'.basename($filename).'"');
  header('Content-Length: '.filesize($filename));
  readfile($filename);
  exit;
}
?>