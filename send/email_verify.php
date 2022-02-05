<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
    <h1>Email Verification</h1>
    <form action="verify_emails.php" method="post" enctype="multipart/form-data">
        <label for="email_file">Upload a text or CSV file containing email addresses:</label>
        <input type="file" name="email_file" id="email_file" accept=".txt,.csv">
        <input type="submit" name="verify_emails" value="Verify Emails">
    </form>
</body>
</html>
