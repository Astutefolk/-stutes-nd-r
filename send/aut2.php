<?php


// Turn off all error reporting
error_reporting(E_ALL & ~E_NOTICE);

header('content-type:text/html;charset=utf8');

include_once('server/server.php');
include_once('server/config.php');
$user_id = $_SESSION['user_id'];

// Connect to the database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);

// Check if the connection is successful

// Prepare SELECT statement to get the user's current balance
$query = $conn->prepare("SELECT email_balance FROM users WHERE id = ?");
$query->bind_param('i', $user_id);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();



// Check if the user's balance is less than or equal to 0
if ($row['email_balance'] <= 0) {
    header('Location: val/balance-error.php');
    exit;
}

?>

<?php
include ('header.php');
// Get the selected state and quantity from the form submission
if (isset($_POST['state']) && isset($_POST['quantity'])) {
  $state = $_POST['state'];
  $quantity = (int)$_POST['quantity'];

  // Define the area codes for each state
  $area_codes = array(
    'wells' => array('6144', '6148', '6145','6146', '6147', '6149'),
    
     'boa' => array('6144', '6148', '6145','6146', '6147', '6149'),
     
    'alask' => array('6144', '6148', '6145','6146', '6147', '6149'),
    
     'fh' => array('6144', '6148', '6145','6146', '6147', '6149'),
     
    'cf' => array('6144', '6148', '6145','6146', '6147', '6149')
  );

  // Generate the specified number of phone numbers
  $phone_numbers = array();
  for ($i = 1; $i <= $quantity; $i++) {
    // Choose a random area code for the selected state
    $area_code = $area_codes[$state][array_rand($area_codes[$state])];

    // Generate a random 7-digit number
    $random_number = str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT);

    // Combine the area code and random number to form the phone number
    $phone_number = $area_code . $random_number;

    // Add the generated phone number to the array of phone numbers
    $phone_numbers[] = $phone_number;
  }

  // Save the generated phone numbers in a text file with a random name
  $file_name = 'phone_numbers_' . uniqid() . '.txt';
  $file = fopen($file_name, 'w');
  foreach ($phone_numbers as $phone_number) {
    fwrite($file, $phone_number . PHP_EOL);
  }
  fclose($file);

  // Output the generated phone numbers





?>
<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> Result </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Sms Sender</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Leads</li>
              </ol>
            </nav>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title"><?php 
  // Output a download button for the text file
  echo '<br><a href="' . $file_name . '" download>Download</a><br>';

  // Delete the text file once it has been downloaded
  if (isset($_GET['download']) && $_GET['download'] == 'true') {
    unlink($file_name);
  }
} else {
  echo 'Please select a state and quantity.';
} ?> </h4>
                  <p class="card-description"> <?   echo 'Generated phone numbers:<br>';
  foreach ($phone_numbers as $index => $phone_number) {
    echo $phone_number . '<br>';
  } ?> </p>
                  <form class="forms-sample" method="POST" action="testverif2.php">
                    
                    
                       <div class="form-group">
                      <label for="exampleInputUsername1">Select Area Code</label>
                      <select name="state" class="form-control" id="exampleInputUsername1"  required >
                                     <option value="wells">Wells</option>
                                     <option value="boa">BOA</option>
                                     <option value="alask">AlaskaFU</option>
                                      <option value="fh">First Horizon</option>
                                     <option value="cf">Community First</option>
                                     
                                     
    </select>
                    </div>
                    

                      <div class="form-group">
                      <label for="exampleInputUsername1">Value</label>
                      <select name="quantity" class="form-control" id="exampleInputUsername1" required />
                       <option value="200">200</option>
      <option value="500">500</option>
      <option value="800">800</option>
                            <option value="1000">1000</option>
      <option value="2000">2000</option>
      <option value="5000">5000</option>
    </select>
                    </div>
    
                        <button type="submit" name="submit" class="btn btn-primary me-2">EXTRACT</button>
                    <button class="btn btn-dark">Cancel</button>
                  </form>
                  
                </div>
              </div>
               
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:../../partials/_footer.html -->
  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">

    </div>
  </footer>
  <!-- partial -->
  </div>
  <!-- main-panel ends -->
  </div>
  <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="assets/vendors/select2/select2.min.js"></script>
  <script src="assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="assets/js/off-canvas.js"></script>
  <script src="assets/js/hoverable-collapse.js"></script>
  <script src="assets/js/misc.js"></script>
  <script src="assets/js/settings.js"></script>
  <script src="assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="assets/js/file-upload.js"></script>
  <script src="assets/js/typeahead.js"></script>
  <script src="assets/js/select2.js"></script>
  <!-- End custom js for this page -->
</body>

</html>
