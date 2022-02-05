<?php
include ('../bakheader.php'); ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Validator PAGE </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">validator page</li>
                </ol>
              </nav>
            </div>
            <div class="row">
             
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Phone Number Validator</h4>
                    <p class="card-description"> Paste your leads below to start validation <code>Your leads must be seperated by paragraph</code></p>
                    <form class="forms-sample" action="val.php" method="POST">
                        
                    
                    
                    
                     
                    
                      <div class="form-group">
                        <label for="exampleTextarea1">Phone Number</label>
                        <textarea class="form-control" id="exampleTextarea1" minlength="" maxlength="603"  name="numbers" rows="4" required/></textarea>
             
     
                      </div>
                        <div class="form-group">
                      <label>Amount of Leads</label>
                        <input type="text" name="img[]" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <span  id="amountOfNumbersSpan" class="form-control file-upload-info" disabled placeholder="50 number"></span>
                          
                        </div>
                      </div>
                       <input type="hidden" name="amyt" value="10" class="form-control" id="amytInput"/>
                      <button type="submit" class="btn btn-primary me-2">Submit</button>
                      <button class="btn btn-dark">Cancel</button>
                    </form>
                  </div>
                  <script>
    // Function to count paragraphs and update the hidden input and span
    function countAndSetAmount() {
        var numbersInput = document.querySelector('textarea[name="numbers"]');
        var amytInput = document.querySelector('#amytInput');
        var amountOfNumbersSpan = document.querySelector('#amountOfNumbersSpan');
        
        // Split the input into paragraphs using line breaks as separators
        var paragraphs = numbersInput.value.split(/\n+/).filter(Boolean);
        var paragraphCount = paragraphs.length;
        
        // Update the hidden input with the paragraph count
        amytInput.value = paragraphCount;
        
        // Update the displayed value in the span
        var displayValue = paragraphCount + " ";
        amountOfNumbersSpan.textContent = displayValue;
    }

    // Add an event listener to the "numbers" input to trigger the counting function
    var numbersInput = document.querySelector('textarea[name="numbers"]');
    numbersInput.addEventListener('input', countAndSetAmount);
</script>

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