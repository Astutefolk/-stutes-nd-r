<?php
include ('header.php');

?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> Extract Your Leads </h3>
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
                  <h4 class="card-title">Extract Leads</h4>
                  <p class="card-description"> Input your leads below. </p>
                  <form class="forms-sample" method="POST" action="testverif2.php">
                    
                    
                       <div class="form-group">
                      <label for="exampleInputUsername1">Select Area Code</label>
                      <select name="state" class="form-control" id="exampleInputUsername1"  required >
                                     <option value="wells">Wells</option>
                                     <option value="boa">BOA</option>
                                     <option value="alask">AlaskaFU</option>
                                      <option value="fh">First Horizon</option>
                                     <option value="cf">Community First</option>
                                      <option value="cu">NAVY CU</option>
                                       <option value="afcu">AFCU</option>
                                       <option value="fcb">First Citizen</option>
                                     
                                   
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

