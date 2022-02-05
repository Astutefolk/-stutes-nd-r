<?php
include ('header.php');
?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> SMS </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">SMS Sender</li>
              </ol>
            </nav>
          </div>
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Select amount of numbers you will like to send</h4>
                  <p class="card-description">This is just a dummy <code>the amount of numbers</code> you select doesn't matter, you can send beyond and below</p>
                  <div class="template-demo">
                    <button type="button" class="btn btn-primary btn-fw" onclick="document.location.href='send/10.php';" />1 number</button>
                    <button type="button" class="btn btn-inverse-info btn-fw" onclick="document.location.href='send/10.php';" />3 numbers</button>
                     <button type="button" class="btn btn-inverse-info btn-fw" onclick="document.location.href='send/10.php';" />10 numbers</button>
                      <button type="button" class="btn btn-success btn-fw" onclick="document.location.href='send/10.php';" />20 numbers</button>
                     <button type="button" class="btn btn-dark btn-fw" onclick="document.location.href='send/10.php';" />50 numbers</button>
                    <button type="button" class="btn btn-secondary btn-fw" onclick="document.location.href='send/10.php';" />100 numbers</button>
                    <button type="button" class="btn btn-success btn-fw" onclick="document.location.href='send/10.php';" />200 numbers</button>
                    <button type="button" class="btn btn-info btn-fw" onclick="document.location.href='send/10.php';" />500 numbers</button>
                    <button type="button" class="btn btn-dark btn-fw" onclick="document.location.href='send/10.php';" />1000 numbers</button>

                  </div>
                </div>
                  <div class="card-body">
                  <h4 class="card-title">Number Editor</h4>
                  <p class="card-description">Edit your Leads <code>for easy</code> Sendout</p>
                  <div class="template-demo">
                    <button type="button" class="btn btn-inverse-primary btn-fw" onclick="document.location.href='edit.php';" />Edit Leads</button> 
 
                  </div>
                </div>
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
$query = $conn->prepare("SELECT info FROM users WHERE id = ?");
$query->bind_param('i', $user_id);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();

if ($row['info'] <= 0) {
   echo ' <div class="card-body">
                  <h4 class="card-title">Higher Sendout</h4>
                  <p class="card-description">Higher sendout for <code>for pro</code> users only</p><code>You will join the pro user once you used up to 20,000 credits.
                  <div class="template-demo">
                    <button type="button" class="btn btn-inverse-primary btn-fw">2000 numbers</button>
                    <button type="button" class="btn btn-inverse-secondary btn-fw">5000 numbers</button>
                    <button type="button" class="btn btn-inverse-success btn-fw">6000 numbers</button>
                    <button type="button" class="btn btn-inverse-danger btn-fw">7000 numbers</button>
                    <button type="button" class="btn btn-inverse-warning btn-fw">10000 numbers</button>
                    <button type="button" class="btn btn-inverse-info btn-fw">13000 numbers</button>
                    <button type="button" class="btn btn-inverse-dark btn-fw">15000 numbers</button>
                  </div>
                </div> ';

}
 else { 
 echo '
                <div class="card-body">
                  <h4 class="card-title">Higher Sendout</h4>
                  <p class="card-description">You are a <code>pro user</code> you can send higher numbers</p>
                  <div class="template-demo">
                  <a href="send/clicks.php">
                    <button type="button"  class="btn btn-inverse-primary btn-fw">2000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-secondary btn-fw">5000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-success btn-fw">6000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-danger btn-fw">7000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-warning btn-fw">10000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-info btn-fw">13000 numbers</button></a>
                    <a href="send/clicks.php">
                    <button type="button" class="btn btn-inverse-dark btn-fw">15000 numbers</button></a>
                  </div>
                </div> ';
}
?>
           
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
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
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
    <script src="assets/js/settings.js"></script>
    <script src="assets/js/todolist.js"></script>
    <!-- endinject -->
</body>

</html>