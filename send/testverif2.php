<?php


// Turn off all error reporting
error_reporting(E_ALL & ~E_NOTICE);

header('content-type:text/html;charset=utf8');

include_once('server/server.php');
include_once('server/config.php');
$user_id = $_SESSION['user_id'];

// Connect to the database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);

// Check if the connection is successful

// Prepare SELECT statement to get the user's current balance
$query = $conn->prepare("SELECT email_balance FROM users WHERE id = ?");
$query->bind_param('i', $user_id);
$query->execute();
$result = $query->get_result();
$row = $result->fetch_assoc();



// Check if the user's balance is less than or equal to 0
if ($row['email_balance'] <= 0) {
    header('Location: val/balance-error.php');
    exit;
}

?>

<?php
include ('header.php');
// Get the selected state and quantity from the form submission
if (isset($_POST['state']) && isset($_POST['quantity'])) {
  $state = $_POST['state'];
  $quantity = (int)$_POST['quantity'];

  // Define the area codes for each state
  $area_codes = array(
    'wells' => array('1910200', '1910228', '1910231','1910232', '1910262','1910264', '1910297', '1910367','1910412', '1910620', '1828216','1828243', '1828473', '1828551', '1828582','1828606', '1828691', '1818844','1415201', '1415203', '1415205','1415207', '1415212', '1415219','1628224', '1415231', '1971201','1732456', '1732749', '1732894','1215200', '1215205', '1215212','1215213', '1215219', '1480200','1602201', '1928201', '1503200'),
    
     'boa' => array('1947201', '1313214', '1810217','1248320', '1248400', '1248789','1956212', '1956268', '1956309','1956310', '1956540', '1956570','1646200', '1332200', '1917202','1646203', '1917204', '1646207','1917208', '1917209', '1646210', '1917218','1646220', '1831251', '1831572','1530202', '1530201', '1530305','1530308', '1530320', '1530368','1530381', '1530613', '1530718','1530786', '1530863', '1530906', '1530996','1843200', '1854202', '1843209','1843214', '1843220', '1843224'),
     
    'alask' => array('1907202', '1907205', '1907227','1907223', '1907229', '1907230','1907231', '1907240', '1907242','1907250', '1907317', '1907350', '1907351','1907360', '1907440', '1907441','1907444', '1907519', '1907529','1907632', '1907635', '1907720','1907744', '1907748', '1907764','1907830', '1907884', '1907903', '1907947','1907980'),
    
     'fh' => array('1239200', '1239206', '1239207', '1239216', '1239227','1239231', '1239234', '1239249','1239253', '1239269', '1239272','1941201', '1941209', '1941216','1941224', '1941233', '1941243', '1941251','1941254', '1941264', '1941348','1941357', '1941348', '1941357','1941405', '1941447', '1941448','1941462', '1941465', '1941545','1941565', '1941567', '1941592', '1941705','1941713', '1941715', '1941718','1941812', '1941840', '1840962','1828207', '1828230', '1828231','1828242', '1828243', '1828273','1828275', '1828276', '1828279', '1828280', '1828301','1828545', '1919201', '1984209','1984219', '1919225', '1919318','1984439', '1828406', '1828457','1828719', '1828773', '1980200', '1704201','1980205', '1980214', '1980226','1980229', '1980230', '1980231','1980233', '1865200', '1865201','1865202', '1865203', '1865206','1865208', '1865210', '1865250', '1865255','1865214', '1865221', '1865258'),
     
          'cu' => array('1571201', '1703223', '1571278', '1571318', '1571340','1571363', '1703384', '1703424','1703457', '1571459', '1571529','1571585', '1571612', '1571789','1703944', '1571992', '1334389', '1334390','1334406', '1334447', '1334464','1334475', '1334494', '1334763','1334806','1480247','1480292','1520610','1602930','1602931','1480200','1480201','1602201','1928201','1480202','1623202','1602202','1623202','1602202','1480203','1623203','1602203','1480204','1602204',1623204,'1480205','1623205','1602205','1623205','1480206','1623206','1480208','1623208','1602209','1602210','1623212','1678508','1678768','1240224','1301252','1301366','1301370','1240372','1240388','1240454','1301569','1240654','1240702','1240750','1240793','1240801','1240805'),
      'afcu' => array('1505203', '1208202', '1385201', '1385204', '1385206', '1385207', '1385208','1385209', '1385210', '1385214','1385216', '1385223', '1385224', '1385225','1385226', '1385227', '1385228','1385229', '1385230', '1385231','1385232', '1385235', '1385236','1385237', '1385238', '1385239','1385240', '1385242', '1385245', '1385249','1385251','1385252', '1385253','1385259', '1385266', '1385272', '1385277','1385298','1385299', '1385309','1385319', '1385321', '1385329', '1385335','1385347','1385368','1385375', '1385405','1385414','1385448', '1385495','1385505','1385515','1385519','1385529','1385528','1385529','1385535','1385539','1385602','1385605','1385626','1385626','1385628','1385645','1385831','1385985','1505205', '1505206', '1505218', '1505219', '1505220', '1505220', '1505225', '1505228', '1505229', '1505234', '1505235', '1505238', '1505239', '1505249', '1505250', '1505251', '1505252', '1505259', '1505261', '1505263', '1505264', '1505267', '1505269', '1505270', '1505273', '1505274', '1505280', '1505288', '1505289', '1208283', '1208284', '1208340', '1208353', '1208371', '1208391', '1208407', '1208409', '1208501', '1208509', '1208515', '1435225', '1435237', '143523', '1435339', '1435720', '1435730', '1435233', '1435235' , '1435327', '1435393', '1435463', '1435531', '1435559', '1435590', '1435592', '1435691', '1435990', '1801201', '1801202', '1801205', '1801209',  '1801216', '1801219', '1801226', '1801227', '1801228', '1801229', '1801230', '1801231', '1801232', '1801235', '1801237', '1801241', '1801242', '1801244', '1801248' , '1801249', '1801252', '1385259', '1801259', '1385266', '1801271', '1385272', '1801275', '1801347', '1385347', '1385419', '1385421', '1385441', '1801875', '1801821'),
          
            'fcb' => array('1480247', '1480292', '1520610','1602421', '1480434', '1480434','1480476', '1602481', '1602583','1410212', '1443223', '1667225', '1443254','1410271', '1410279', '1410320','1443333', '1443336', '1410353','1443454', '1667458', '1443476','1410507', '1443510', '1410533','1410562', '1410570', '1410693', '1443699','1410703','1410731', '1443822','1443852', '1443871', '1443905', '1443924','1410934','1410991', '1443994','1443995', '1240319', '1410447', '1240517','1301532','1443538','1410707', '1240708','1240712','1443713','1443745', '1443812','1240856', '1443864', '1240904', '1443917','1443979',1760225,1442237,1442248,1442257,1760270,1760443,1760445,1760467,1760497,1760522,1760532,1760533,1760535,1760580,1760594,1760644,1760658,1760715,1760801,1760802,1760803,1760807,1760855,1949210),
            
            
    'cf' => array('1920298')
  );

  // Generate the specified number of phone numbers
  $phone_numbers = array();
  for ($i = 1; $i <= $quantity; $i++) {
    // Choose a random area code for the selected state
    $area_code = $area_codes[$state][array_rand($area_codes[$state])];

    // Generate a random 7-digit number
    $random_number = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

    // Combine the area code and random number to form the phone number
    $phone_number = $area_code . $random_number;

    // Add the generated phone number to the array of phone numbers
    $phone_numbers[] = $phone_number;
  }

  // Save the generated phone numbers in a text file with a random name
  $file_name = 'phone_numbers_' . uniqid() . '.txt';
  $file = fopen($file_name, 'w');
  foreach ($phone_numbers as $phone_number) {
    fwrite($file, $phone_number . PHP_EOL);
  }
  fclose($file);

  // Output the generated phone numbers





?>
<!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="page-header">
            <h3 class="page-title"> Result </h3>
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
                  <h4 class="card-title"><?php 
  // Output a download button for the text file
  echo '<br><a href="' . $file_name . '" download>Download</a><br>';

  // Delete the text file once it has been downloaded
  if (isset($_GET['download']) && $_GET['download'] == 'true') {
    unlink($file_name);
  }
} else {
  echo 'Please select a state and quantity.';
} ?> </h4>
                  <p class="card-description"> <?   echo 'Generated phone numbers:<br>';
  foreach ($phone_numbers as $index => $phone_number) {
    echo $phone_number . '<br>';
  } ?> </p>
                  <form class="forms-sample" method="POST" action="testverif2.php">
                    
                    
                       <div class="form-group">
                      <label for="exampleInputUsername1">Select Area Code</label>
                      <select name="state" class="form-control" id="exampleInputUsername1"  required >
                                     <option value="wells">Wells</option>
                                     <option value="boa">BOA</option>
                                     <option value="alask">AlaskaFU</option>
                                      <option value="fh">First Horizon</option>
                                     <option value="cf">Community First</option>
                                     
                                     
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
