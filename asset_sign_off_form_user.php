<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include 'define.php';
  require_once "database/db.php";

  //Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }
  
  // Retrieving the user's ID from the session
  $id = $_SESSION['id'];

  // Initializing variables for various messages and setting the current date
  $msg = "";
  $msg11 = "";
  $msg_app_by = "";
  $msg_ibs = "";
  $msg_err_input = "";
  $msg_del_file = "";
  $today = date("d/m/Y"); 

  // Retrieving user data from the GET parameters
  $user = $_GET['user'];

  // Querying the database to check permissions for form 2 for a specific user
  $permission_f2 = "SELECT * FROM form_2 JOIN user ON form_2.user_id_f2 = user.form_userid WHERE form_userid='$user' LIMIT 1";
  $sql_permission = mysqli_query($link, $permission_f2);
  $row_permission= mysqli_fetch_assoc($sql_permission);

  // Extracting form 2 permissions for the user
  $f2_per = $row_permission['permission_f2'];

  // Submit asset sign off form for user
  if(isset($_POST['submit_form_2'])){
    // Retrieving data from the submitted form
    $user = $_POST['user'];
    $datesignoff_f2 = $_POST['datesignoff_f2'];

    // general details
    // Escaping and sanitizing input data to prevent SQL injection
    $designation_f2 = $link -> real_escape_string($_POST['designation_f2']);
    $department_f2 = $link -> real_escape_string($_POST['department_f2']);
    $fullname = $link -> real_escape_string($_POST['fullname']);

    // assets details
    $asset_f2 = $link -> real_escape_string($_POST['asset_f2']);
    $assetno_f2 = $link -> real_escape_string($_POST['assetno_f2']);
    $model_f2 = $link -> real_escape_string($_POST['model_f2']);
    $serial_f2 = $link -> real_escape_string($_POST['serial_f2']);
    $brand_f2 = $link -> real_escape_string($_POST['brand_f2']);
    $processor_f2 = $link -> real_escape_string($_POST['processor_f2']);
    $os_f2 = $link -> real_escape_string($_POST['os_f2']);
    $hd_space_f2 = $link -> real_escape_string($_POST['hd_space_f2']);
    $memory_f2 = $link -> real_escape_string($_POST['memory_f2']);
    $software_f2 = $link -> real_escape_string($_POST['software_f2']);
    $tnu_f2 = $link -> real_escape_string($_POST['tnu_f2']);
    $remarks_f2 = $link -> real_escape_string($_POST['remarks_f2']);

    // settings
    $domain_user_f2 = $_POST['domain_user_f2'];
    $lan_mac_id_f2 = $_POST['lan_mac_id_f2'];
    $wifi_mac_id_f2 = $_POST['wifi_mac_id_f2'];

    $assetlists = $_POST['assetlists'];
    $chk ="";
    $userss = $_POST['userss'];

    // Checking if the OS field is not empty
    if(!empty($os_f2)){
      // Checking if a record already exists for the user in the form_2 table
      $checkuserid = "SELECT * FROM form_2 WHERE user_id_f2='$user' LIMIT 1";
      $res_u = mysqli_query($link, $checkuserid);

      if(mysqli_num_rows($res_u) > 0){
        // Updating existing form_2 record
        $query_run = mysqli_query($link, "UPDATE form_2 SET last_update_f2 = '$today', datesignoff_f2 = '$datesignoff_f2', designation_f2 = '$designation_f2', department_f2 = '$department_f2', asset_f2 = '$asset_f2', assetno_f2 = '$assetno_f2', model_f2 = '$model_f2', serial_f2 = '$serial_f2', brand_f2 = '$brand_f2', processor_f2 = '$processor_f2', os_f2 = '$os_f2', hd_space_f2 = '$hd_space_f2', memory_f2 = '$memory_f2', software_f2 = '$software_f2', tnu_f2 = '$tnu_f2', remarks_f2 = '$remarks_f2', domain_user_f2 = '$domain_user_f2', lan_mac_id_f2 = '$lan_mac_id_f2', wifi_mac_id_f2 = '$wifi_mac_id_f2' WHERE user_id_f2 = '$user'");

        if($query_run){
          // Additional functionality - processing asset lists
          // Loop through existing asset records and update/delete as needed
          $select_asset = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a ='$userss'");
          $array_inserted = array();

          while($datainserted = mysqli_fetch_array($select_asset))
          {
            $array_inserted[] = $datainserted['other_asset'];
          }

          ########## delete code ######
          foreach($array_inserted as $k1=>$v1){
            if(!in_array($v1,$assetlists)){
              $sql4 = mysqli_query($link, "DELETE FROM form_2_asset WHERE user_id_f2a='$userss' AND other_asset ='$v1'");

            }
          }

          // Loop through submitted asset lists to insert/update records
          #############################
          foreach($assetlists as $items){
            $chk .= $items." , ";

            $insert_again = "INSERT INTO form_2_asset(user_id_f2a, other_asset) VALUES ('$userss', '$items')";
            $insert_run =mysqli_query($link, $insert_again) or die(mysqli_error($link));

            $update_f2_others_col = mysqli_query($link, "UPDATE form_2 SET others_f2 = '$chk' WHERE user_id_f2 = '$user'");

          }

          // Success message
          $msg11 = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        

        }else{
          // Error message if the query fails
          $msg11 = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        }

      }else{
        $query_run = mysqli_query($link, "UPDATE form_2 SET last_update_f2 = '$today', datesignoff_f2 = '$datesignoff_f2', designation_f2 = '$designation_f2', department_f2 = '$department_f2', asset_f2 = '$asset_f2', assetno_f2 = '$assetno_f2', model_f2 = '$model_f2', serial_f2 = '$serial_f2', brand_f2 = '$brand_f2', processor_f2 = '$processor_f2', os_f2 = '$os_f2', hd_space_f2 = '$hd_space_f2', memory_f2 = '$memory_f2', software_f2 = '$software_f2', tnu_f2 = '$tnu_f2', remarks_f2 = '$remarks_f2', domain_user_f2 = '$domain_user_f2', lan_mac_id_f2 = '$lan_mac_id_f2', wifi_mac_id_f2 = '$wifi_mac_id_f2' WHERE user_id_f2 = '$user'");

        if($query_run){

          $select_asset = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a ='$userss'");
          $array_inserted = array();

          while($datainserted = mysqli_fetch_array($select_asset))
          {
            $array_inserted[] = $datainserted['other_asset'];
          }

          ########## delete code ######
          foreach($array_inserted as $k1=>$v1){
            if(!in_array($v1,$assetlists)){
              $sql4 = mysqli_query($link, "DELETE FROM form_2_asset WHERE user_id_f2a='$userss' AND other_asset ='$v1'");

            }
          }

          // Loop through submitted asset lists to insert/update records
          #############################
          foreach($assetlists as $items){
            $chk .= $items." , ";

            $insert_again = "INSERT INTO form_2_asset(user_id_f2a, other_asset) VALUES ('$userss', '$items')";
            $insert_run =mysqli_query($link, $insert_again) or die(mysqli_error($link));

            $update_f2_others_col = mysqli_query($link, "UPDATE form_2 SET others_f2 = '$chk' WHERE user_id_f2 = '$user'");

          }

          // Success message
          $msg11 = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";

        }

      }
    }

  }

  // Submit form issued by
  if(isset($_POST['save_issued_by'])){
    // Retrieving user ID from the GET parameter
    $user = $_GET['user'];
  
    // issued by
    // Sanitizing and retrieving data from the form
    $ib_name_f2 = $link -> real_escape_string($_POST['ib_name_f2']);
    $ib_d_f2 = $link -> real_escape_string($_POST['ib_d_f2']);
    $ib_date_f2 = $_POST['ib_date_f2'];

    // Checking if a record already exists in the 'signature' table for the user with status '3'
    $checkuserid = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);

    if(mysqli_num_rows($res_u) > 0){
      // If a record exists, update it with the new information
      $query_run = mysqli_query($link, "UPDATE signature SET ib_name_f2 = '$ib_name_f2', ib_d_f2 = '$ib_d_f2', ib_date_f2 = '$ib_date_f2' WHERE user_id_s = '$user' AND status='3'");

      if($query_run){
        // Success message if the update query succeeds
        $msg_ibs= "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }else{
        // Error message if the update query fails
        $msg_ibs = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

    }else{ 
      // Assuming $ap_d_f2 is a different value for the second occurrence  
      $sql = "INSERT INTO signature (user_id_s, status, ib_name_f2, ib_d_f2, ib_date_f2) VALUES ('$user', '3', '$ib_name_f2', '$ib_d_f2', '$ib_date_f2')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        // Success message if the insert query succeeds
        $msg_ibs = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }

  }

  // Submit form save approved by
  if(isset($_POST['save_approved_by'])){
    // Retrieving user ID from the GET parameter
    $user = $_GET['user'];

    //issued by
    // Sanitizing and retrieving data from the form
    $ap_name_f2 = $link -> real_escape_string($_POST['ap_name_f2']);
    $ap_d_f2 = $link -> real_escape_string($_POST['ap_d_f2']);
    $ap_date_f2 = $_POST['ap_date_f2'];
    $app_remarks_f2 = $link -> real_escape_string($_POST['app_remarks_f2']);

    // Checking if a record already exists in the 'approval_by' table for the user
    $checkuserid = "SELECT * FROM approval_by WHERE user_id_ap='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // If a record exists, update it with the new information
      $query_run = mysqli_query($link, "UPDATE approval_by SET ap_name_f2 = '$ap_name_f2', ap_d_f2 = '$ap_d_f2', ap_date_f2 = '$ap_date_f2', app_remarks_f2 = '$app_remarks_f2' WHERE user_id_ap = '$user'");

      if($query_run){
        // Success message if the update query succeeds
        $msg_app_by= "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }else{
        // Error message if the update query fails
        $msg_app_by = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

    }else{   
      $sql = "INSERT INTO approval_by (user_id_ap, ap_name_f2, ap_d_f2, ap_d_f2, app_remarks_f2) VALUES ('$user', '$ap_name_f2', '$ap_d_f2', '$ap_d_f2', '$app_remarks_f2')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        // Success message if the insert query succeeds
        $msg_app_by = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }

  }

  // Submit/edit user signature
  if(isset($_POST['signaturesubmit_ib'])){ 
    // Retrieve data from the form
    $signature = $_POST['signature'];
    $user = $_POST['user'];
    $signatureFileName = uniqid().'.png'; // Generate a unique filename for the signature image
    $signature = str_replace('data:image/png;base64,', '', $signature); // Remove prefix to keep base64 data only
    $signature = str_replace(' ', '+', $signature); // Replace spaces with '+' (if present)
    $data = base64_decode($signature); // Decode base64 data to obtain the image binary data
    $file = 'signatures/'.$signatureFileName; // File path to store the signature image
    
    // Save the image data to a file
    file_put_contents($file, $data);

    // Check if a signature record exists with status '3' for the user
    $checkuserid = "SELECT * FROM signature WHERE status='3' AND user_id_s='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // Update existing signature record with the new signature details
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName', `status` = '3', `date_sign` = '$today' WHERE `user_id_s` = '$user' AND status='3'") or die(mysqli_error());
      
      if($query_run){
        $msg_ib = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg_ib = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }else{
      // If no existing signature record found, insert a new signature record
      $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) VALUES ('$signatureFileName', '$user', '3', '$today')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        $msg_ib = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg_ib = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
     
    }
  } 

