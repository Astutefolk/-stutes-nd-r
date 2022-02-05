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
                    <p class="card-description"> You can only send maximum and minimum of 1000 sms at a time on this page </p>
                    <form class="forms-sample" action="send_sms.php" method="POST">
                    
                    
                      <div class="form-group">
                        <label>Amount of Numbers</label>
                        <input type="text" name="img[]" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text"  class="form-control file-upload-info" disabled placeholder="1000 number">
                          
                        </div>
                      </div>
                      <input type="hidden" name="amyt" value="1000" class="form-control" id="exampleInputCity1"/>
                      <div class="form-group">
                        <label for="exampleInputCity1">Phone Number</label>
                        <input type="text" name="numbers" class="form-control" minlength="11999" maxlength="12002" id="exampleInputCity1" placeholder="put country code without +, space and seperate phone numbers with COMMA" required/>
                      </div>
                      <div class="form-group">
                        <label for="exampleTextarea1">Content</label>
                        <textarea class="form-control" id="exampleTextarea1" name="content" rows="4" required/></textarea>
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