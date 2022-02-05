<?php
// Error logging to file instead of displaying
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('display_errors', 0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require("PHPMailer-master/src/Exception.php");
require("PHPMailer-master/src/PHPMailer.php");
require("PHPMailer-master/src/SMTP.php");
include_once('../server/server.php');
include_once('../server/config.php');
include_once('../server/email_config.php');
$user_id = $_SESSION['user_id'];

// check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // get the form data
    $from_email = $_POST['from_email'];
    $from_name = $_POST['from_name'];
    $subject = $_POST['subject'];
    $html_letter = '';
    $text_letter = '';
    $recipient_list = $_POST['recipient_list'];

    // check if the HTML letter is uploaded
    if (isset($_FILES['html_letter']) && $_FILES['html_letter']['error'] === UPLOAD_ERR_OK) {
        $html_letter = file_get_contents($_FILES['html_letter']['tmp_name']);
        $html_letter = mb_convert_encoding($html_letter, 'HTML-ENTITIES', "UTF-8");
    }
$success_count = 0;
$fail_count = 0;
    // check if the text letter is written
    if (!empty($_POST['text_letter'])) {
        $text_letter = $_POST['text_letter'];
    }

    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->Mailer = "smtp";
    $mail->Host = SMTP_HOST;
    $mail->Port = SMTP_PORT;
    $mail->SMTPAuth = SMTP_AUTH;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;

 
    // set the email details
    $mail->setFrom($from_email, $from_name);
    $mail->Subject = $subject;

    // set the HTML and text letter contents
    if (!empty($html_letter)) {
      $mail->isHTML(true);
        $mail->Body = $text_letter;
        $mail->AltBody = 'Please enable HTML email to view this message.';
        $mail->addStringAttachment($html_letter, 'email.html', 'base64', 'text/html');
    
    } else {
      $mail->isHTML(false);
        $mail->Body = $text_letter;
        $mail->WordWrap = 50;
    }

  // split the recipient list into individual email addresses
$recipient_array = explode(',', $recipient_list);
$num_recipients = 0;

// add each email address to the recipient list
foreach ($recipient_array as $recipient_email) {
    $recipient_email = trim($recipient_email);
    if (filter_var($recipient_email, FILTER_VALIDATE_EMAIL)) {
        // set the email recipient
        $mail->ClearAllRecipients();
        $mail->addAddress($recipient_email);
        $num_recipients++;
        
    if (!$mail->Send()) {
            $fail_count++;
        } else {
            $success_count++;
        }
        
        flush(); // flush the output buffer to make sure the HTML is sent to the browser
        
        // wait for 5 seconds before sending the next email
        sleep(12);
    }
}


      



// get the user's current email credit from the database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SELECT statement to get the user's current balance
$query = $conn->prepare("SELECT emailCredit FROM users WHERE id = ?");
$query->bind_param('i', $user_id);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();

// check if the user has enough email credit to send the email
if ($row['emailCredit'] <= 0) {
    header('Location: balance-error.php');
    exit;
}
if ($num_recipients > $row['emailCredit']) {
    header('Location: balance-error.php');
    exit;
}

// update the user's email credit in the database
$sql = "UPDATE users SET emailCredit = emailCredit - $num_recipients WHERE id = $user_id";
if ($conn->query($sql) === TRUE) {
    echo "";
} else {
    echo "Error updating emailCredit: " . $conn->error;
}
}

      ?>
<?php
include ('../bakheader.php'); ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
      
          <div class="row">
            <div class="col-sm-4 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h5>Sent</h5>
                  <div class="row">
                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                      <div class="d-flex d-sm-block d-md-flex align-items-center">
                        <h2 class="mb-0"><? echo  $success_count;?></h2>
                        <p class="text-success ms-2 mb-0 font-weight-medium"></p>
                      </div>
                      <h6 class="text-muted font-weight-normal">Total messege sent</h6>
                    </div>
                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                      <i class="icon-lg mdi mdi-check-circle text-primary ms-auto"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-4 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h5>Failed</h5>
                  <div class="row">
                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                      <div class="d-flex d-sm-block d-md-flex align-items-center">
                        <h2 class="mb-0"><? echo  $fail_count;?></h2>
                        <p class="text-success ms-2 mb-0 font-weight-medium">+8.3%</p>
                      </div>
                      <h6 class="text-muted font-weight-normal"></h6>
                    </div>
                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                      <i class="icon-lg mdi mdi-help-circle text-danger ms-auto"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-4 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h5>Sent Content</h5>
                  <div class="row">
                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                      <div class="d-flex d-sm-block d-md-flex align-items-center">
                        <h2 class="mb-0"><? echo  $text_letter;?></h2>
                        <p class="text-danger ms-2 mb-0 font-weight-medium"> </p>
                      </div>
                      <h6 class="text-muted font-weight-normal"></h6>
                    </div>
                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                      <i class="icon-lg mdi mdi-information-outline text-success ms-auto"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      
  <div class="container-scroller">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">First Sent Leads</h4>
            <div class="row">
              <div class="col-md-5">
                <div class="table-responsive">
                  <table class="table">
                    <tbody>
                    <?php
            
                        // send the email
                       
                          echo "<tr><td><i class='flag-icon flag-icon-us'></i></td><td>Message sent to $recipient_email first</td></tr>";
                        
            
    
                    ?>
                    </tbody>
                  </table>

                      </div>
                    </div>
                    <div class="col-md-7">
                      <div id="audience-map" class="vector-map"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted d-block text-center text-sm-left d-sm-inline-block"></span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> <a href="https://www.bootstrapdash.com/bootstrap-admin-template/" target="_blank"></span>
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
  <script src="../assets/vendors/chart.js/Chart.min.js"></script>
  <script src="../assets/vendors/progressbar.js/progressbar.min.js"></script>
  <script src="../assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
  <script src="../assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
  <script src="../assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
  <script src="../assets/js/jquery.cookie.js" type="text/javascript"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../assets/js/off-canvas.js"></script>
  <script src="../assets/js/hoverable-collapse.js"></script>
  <script src="../assets/js/misc.js"></script>
  <script src="../assets/js/settings.js"></script>
  <script src="../assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="../assets/js/dashboard.js"></script>
  <!-- End custom js for this page -->
</body>

</html>