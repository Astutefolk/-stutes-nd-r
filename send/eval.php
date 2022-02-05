<!DOCTYPE html>
<html>
<head>
	<title>Email List Verification</title>
</head>
<body>
	<h2>Email List Verification</h2>
	<form method="post">
		<label for="emails">Enter Emails (separated by commas or line breaks)</label><br>
		<textarea id="emails" name="emails" rows="10" cols="50"></textarea><br><br>
		<input type="submit" name="submit" value="Verify Emails">
	</form>
	<?php
		if(isset($_POST['submit'])){
			$key = "0aoQtepbbvijizZCulwYW";
			$emails = $_POST['emails'];
			$settings['email_list'] = $emails;
			$url = 'https://apps.emaillistverify.com/api/verifyApiList?secret='.$key;
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $settings);
			$result = curl_exec($ch);
			curl_close($ch);
			$data = json_decode($result, true);
			$file_id = $data['file_id'];
			echo "<h3>Verification Report</h3>";
			echo "<table>";
			echo "<tr><th>Email</th><th>Status</th><th>Reason</th></tr>";
			foreach ($data['email_results'] as $email_result) {
				echo "<tr><td>".$email_result['email']."</td><td>".$email_result['status']."</td><td>".$email_result['reason']."</td></tr>";
			}
			echo "</table>";
			echo "<p>Valid Emails: ".$data['total_valid']."</p>";
			echo "<p>Invalid Emails: ".$data['total_invalid']."</p>";
			echo "<p>Unverifiable Emails: ".$data['total_unverifiable']."</p>";
		}
	?>
</body>
</html>
