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
                  <li class="breadcrumb-item active" aria-current="page">sms sender page</li>
                </ol>
              </nav>
            </div>
            <div class="row">
             
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Smtp2Sms SENDER</h4>
                    <p class="card-description"><a href="../edit.php">Click here</a> to automatically add Comma (,) to your leads   </p>
                    <form class="forms-sample" action="send_mail.php" method="POST" enctype="multipart/form-data">
                    
                    
                      <div class="form-group">
                        <label>Recipient:</label>
                        <input type="text" name="recipient_list" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <textarea type="text" name="recipient_list" class="form-control file-upload-info"  placeholder="1231333459@vtext.com, 12345678901@tmomail.net, 1425635322@txt.att.net"></textarea>
                          
                        </div>
                      </div>
                        <div class="form-group">
                        <label for="exampleInputCity1">From Email</label>
                        <input type="email" name="from_email" placeholder="Youremail@yourdomain.com" class="form-control" minlength="" maxlength="" id="exampleInputCity1" placeholder="" required/>
                      </div>
                        <div class="form-group">
                        <label for="exampleInputCity1">From Name</label>
                        <input type="text" name="from_name" class="form-control" minlength="" maxlength="" placeholder="Astute" id="exampleInputCity1" placeholder="" required/>
                      </div>
                      
                      <div class="form-group">
                        <label for="exampleInputCity1">Subject</label>
                        <input type="text" name="subject" class="form-control" minlength="" maxlength="" placeholder="Astute Sender" id="exampleInputCity1" placeholder="" required/>
                     
                        
                      </div>
                     
                      <div class="form-group">
                        <label for="exampleTextarea1">Content</label>
                        <textarea class="form-control" id="exampleTextarea1" name="text_letter" placeholder="Input your Texts" rows="4" /></textarea>
                      </div>
                       <div class="form-group">
                        <label for="exampleTextarea1">Upload Letter</label>
                        <input type="file" class="form-control" id="exampleTextarea1" name="html_letter"/>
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