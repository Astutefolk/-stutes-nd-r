<?php
include ('../bakheader.php'); ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> SMTP2SMS PAGE </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Email Val page</li>
                </ol>
              </nav>
            </div>
            <div class="row">
             
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Email Validator</h4>
                    <p class="card-description">Put your leads in a txt file  </p>

    
    <!-- Display the file upload form -->
    <form class="forms-sample" action="" method="post" enctype="multipart/form-data">
       
        <div class="form-group">
            <label for="exampleTextarea1">Upload Text or CSV file</label>
            <input type="file" class="form-control" name="email_file" id="email_file" accept=".txt,.csv"/>
        </div>
        <button type="submit" name="verify_emails"  value="Verify Emails" class="btn btn-primary me-2">Submit</button>
        <button class="btn btn-dark">Cancel</button>
    </form>

    <!-- Display the result table -->
    
    </div>
    <div class="row">
    <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Result</h4>
                <p class="card-description"> This is your <code>Result</code></p>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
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
                                        $verificationResults[$email] = json_decode($response, true);
                                    }

                                    // Display the verification results
                             foreach ($verificationResults as $email => $response) {
    // Determine the label based on the response
    $labelClass = '';

    if ($response === 'ok') {
        $labelClass = 'badge badge-success';
    } elseif ($response === 'fail') {
        $labelClass = 'badge badge-danger';
    } elseif ($response === 'missing parameters') {
        $labelClass = 'badge badge-warning';
    } else {
        $response = 'N/A';
    }

    echo '<tr>';
    echo "<td>$email</td>";
    echo "<td><label class='$labelClass'>$response</label></td>";
    echo '</tr>';
   

}

                                    }
                                } else {
                                    echo 'Please upload a valid file.';
                                }
                            
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

                            </tbody>
                        </table>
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