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
$query = $conn->prepare("SELECT url_balance FROM users WHERE id = ?");
$query->bind_param('i', $user_id);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();

if (isset($_POST['url'], $_POST['amyt'])) {
    $url = $_POST['url'];
    $amyt = $_POST['amyt'];
}
if ($row['url_balance'] <= 0) {
    header('Location: balance-error.php');
    exit;
}

if ($amyt > $row['url_balance']) {
    header('Location: balance-error.php');
    exit;
}
// Check if the user's balance is less than or equal to 0
if ($row['url_balance'] <= 0) {
    header('Location: balance-error.php');
    exit;
}


// Subtract the amount from the user's balance
$new_balance = $row['url_balance'] - $amyt;

// Prepare UPDATE statement to update the user's balance
$update = $conn->prepare("UPDATE users SET url_balance = ? WHERE id = ?");
$update->bind_param('ii', $new_balance, $user_id);
$update->execute();

// Check if update was successful
if ($update->affected_rows > 0) {
   
} else {
    echo "Error updating balance.";
}


// Get user ID
$user_id = $_SESSION['user_id'];
// Code for sending SMS
$user_id = $user['id'] ?? '';
$serObj = new Server();

$user = $serObj->getUser();


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.apilayer.com/short_url/hash",
  CURLOPT_HTTPHEADER => array(
    "Content-Type: text/plain",
    "apikey: dLBhzpxwPP9fdWIJoHYGqWzCFg3yGRa1"
  ),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS =>"$url"
));

$response = curl_exec($curl);

curl_close($curl);
$result = json_decode($response);
$short_url = $result->short_url;
?>
<?php
include ('header.php');
?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> URL SHORTENER </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">url shortener</li>
              </ol>
            </nav>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">URL SHORTENER</h4>
                  <p class="card-description"> Copy your link before you exit this page </p>
                  <form class="forms-sample" method="POST" action="url.php">
                    <div class="form-group">
                      <label for="exampleInputUsername1">Short Link: <? echo "$short_url;" ?></label></br>
                        <label for="exampleInputUsername1">Long Link: <? echo "$url;" ?></label>
                     
                    </div>
                    <div class="form-check form-check-flat form-check-primary">
                      <label class="form-check-label">
                        <input type="checkbox" class="form-check-input" required /> I have copied my link </label>
                    </div>
                    <button type="submit" name="validate" class="btn btn-primary me-2">Exit</button>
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