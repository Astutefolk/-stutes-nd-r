<?php
include ('../bakheader.php'); ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> SMS SENDER PAGE </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">sms sender page</li>
                </ol>
              </nav>
            </div>
            <div class="row">
             
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                  <h4 class="card-title">SMS SENDER</h4>
    <p class="card-description">You can now send any amount of SMS at a time on this page</p>
    <form class="forms-sample" action="send_sms.php" method="POST">
        <div class="form-group">
            <label>Today's Maximum</label>
            <input type="text" name="img[]" class="file-upload-default">
            <div class="input-group col-xs-12">
                <input type="text" class="form-control file-upload-info" disabled placeholder="20 numbers"></div>
                <span style="position: absolute; left: 3;  color: white; font-size: small;" >This is just the advised amount of leads to send at once, you can send beyond and below.</span></br>
        
        </div>
    <div class="form-group">
            <label for="exampleInputCity1">Phone Number</label>
            <input type="text" name="numbers" class="form-control" id="exampleInputCity1" placeholder="put country code without +, space and separate phone numbers with COMMA" required/>
            <!-- Span to display the amount of numbers -->
            <span style="position: absolute; left: 3;  color: green; font-size: small;" id="amountOfNumbersSpan"></span></br>
        </div>
       
        <input type="hidden" name="amyt" value="10" class="form-control" id="amytInput"/>


    <!-- JavaScript code to count and update the amount -->
    <script>
        // Function to count commas and update the hidden input and span
        function countAndSetAmount() {
            var numbersInput = document.querySelector('input[name="numbers"]');
            var amytInput = document.querySelector('#amytInput');
            var amountOfNumbersSpan = document.querySelector('#amountOfNumbersSpan');
            
            // Count the number of commas in the input
            var commaCount = (numbersInput.value.match(/,/g) || []).length;
            
            // Update the hidden input with the comma count
            amytInput.value = commaCount + 1; // Add 1 to include the first number
            
            // Update the displayed value in the span
            var displayValue = (commaCount + 1) + " numbers";
            amountOfNumbersSpan.textContent = displayValue;
        }

        // Add an event listener to the "numbers" input to trigger the counting function
        var numbersInput = document.querySelector('input[name="numbers"]');
        numbersInput.addEventListener('input', countAndSetAmount);
    </script>
                      <div class="form-group">
                        <label for="exampleTextarea1">Content</label>
                        <textarea class="form-control" id="exampleTextarea1" name="content" rows="4" required></textarea>
                      </div>
                      <button type="submit" class="btn btn-primary me-2">Submit</button>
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