?>

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Asset Sign Off Form</h1>
    
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
        <li class="breadcrumb-item active">Asset Sign Off Form</li>
      </ol>
    </nav> 
  </div><!-- End Page Title -->

  <!-- Detail asset sign off -->
  <section class="section profile">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-body pt-3">
            <!-- Asset Sign Off Edit Form -->
            <form action="#" method="post">

              <?php
                // Retrieving the user ID from the GET parameter
                $id = $_GET['user'];

                // Query to fetch data related to user from form_1 table
                $select_form_1 ="SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                $sql1 = mysqli_query($link, $select_form_1);
                $row = mysqli_fetch_assoc($sql1);

                // Query to fetch data from form_2 table
                $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$id'";
                $sql2 = mysqli_query($link, $select_form_2);
                $row2 = mysqli_fetch_assoc($sql2);

                // Query to fetch data from approval_by table
                $select_approval_by ="SELECT * FROM approval_by WHERE user_id_ap='$id'";
                $sql3 = mysqli_query($link, $select_approval_by);
                $row3 = mysqli_fetch_assoc($sql3);
              ?>

              <!-- display message -->
              <?php echo $msg11; ?>
              
              <!-- Hidden input field to store the user ID obtained from the URL parameter -->
              <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
        
              <!-- Print session -->
              <?php
                $user = $_GET['user'];
                $select = "SELECT * FROM user WHERE form_userid = '$user'";
                $sql2 = mysqli_query($link, $select);
                $row2222qq = mysqli_fetch_assoc($sql2);

                if($row2222qq['companyidd'] == "1"){
                  // If the company ID is 1, display a link to print a specific form
                  ?>
                  <div align="right">
                    <a href="print/asset_sign_off_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                }else{
                  // If the company ID is not 1, display a link to print another form
                  ?>
                  <div align="right">
                    <a href="print/asset_sign_off_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                }
              ?>

              <!-- Date Fields-->
              <div class="form-group row">
                <label for="date" class="col-sm-2 col-form-label">Date</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" id="datesignoff_f2" value="<?php echo $row2['datesignoff_f2']; ?>" name="datesignoff_f2" readonly>
                </div>
              </div>

              <hr>
              <h6><b>GENERAL DETAILS</b></h6> <!-- Title header -->

              <!-- Employee Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">Employee</label>
                <div class="col-sm-5">
                  <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                </div>
                <div class="col-sm-5">
                  <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                </div>
              </div>

              <!-- Staff ID Fields -->
              <div class="row mb-3">
                <label for="date" class="col-sm-2 col-form-label">Staff ID</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="staffid_f1" value="<?php echo $row['staffid_f1']; ?>" name="staffid_f1" readonly>
                </div>
              </div>

              <!-- Ic Number Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">IC Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="ic_no_emp_f2" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']?>" name="ic_no_emp_f2" readonly>
                </div>
              </div>

              <!-- Contact Number Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">Contact Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="phoneemp_f2" value="<?php echo $row['hp_f1']?>" name="phoneemp_f2" readonly>
                </div>
              </div>

              <!-- Email Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">Email</label>
                <div class="col-sm-10">
                  <input type="email" class="form-control" value="<?php echo $row['emailc_f1']?>" id="email_f2" name='email_f2' readonly>
                </div>
              </div>

              <!-- Designation Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row2['designation_f2']?>" name="designation_f2" id="designation_f2" name="designation_f2" required>
                </div>
              </div>

              <!-- Department Fields -->
              <div class="row mb-3">
                <label for="firstname" class="col-sm-2 form-label">Department <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" style="text-transform: capitalize;" id="department_f2" name="department_f2" value="<?php echo $row2['department_f2']?>" required>
                </div>
              </div>

              <hr>
              <h6><b>ASSETS DETAILS</b></h6> <!-- Title header -->
      
              <!-- Asset name Fields -->
              <div class="row  mb-3">
                <label for="employee" class="col-sm-2 form-label">Asset Name <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="asset_f2" style="text-transform: capitalize;" name="asset_f2" value="<?php echo $row2['asset_f2']?>" required>
                </div>
              </div>

              <!-- Asset no Fields -->
              <div class="row  mb-3">
                <label for="employee" class="col-sm-2 form-label">Asset No.# <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="assetno_f2" style="text-transform: capitalize;" name="assetno_f2" value="<?php echo $row2['assetno_f2']?>" required>
                </div>
              </div>

              <!-- Model Fields -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">Model <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="model_f2" style="text-transform: capitalize;" name="model_f2" value="<?php echo $row2['model_f2']?>" required>
                </div>
              </div>

              <!-- Serial no Fields -->
              <div>
                <div class="row  mb-3">
                <label for="ic_no" class="col-sm-2 form-label">Serial No.# <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="serial_f2" style="text-transform: capitalize;" name="serial_f2" value="<?php echo $row2['serial_f2']?>" required>
                </div>
              </div>

              <!-- Brand Fields -->
              <div class="row  mb-3">
                <label for="designation" class="col-sm-2 form-label">Brand <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="brand_f2" style="text-transform: capitalize;" name="brand_f2" value="<?php echo $row2['brand_f2']?>" required>
                </div>
              </div>

              <!-- Processor Fields -->
              <div class="form-row">
                <div class="row  mb-3">
                <label for="department" class="col-sm-2 form-label">Processor <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="processor_f2" style="text-transform: capitalize;" name="processor_f2" value="<?php echo $row2['processor_f2']?>" required>
                </div>
              </div>

              <!-- OS Fields -->
              <div class="row  mb-3">
                <label for="email" class="col-sm-2 form-label">OS <span class="required">*</span></label>
                <div class="col-sm-10">
                  <select class="form-select" style="width: 100% !important;" class="form-control sform" id="os_f2" name="os_f2" required>    
                    <?php
                      if($row2['os_f2'] == "Mac OS")
                      {
                        ?>
                        <option value="<?php echo $row2['os_f2'] ?>">Mac OS</option>
                        <option value="Windows 10">Windows 10</option>
                        <option value="Windows 10 Pro">Windows 10 Pro</option>
                        <option value="Windows 11">Windows 11</option>
                        <option value="Linux">Linux</option>

                        <?php
                      }else if($row2['os_f2'] == "Windows 10"){
                        ?>
                        <option value="<?php echo $row2['os_f2'] ?>">Windows 10</option>
                        <option value="Windows 10 Pro">Windows 10 Pro</option>
                        <option value="Mac OS">Mac OS</option>
                        <option value="Windows 11">Windows 11</option>
                        <option value="Linux">Linux</option>

                        <?php
                      }else if($row2['os_f2'] == "Windows 11"){
                        ?>
                        <option value="<?php echo $row2['os_f2'] ?>">Windows 11</option>
                        <option value="Mac OS">Mac OS</option>
                        <option value="Windows 10">Windows 10</option>
                        <option value="Windows 10 Pro">Windows 10 Pro</option>
                        <option value="Linux">Linux</option>

                        <?php
                      }else if($row2['os_f2'] == "Linux"){
                        ?>
                        <option value="<?php echo $row2['os_f2'] ?>">Linux</option>
                        <option value="Mac OS">Mac OS</option>
                        <option value="Windows 10">Windows 10</option>
                        <option value="Windows 10 Pro">Windows 10 Pro</option>
                        <option value="Windows 11">Windows 11</option>

                        <?php
                      }else if($row2['os_f2'] == "Windows 10 Pro"){
                        ?>
                        <option value="<?php echo $row2['os_f2'] ?>">Windows 10 Pro</option>
                        <option value="Windows 10">Windows 10</option>
                        <option value="Mac OS">Mac OS</option>
                        <option value="Windows 11">Windows 11</option>
                        <option value="Linux">Linux</option>

                        <?php
                      }else{
                        ?>
                        <option disabled selected value="">Choose..</option>
                        <option value="Mac OS">Mac OS</option>
                        <option value="Windows 10">Windows 10</option>
                        <option value="Windows 10 Pro">Windows 10 Pro</option>
                        <option value="Windows 11">Windows 11</option>
                        <option value="Linux">Linux</option>
                        <?php
                      }
                    ?>
                  </select>
                </div>
              
              </div>

              <!-- HDD Space Fields -->
              <div class="form-row">
                <div class="row  mb-3">
                  <label for="department" class="col-sm-2 form-label">HDD Space (GB) <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="hd_space_f2" name="hd_space_f2" value="<?php echo $row2['hd_space_f2']?>" required>
                  </div>
                </div>
                
                <!-- Memory Fields -->
                <div class="row  mb-3">
                  <label for="email" class="col-sm-2 form-label">Memory (GB) <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="memory_f2" name='memory_f2' value="<?php echo $row2['memory_f2']?>" required>
                  </div>
                </div>
              </div>

              <!-- Software Fields -->
              <div class="form-row">
                <div class="row  mb-3">
                  <label for="email" class="col-sm-2 form-label">Software's <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="software_f2" style="text-transform: capitalize;" name='software_f2' value="<?php echo $row2['software_f2']?>" required>
                  </div>
                </div>
              </div>
              
              <!-- Tools & utilities Fields -->
              <div class="form-row">
                <div class="row  mb-3">
                  <label for="email" class="col-sm-2 form-label">Tools & Utilities <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="tnu_f2" style="text-transform: capitalize;" name='tnu_f2' value="<?php echo $row2['tnu_f2']?>" required>
                  </div>
                </div>
              </div>

              <div class="form-row">

                <?php
                  // Retrieving user ID from the URL parameter 'user'
                  $user = $_GET['user'];

                  // Query to select data from 'form_2_asset' table based on the user ID
                  $sqll_form_asset = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a  = '$user'");
                
                  // Initializing an array to store retrieved data
                  $array_inserted = array();

                  // Fetching data from the query results and storing in the array
                  while($datainserted = mysqli_fetch_array($sqll_form_asset))
                  {
                    // Storing 'other_asset' values into the array
                    $array_inserted[] = $datainserted['other_asset'];
                  }

                ?>

                <!-- Hidden input field to store the user ID -->
                <input type="hidden" name="userss" id="userss" value="<?= $user; ?>">

                <!-- Others Fields -->
                <div class="row mb-3">
                  <label for="department" class="col-sm-2 form-label">Others <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <div class="form-check">
                      <?php
                        // SQL query to select all data from the 'company_asset' table
                        $asset = "SELECT * FROM company_asset";
                        $q = mysqli_query($link, $asset);

                        // Checking if there are rows fetched from the query result
                        if(mysqli_num_rows($q) > 0){
                          // Iterating through the fetched rows using foreach loop
                          foreach($q as $assets){
                            // Checking if the 'asset_name' from the current row exists in the $array_inserted
                            if(in_array($assets['asset_name'],$array_inserted)){
                              // If 'asset_name' exists in $array_inserted, set the $style variable to 'checked'
                              $style = "checked='checked'";
                            }else{
                              // If 'asset_name' doesn't exist in $array_inserted, set the $style variable to an empty string
                              $style = "";
                            }
                            ?>
                              <input class="form-check-input" <?php echo $style; ?> type="checkbox" name="assetlists[]" value="<?= $assets['asset_name']; ?>" /> <?= $assets['asset_name']; ?> <br/>   
                            <?php

                          }
                        }else{
                          echo "No record found";
                        }
                      ?>
                    </div>
                  </div>
                </div>

              </div>
        
              <!-- Remarks Fields -->
              <div class="form-row">
                <div class="row  mb-3">
                  <label for="email" class="col-sm-2 form-label">Remarks</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="remarks_f2" style="text-transform: capitalize;" name='remarks_f2' value="<?php echo $row2['remarks_f2']?>">
                  </div>
                </div>
              </div>

              <hr>
              <h6><b>SETTINGS</b></h6> <!-- Title header -->
    
              <!-- Domain user Fields -->
              <div class="row  mb-3">
                <label for="employee" class="col-sm-2 form-label">Domain User <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="domain_user_f2" name="domain_user_f2" value="<?php echo $row2['domain_user_f2']?>" required>
                </div>
              </div>

              <!-- Lan mac ID Fields -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">LAN MAC ID <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="lan_mac_id_f2" name="lan_mac_id_f2" value="<?php echo $row2['lan_mac_id_f2']?>" required>
                </div>
              </div>

              <!-- Wifi Mac id Fields -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">WIFI MAC ID <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="wifi_mac_id_f2" name="wifi_mac_id_f2" value="<?php  echo $row2['wifi_mac_id_f2']?>" required>
                </div>
                </div>
              </div>

              <br>

              <!-- Button submit -->
              <?php
                // Retrieving the user ID from the URL parameter 'user'
                $user = $_GET['user'];

                // Query to fetch data from 'form_2' table for the specific user
                $select1 ="SELECT * FROM form_2 WHERE user_id_f2='$user'";
                $sql1 = mysqli_query($link, $select1);
                $row1 = mysqli_fetch_assoc($sql1);

                // Fetching the 'permission_f2' value from the fetched row
                $rowww = $row1['permission_f2'];

                // Checking if 'permission_f2' is equal to "active"
                if($rowww == "1"){
                  ?>
                    <!-- Displaying a button for saving changes if permission is granted -->
                    <div class="row mb-3">
                      <label for="" class="col-sm-2 form-label"></label>
                      <div class="col-sm-10">
                        <button type="submit" name="submit_form_2" class="btn btn-primary">Save Changes</button>
                      </div>
                    </div>
                  <?php
                }
              ?>

            </form><!-- End Asset Sign Off Edit Form -->
 
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Issued by -->
  <section>
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-body pt-3">
            <h5 class="card-title"> Issued By:</h5>

            <form action="#" method="post">
              <?php
                // Query to fetch data from 'signature' table based on user ID and status
                $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
                $sql_sign = mysqli_query($link, $select_sign);
                $row_sign_n= mysqli_fetch_assoc($sql_sign);
              ?>

              <!-- Output message related -->
              <?php echo $msg_ibs; ?> 

              <!-- Input field for Name -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">Name <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="ib_name_f2" name="ib_name_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_name_f2']?>" required>
                </div>
              </div>

              <!-- Input field for Designation -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="ib_d_f2" name="ib_d_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_d_f2']?>" required>
                </div>
              </div>

              <!-- Input field for Date -->
              <div class="row  mb-3">
                <label for="phone" class="col-sm-2 form-label">Date <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="ib_date_f2" name="ib_date_f2" value="<?php echo $today; ?>" required>
                </div>
              </div>

              <div class="row mb-3">
                <label for="" class="col-sm-2 form-label"></label>
                <div class="col-sm-10">
                  <!-- Hidden input field for signature ID (used in JavaScript) -->
                  <input type="hidden" class="delete_id_value_signature" value="<?php echo $row_sign_n['id_s']; ?>">
                  <a href="javascript:void(0)" title="delete signature" onClick="deletesignature(<?php echo $row_sign_n['id_s']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_signature"><i class="bi bi-trash"></i></a>

                  <!-- Submit button to save changes -->
                  <button type="submit" name="save_issued_by" class="btn btn-primary">Save Changes</button>
                </div>
              </div>
        
            </form> <!-- End Form Submit -->

            <div class="form-row">
              <div class="form-group mb-3">
                <!-- Displaying any message related -->
                <?php echo isset($msg_ib)?$msg_ib:''; ?>

                <label for="sign">Sign Here:</label>
                
                <!-- Canvas for drawing the signature -->
                <div id="canvasDiv"></div>
                <br>

                <!-- Buttons for clearing and saving the signature -->
                <button type="button" class="btn btn-danger" id="reset-btn">Clear</button>
                <button type="button" class="btn btn-success" id="btn-save">Save</button>
                <br><br>

              </div>

              <!-- Form for signature submission (hidden by default) -->
              <form id="signatureform" action="#" style="display:none" method="post">
                <input type="hidden" id="signature" name="signature">
                <input type="hidden" name="signaturesubmit_ib" value="1">
                <input type="hidden" id="user" name="user" value="<?php echo $_GET['user']; ?>">
              </form>
              
            </div>  

            <?php
              // Retrieve user ID from the URL parameter 'user'
              $user = $_GET['user'];

              // Query to fetch signature data from the 'signature' table for a specific user with status '3'
              $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
              $sql_sign = mysqli_query($link, $select_sign);
              $row_sign= mysqli_fetch_assoc($sql_sign);

              // Check if a signature exists for the user
              if($row_sign['signature_name']){
                // Construct the path to the signature image file if a signature exists
                $img_sign = "signatures/" . $row_sign['signature_name'];

              }

            ?>

            Your Signature:
            <input type="hidden" value="<?php echo $row_sign['signature_name']; ?>" />
            <input type="hidden" value="<?php echo $user; ?>" />

            <br>
            <div class="form-group mb-3">
              <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">  
            </div>
            <br><br>

          </div>
        </div>
      </div>
    </div>       
  </section>

</main><!-- End #main -->

  

<?php
  // Including the footer to display footer content
  include('footer.php');
?>