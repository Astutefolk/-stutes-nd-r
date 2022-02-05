<?php


// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect the user to the login page
    header("Location: https://astutesender.com.ng/send/login.php");
    exit();
}

// User is logged in, continue with the rest of the code

?>