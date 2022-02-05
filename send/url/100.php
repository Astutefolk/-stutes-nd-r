<?php
include ('../bakheader.php'); ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> URL Payment </h3>
              <nav aria-label="breadcrumb">
                
              </nav>
            </div>
            <?php
			$url='https://bitpay.com/api/rates';
			$json=json_decode( file_get_contents( $url ) );
			$dollar=$btc=0;
			
			foreach( $json as $obj ){
				if( $obj->code=='USD' )$btc=$obj->rate;
			}
			
            $dollar=1 / $btc; ?>
            <div class="row">
              
              <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">$100 URL Shortener Payment</h4>
                    <p class="card-description"> <small>You need to Send an amount of <?php echo "$100 credit = " . round( $dollar * 100,8 )."BTC";
                        ?> to <strong><b>1Houd7xVhGLnyzLRFoN9gDfv248tyzvJk7</b></strong> then press confirm to confirm your deposit</small> </p></br>
                        <form class="forms-sample" action="boss.php" method="POST">
                            <div class="form-group row">
                              <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Username</label>
                              <div class="col-sm-9">
                                <input type="text" class="form-control" name="name" id="exampleInputUsername2" placeholder="Username" required/>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Email</label>
                              <div class="col-sm-9">
                                <input type="email" class="form-control" name="email" id="exampleInputEmail2" placeholder="Email" required/>
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            
                            <span class="input-group-text bg-primary text-white">$</span>
                          </div>
                          <input type="text" placeholder="100" disabled class="form-control" aria-label="Amount (to the nearest dollar)">
                          <div class="input-group-append">
                            <span class="input-group-text">.00</span>
                            <input type="hidden" class="form-control" name="amyt" value="$100" id="exampleInputEmail2" placeholder="">
                          </div>
                        </div>
                      </div>
                      <div class="form-check form-check-flat form-check-primary">
                        <label class="form-check-label">
                          <input type="checkbox" class="form-check-input" required/> I have send exactly <?php echo "$100 credit = " . round( $dollar * 100,8 )."BTC";
                          ?> to 1Houd7xVhGLnyzLRFoN9gDfv248tyzvJk7</label>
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