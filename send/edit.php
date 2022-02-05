<?php
include ('header.php');

if (isset($_POST['input_text'])) {
    $inputText = $_POST['input_text'];
  $inputText = trim($inputText);
    $outputText = preg_replace('/\s+/', ',', str_replace('+', '', $inputText));
}
?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> Edit Your Leads </h3>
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
                  <h4 class="card-title">Edit Leads</h4>
                  <p class="card-description"> Input your leads below. </p>
                  <form class="forms-sample" method="POST">
                    <div class="form-group">
                      <label for="exampleInputUsername1">Phone Numbers</label>
                      <textarea type="tel" name="input_text" class="form-control" id="exampleInputUsername1" placeholder="Input Your Leads" required /></textarea>
                    </div>

                    
                    <button type="submit" name="validate" class="btn btn-primary me-2">Edit</button>
                    <button class="btn btn-dark">Cancel</button>
                  </form>
                  </br>
                  <div class="card-body">
                  <h4 class="card-title">RESULT</h4>
                  <p class="card-description"><code><?php if (isset($outputText)): ?>
      <p>RESULTS: <?php echo $outputText; ?></p>
    <?php endif; ?></p></code>  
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