<?php
// Turn off all error reporting
error_reporting(E_ALL & ~E_NOTICE);

header('content-type:text/html;charset=utf8');

include_once('../server/server.php');
include_once('../server/config.php');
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

if (isset($_POST['numbers'],  $_POST['amyt'])) {
    $numbers = $_POST['numbers'];
    $amyt = $_POST['amyt'];
}

if ($amyt > $row['email_balance']) {
    header('Location: balance-error.php');
    exit;
}

// Check if the user's balance is less than or equal to 0
if ($row['email_balance'] <= 0) {
    header('Location: balance-error.php');
    exit;
}

// Subtract the amount from the user's balance
$new_balance = $row['email_balance'] - $amyt;

// Prepare UPDATE statement to update the user's balance
$update = $conn->prepare("UPDATE users SET email_balance = ? WHERE id = ?");
$update->bind_param('ii', $new_balance, $user_id);
$update->execute();

// Check if update was successful
if ($update->affected_rows > 0) {

} else {
    echo "Error updating balance.";
}

// Define an array of API keys
$apiKeys = [
    "IHfL7vnrqLv6wGNOHQ7zuxvY9y6eCTwG",
    "5DaTAqH4ADYY8l6QOiYATkbD7J2M7MG5",
    "6H7fK4MsTC0YyZHCIJ1wByxNJmduwjt5",
    "DTnHxpf8MvhprPgyxHjrgpv8J41r8byi",
    "QnFQ8FQ8zo2bc9SJUUaE2xvD08ZdsjLI",
];

$phoneNumbers = preg_split('/\r\n|\r|\n/', $_POST["numbers"]);
$results = [];
$carriers = [];

foreach ($phoneNumbers as $index => $phoneNumber) {
    // Select an API key randomly from the array
    $apiKey = $apiKeys[array_rand($apiKeys)];

    $url = "https://api.apilayer.com/number_verification/validate?number=$phoneNumber&apikey=$apiKey";

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_URL => $url,
    ]);
    $response = curl_exec($curl);
    curl_close($curl);

    $validationResult = json_decode($response, true);
    $results[$phoneNumber] = $validationResult;

    if ($validationResult['valid'] && $validationResult['line_type'] === 'mobile') {
        $carrier = $validationResult['carrier']['name'];
        if (!isset($carriers[$carrier])) {
            $carriers[$carrier] = [];
        }
        $carriers[$carrier][] = $phoneNumber;
    }

    // Delay the next iteration by 2 seconds
    if ($index < count($phoneNumbers) - 1) {
        sleep(2); // Sleep for 2 seconds
    }
}

ob_flush();
flush();
?>
<?php
include('../bakheader.php');
?>
<!-- partial -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">Number Validation</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Number Validation</li>
                </ol>
            </nav>
        </div>
        <div class="row">
            <div class="col-lg-6 grid-margin stretch-card">
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Results</h4>
                        <?php foreach ($carriers as $carrier => $numbers): ?>
                            <?php $fileName = "$user_id-$carrier.txt"; ?>
                            <h4 class="card-title">Results for <?php echo $carrier; ?></h4>
                            <a href="<?php echo $fileName; ?>" download>Download <?php echo $carrier; ?></a>
                            <br>
                            <?php
                            $file = fopen($fileName, "w");
                            if ($file) {
                                foreach ($numbers as $phoneNumber) {
                                    fwrite($file, $phoneNumber . PHP_EOL);
                                }
                                fclose($file);
                            }
                            ?>
                        <?php endforeach; ?>
                        <h4 class="card-title">Phone Numbers</h4>
                        <div id="phone-numbers">
                            <?php foreach ($results as $phoneNumber => $result): ?>
                                <div class="phone-number">
                                    <p1 class="card-description">Phone Number: <code><?php echo $phoneNumber; ?></code></p1>
                                    <table>
                                        <?php foreach ($result as $key => $value): ?>
                                            <tr>
                                                <td><?php echo $key; ?></td>
                                                <td><?php echo $value; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </table>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
  <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../assets/vendors/select2/select2.min.js"></script>
  <script src="../assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../assets/js/off-canvas.js"></script>
  <script src="../assets/js/hoverable-collapse.js"></script>
  <script src="../assets/js/misc.js"></script>
  <script src="../assets/js/settings.js"></script>
  <script src="../assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="../assets/js/file-upload.js"></script>
  <script src="../assets/js/typeahead.js"></script>
  <script src="../assets/js/select2.js"></script>
  <!-- End custom js for this page -->
</body>

</html>
