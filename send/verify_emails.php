<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
    <h1>Email Verification</h1>
    
    <!-- Display the file upload form -->
    <form action="" method="post" enctype="multipart/form-data">
        <label for="email_file">Upload a text or CSV file containing email addresses:</label>
        <input type="file" name="email_file" id="email_file" accept=".txt,.csv">
        <input type="submit" name="verify_emails" value="Verify Emails">
    </form>

    <?php
    // Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_emails'])) {
        // Check if a file was uploaded
        if (isset($_FILES['email_file']) && $_FILES['email_file']['error'] === UPLOAD_ERR_OK) {
            // Get the uploaded file
            $uploaded_file = $_FILES['email_file']['tmp_name'];

            // Read the content of the file into an array
            $file_extension = pathinfo($_FILES['email_file']['name'], PATHINFO_EXTENSION);
            $emailArray = [];

            if ($file_extension === 'csv') {
                // Read CSV file
                $file_handle = fopen($uploaded_file, 'r');
                while (($line = fgetcsv($file_handle)) !== false) {
                    $emailArray[] = $line[0];
                }
                fclose($file_handle);
            } elseif ($file_extension === 'txt') {
                // Read plain text file
                $emailArray = file($uploaded_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            } else {
                echo 'Invalid file format. Please upload a text or CSV file.';
            }

            // Replace with your EmailListVerify API secret key
            $api_secret = 'o9UIoI7UsPeQi8cMlh2as';

            // Initialize an array to store verification results
            $verificationResults = [];

            // Verify emails using EmailListVerify API
            $api_url = 'https://apps.emaillistverify.com/api/verifyEmail';

            foreach ($emailArray as $email) {
                $url = $api_url . "?secret=" . $api_secret . "&email=" . urlencode($email);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

                $response = curl_exec($ch);

                // Close the cURL session
                curl_close($ch);

                // Store the verification result
                $verificationResults[$email] = $response;
            }

            // Display the verification results
            echo '<h2>Verification Results:</h2>';
            echo '<table border="1">';
            echo '<tr><th>Email</th><th>Response</th></tr>';

            foreach ($verificationResults as $email => $response) {
                echo '<tr>';
                echo "<td>$email</td>";
                echo "<td>$response</td>";
                echo '</tr>';
            }

            echo '</table>';
        } else {
            echo 'Please upload a valid file.';
        }
    }
    ?>

</body>
</html>
