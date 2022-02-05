<?php
include_once('server/server.php');
include_once('server/config.php');
// Start the session

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Query the database for the verified status of the user
$query = "SELECT verified FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $verified = $row['verified'];
    if ($verified == 0) {
        // Show error message
        $_SESSION['message'] = 'Check your email to verify your account, We have sent a link to verify your email';
        header('location:login.php');
    } elseif ($verified == 1) {
        // Redirect the user to the dashboard page
        header("Location: dashboard.php");
        exit();
    } elseif ($verified == 2) {
        // Show info message
        $_SESSION['message'] = 'You need to verify your information to continue. If you have fill this form below, wait for an approval email.';
        
    }
} else {
    // Show error message
    $_SESSION['message'] = 'Error: Could not retrieve user information.';
    header('location:login.php');
}



// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Astute Sender</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- endinject -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="assets/images/favicon.png" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="row w-100 m-0">
        <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
          <div class="card col-lg-4 mx-auto">
            <div class="card-body px-5 py-5">
              <h3 class="card-title text-left mb-3">Verify Your Identity</h3>
                
             
              <?php if (isset($_SESSION['message'])) : ?>
                <span class="text-success">
                  <?= $_SESSION['message'] ?>
                </span>
              <?php endif; ?>
              <form method="POST" action="userssafe.php">
                <div class="form-group">
                  <label>Full Name</label>
                  <input type="text" name="name" minlength="3" required class="form-control p_input">
                </div>
                <div class="form-group">
                  <label>House Address</label>
                  <input type="text" name="address" minlength="5" required class="form-control p_input">
                </div>
                <div class="form-group">
                  <label>City</label>
                  <input type="text" name="city" required class="form-control p_input">
                </div>
                <div class="form-group">
                  <label>State</label>
                  <input type="state" name="state" required class="form-control p_input">
                </div>
                <div class="form-group">
                  <label>Zip Code</label>
                  <input type="tel" name="zip" required class="form-control p_input">
                  </div>
                <div class="form-group">
                  <label>Country</label>
                  <input type="text" name="country" required class="form-control p_input">
                </div>
                <div class="form-group">
                  <label>Phone Number</label>
                  <input type="tel" name="phonenumber" placeholder="" minlength="9" maxlength="16" required class="form-control p_input">
                </div>
               <div class="form-group d-flex align-items-center justify-content-between">
                  <div class="form-check">
                    <label class="form-check-label"> </label>
                      <input type="checkbox" class="form-check-input" required/> Review and accept  </label><a href="terms.html">
AstuteSender Account Agreement</a></div>
                  </div>
                
                     
                  </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary btn-block enter-btn" name="register">Verify</button>
                </div>
         </form>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- row ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="assets/js/off-canvas.js"></script>
  <script src="assets/js/hoverable-collapse.js"></script>
  <script src="assets/js/misc.js"></script>
  <script src="assets/js/settings.js"></script>
  <script src="assets/js/todolist.js"></script>
  <!-- endinject -->
</body>

</html>