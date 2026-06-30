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

  // Submit asset sign off form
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
          $msg11 = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Data update successfully!  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        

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

    //issued by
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
 
    // issued by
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

  // issued by (sign of staff) signature
  if(isset($_POST['image'])){ 
    // Retrieve data from the form
    $signature = $_POST['image'];
    $user = $_POST['user'];
    $signatureFileName = uniqid().'.png'; // Generate a unique filename for the signature image
    $signature = str_replace('data:image/png;base64,', '', $signature); // Remove prefix to keep base64 data only
    $signature = str_replace(' ', '+', $signature); // Replace spaces with '+' (if present)
    $data = base64_decode($signature);  // Decode base64 data to obtain the image binary data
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

    <!-- breadcrumb title -->
    <?php
      // Checking the role condition
      if($role == "1"){
        // Breadcrumb navigation for role "1"
        ?>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
            <li class="breadcrumb-item active">Asset Sign Off Form</li>
          </ol>
        </nav>
        <?php
      }else{
        // Breadcrumb navigation for other roles
        ?>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
            <li class="breadcrumb-item active">Asset Sign Off Form</li>
          </ol>
        </nav>
        <?php
      }
    ?>
  </div><!-- End Page Title -->

  <?php
    $select_form_2_permission ="SELECT * FROM form_2 WHERE user_id_f2='$user'";
    $sql1_permission = mysqli_query($link, $select_form_2_permission);
    $row1_permission = mysqli_fetch_assoc($sql1_permission);
  ?>

  <?php
    if($role == "1"){ // Admin section
    ?>

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <?php 
            // Checking the role condition
            if($role == "1"){
              // Query to fetch data from 'form_2' table for a specific user
              $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$user'";
              $sql1 = mysqli_query($link, $select_form_2);
              $row1 = mysqli_fetch_assoc($sql1);

              // Displaying a form switch based on permission for role '1'
              ?>
                <label class="form-check-label">Allow edited form</label>
                <div class="form-check form-switch">
                  <!-- Checkbox input with conditional checked attribute -->
                  <input class="form-check-input" <?php if($row1['permission_f2']=='1') {echo "checked";}?> onclick="toggleform2(<?php echo $row1['user_id_f2']; ?>, <?php echo $row1['permission_f2']; ?>)" type="checkbox" role="switch" id="check">   
                </div>
              <?php
            }
          ?>

          <div class="card">
            <div class="card-body pt-3">
              <!-- Asset sign off Edit Form -->
              <form action="#" method="post">

              
                <?php
                  // Retrieving user ID from GET parameter
                  $id = $_GET['user'];

                  // Fetching data from 'user' table joined with 'form_1' table based on user ID
                  $select_form_1 ="SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                  $sql1 = mysqli_query($link, $select_form_1);
                  $row = mysqli_fetch_assoc($sql1);

                  // Fetching data from 'form_2' table based on user ID
                  $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$id'";
                  $sql2 = mysqli_query($link, $select_form_2);
                  $row2 = mysqli_fetch_assoc($sql2);

                  // Fetching data from 'approval_by' table based on user ID
                  $select_approval_by ="SELECT * FROM approval_by WHERE user_id_ap='$id'";
                  $sql3 = mysqli_query($link, $select_approval_by);
                  $row3 = mysqli_fetch_assoc($sql3);
                  
                ?>

                <!-- Diplay message -->
                <?php echo $msg11; ?>

                <!-- Hidden input field to store the user ID obtained from the GET parameter 'user' -->
                <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
    

                <?php
                  // Fetching user ID from the GET parameter
                  $user = $_GET['user'];

                  // Query to fetch data from 'user' table based on the obtained user ID
                  $select = "SELECT * FROM user WHERE form_userid = '$user'";
                  $sql2 = mysqli_query($link, $select);
                  $row2222qq = mysqli_fetch_assoc($sql2);
      
                  // Checking a condition based on retrieved data
                  if($row2222qq['companyidd'] == "1"){
                    // Printing the link to a specific print form if 'companyidd' equals '1'
                    ?>
                    <div align="right">
                      <a href="print/asset_sign_off_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                  }else{
                    // Printing the link to another print form if 'companyidd' doesn't equal '1'
                    ?>
                    <div align="right">
                      <a href="print/asset_sign_off_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                  }
                ?>

                <!-- Date fields -->
                <div class="form-group row">
                  <label for="date" class="col-sm-2 col-form-label">Date <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" id="datesignoff_f2" value="<?php echo $row2['datesignoff_f2']; ?>" name="datesignoff_f2" required>
                  </div>
                </div>

                <hr>
                <h6><b>GENERAL DETAILS</b></h6> <!-- Header title -->

                <!-- employee name fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Employee</label>
                  <div class="col-sm-5">
                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                  </div>
                  <div class="col-sm-5">
                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                  </div>
                </div>

                <!-- Staff Id fields -->
                <div class="row mb-3">
                  <label for="date" class="col-sm-2 col-form-label">Staff ID</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="staffid_f1" value="<?php echo $row['staffid_f1']; ?>" name="staffid_f1" readonly>
                  </div>
                </div>

                <!-- Ic number fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">IC Number</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ic_no_emp_f2" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']?>" name="ic_no_emp_f2" readonly>
                  </div>
                </div>

                <!-- Contact number fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Contact Number</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="phoneemp_f2" value="<?php echo $row['hp_f1']?>" name="phoneemp_f2" readonly>
                  </div>
                </div>

                <!-- Email fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" class="form-control" value="<?php echo $row['emailc_f1']?>" id="email_f2" name='email_f2' readonly>
                  </div>
                </div>

                <!-- Designation fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row2['designation_f2']?>" name="designation_f2" id="designation_f2" name="designation_f2" required>
                  </div>
                </div>

                <!-- Department fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Department <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" style="text-transform: capitalize;" id="department_f2" name="department_f2" value="<?php echo $row2['department_f2']?>" required>
                  </div>
                </div>

                <hr>
                <h6><b>ASSETS DETAILS</b></h6> <!-- Title header -->

                <div>
                  <!-- Asset name fields -->
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Asset Name <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="asset_f2" style="text-transform: capitalize;" name="asset_f2" value="<?php echo $row2['asset_f2']?>" required>
                    </div>
                  </div>

                  <!-- Asset No fields -->
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Asset No.# <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="assetno_f2" style="text-transform: capitalize;" name="assetno_f2" value="<?php echo $row2['assetno_f2']?>" required>
                    </div>
                  </div>

                  <!-- Model fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">Model <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="model_f2" style="text-transform: capitalize;" name="model_f2" value="<?php echo $row2['model_f2']?>" required>
                    </div>
                  </div>
                  
                </div>

                <div>
                  <!-- Serial No fields -->
                  <div class="row  mb-3">
                    <label for="ic_no" class="col-sm-2 form-label">Serial No.# <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="serial_f2" style="text-transform: capitalize;" name="serial_f2" value="<?php echo $row2['serial_f2']?>" required>
                    </div>
                  </div>

                  <!-- Brand fields -->
                  <div class="row  mb-3">
                    <label for="designation" class="col-sm-2 form-label">Brand <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="brand_f2" style="text-transform: capitalize;" name="brand_f2" value="<?php echo $row2['brand_f2']?>" required>
                    </div>
                  </div>
                </div>

                <div class="form-row">
                  <!-- Processor fields -->
                  <div class="row  mb-3">
                    <label for="department" class="col-sm-2 form-label">Processor <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="processor_f2" style="text-transform: capitalize;" name="processor_f2" value="<?php echo $row2['processor_f2']?>" required>
                    </div>
                  </div>

                  <!-- OS fields -->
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

                </div>

                <div class="form-row">
                  <!-- HDD Space fields -->
                  <div class="row  mb-3">
                    <label for="department" class="col-sm-2 form-label">HDD Space (GB) <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="hd_space_f2" name="hd_space_f2" value="<?php echo $row2['hd_space_f2']?>" required>
                    </div>
                  </div>

                  <!-- Memory fields -->
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Memory (GB) <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="memory_f2" name='memory_f2' value="<?php echo $row2['memory_f2']?>" required>
                    </div>
                  </div>
                </div>

                 <!-- Software fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Software's <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="software_f2" style="text-transform: capitalize;" name='software_f2' value="<?php echo $row2['software_f2']?>" required>
                    </div>
                  </div>
                </div>

                <!-- Tools & utilities fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                  <label for="email" class="col-sm-2 form-label">Tools & Utilities <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="tnu_f2" style="text-transform: capitalize;" name='tnu_f2' value="<?php echo $row2['tnu_f2']?>" required>
                    </div>
                  </div>
                </div>

                <!-- Others fields -->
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
            
                <!-- Remarks fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Remarks</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="remarks_f2" style="text-transform: capitalize;" name='remarks_f2' value="<?php echo $row2['remarks_f2']?>">
                    </div>
                  </div>
                </div>

                <hr>
                <h6><b>SETTINGS</b></h6>  <!-- Title header -->

                <!-- Domain user fields -->
                <div class="row  mb-3">
                  <label for="employee" class="col-sm-2 form-label">Domain User <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="domain_user_f2" name="domain_user_f2" value="<?php echo $row2['domain_user_f2']?>" required>
                  </div>
                </div>

                <!-- Lan mac id fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">LAN MAC ID <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="lan_mac_id_f2" name="lan_mac_id_f2" value="<?php echo $row2['lan_mac_id_f2']?>" required>
                  </div>
                </div>

                <!-- Wifi mac ID fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">WIFI MAC ID <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="wifi_mac_id_f2" name="wifi_mac_id_f2" value="<?php  echo $row2['wifi_mac_id_f2']?>" required>
                  </div>
                </div>

                <br>

                <!-- Button submit -->
                <div class="row mb-3">
                  <label for="" class="col-sm-2 form-label"></label>
                  <div class="col-sm-10">
                    <button type="submit" name="submit_form_2" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>

              </form><!-- End Asset sign off Edit Form -->
            </div>
          </div>
        </div>

      </div>
     
    </section>

    <?php

  }else if($row1_permission['permission_f2'] == "1"){ // If permission active allow edit form for user
    ?>

      <section class="section profile">
        <div class="row">
          <div class="col-xl-12">
            <div class="card">
              <div class="card-body pt-3">
                <!-- Asset sign off Edit Form -->
                <form action="#" method="post">
                  <?php
                    // Retrieving user ID from GET parameter
                    $id = $_GET['user'];

                    // Fetching data from 'user' table joined with 'form_1' table based on user ID
                    $select_form_1 ="SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                    $sql1 = mysqli_query($link, $select_form_1);
                    $row = mysqli_fetch_assoc($sql1);

                    // Fetching data from 'form_2' table based on user ID
                    $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$id'";
                    $sql2 = mysqli_query($link, $select_form_2);
                    $row2 = mysqli_fetch_assoc($sql2);

                    // Fetching data from 'approval_by' table based on user ID
                    $select_approval_by ="SELECT * FROM approval_by WHERE user_id_ap='$id'";
                    $sql3 = mysqli_query($link, $select_approval_by);
                    $row3 = mysqli_fetch_assoc($sql3);
                    

                  ?>

                  <!-- Diplay message -->
                  <?php echo $msg11; ?>

                  <!-- Hidden input field to store the user ID obtained from the GET parameter 'user' -->
                  <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
        

                  <?php
                    // Fetching user ID from the GET parameter
                    $user = $_GET['user'];

                    // Query to fetch data from 'user' table based on the obtained user ID
                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                    $sql2 = mysqli_query($link, $select);
                    $row2222qq = mysqli_fetch_assoc($sql2);
          
                    // Checking a condition based on retrieved data
                    if($row2222qq['companyidd'] == "1"){
                      // Printing the link to a specific print form if 'companyidd' equals '1'
                      ?>
                      <div align="right">
                        <a href="print/asset_sign_off_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                      </div>
                      <?php
                    }else{
                      // Printing the link to another print form if 'companyidd' doesn't equal '1'
                      ?>
                      <div align="right">
                        <a href="print/asset_sign_off_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                      </div>
                      <?php
                    }
                  ?>

                  <!-- Date fields -->
                  <div class="form-group row">
                    <label for="date" class="col-sm-2 col-form-label">Date <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="date" class="form-control" id="datesignoff_f2" value="<?php echo $row2['datesignoff_f2']; ?>" name="datesignoff_f2" required>
                    </div>
                  </div>

                  <hr>
                  <h6><b>GENERAL DETAILS</b></h6> <!-- Header title -->

                  <!-- employee name fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Employee</label>
                    <div class="col-sm-5">
                      <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                    </div>
                    <div class="col-sm-5">
                      <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                    </div>
                  </div>

                  <!-- Staff Id fields -->
                  <div class="row mb-3">
                    <label for="date" class="col-sm-2 col-form-label">Staff ID</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="staffid_f1" value="<?php echo $row['staffid_f1']; ?>" name="staffid_f1" readonly>
                    </div>
                  </div>

                  <!-- Ic number fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">IC Number</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="ic_no_emp_f2" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']?>" name="ic_no_emp_f2" readonly>
                    </div>
                  </div>

                  <!-- Contact number fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Contact Number</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="phoneemp_f2" value="<?php echo $row['hp_f1']?>" name="phoneemp_f2" readonly>
                    </div>
                  </div>

                  <!-- Email fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Email</label>
                    <div class="col-sm-10">
                      <input type="email" class="form-control" value="<?php echo $row['emailc_f1']?>" id="email_f2" name='email_f2' readonly>
                    </div>
                  </div>

                  <!-- Designation fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row2['designation_f2']?>" name="designation_f2" id="designation_f2" name="designation_f2" required>
                    </div>
                  </div>

                  <!-- Department fields -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Department <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" style="text-transform: capitalize;" id="department_f2" name="department_f2" value="<?php echo $row2['department_f2']?>" required>
                    </div>
                  </div>

                  <hr>
                  <h6><b>ASSETS DETAILS</b></h6> <!-- Title header -->

                  <div>
                    <!-- Asset name fields -->
                    <div class="row  mb-3">
                      <label for="employee" class="col-sm-2 form-label">Asset Name <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="asset_f2" style="text-transform: capitalize;" name="asset_f2" value="<?php echo $row2['asset_f2']?>" required>
                      </div>
                    </div>

                    <!-- Asset No fields -->
                    <div class="row  mb-3">
                      <label for="employee" class="col-sm-2 form-label">Asset No.# <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="assetno_f2" style="text-transform: capitalize;" name="assetno_f2" value="<?php echo $row2['assetno_f2']?>" required>
                      </div>
                    </div>

                    <!-- Model fields -->
                    <div class="row  mb-3">
                      <label for="phone" class="col-sm-2 form-label">Model <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="model_f2" style="text-transform: capitalize;" name="model_f2" value="<?php echo $row2['model_f2']?>" required>
                      </div>
                    </div>
                  </div>

                  <div>
                    <!-- Serial No fields -->
                    <div class="row  mb-3">
                      <label for="ic_no" class="col-sm-2 form-label">Serial No.# <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="serial_f2" style="text-transform: capitalize;" name="serial_f2" value="<?php echo $row2['serial_f2']?>" required>
                      </div>
                    </div>

                    <!-- Brand fields -->
                    <div class="row  mb-3">
                      <label for="designation" class="col-sm-2 form-label">Brand <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="brand_f2" style="text-transform: capitalize;" name="brand_f2" value="<?php echo $row2['brand_f2']?>" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-row">
                    <!-- Processor fields -->
                    <div class="row  mb-3">
                      <label for="department" class="col-sm-2 form-label">Processor <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="processor_f2" style="text-transform: capitalize;" name="processor_f2" value="<?php echo $row2['processor_f2']?>" required>
                      </div>
                    </div>

                    <!-- OS fields -->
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

                  </div>
                  
                  <div class="form-row">
                    <!-- HDD Space fields -->
                    <div class="row  mb-3">
                      <label for="department" class="col-sm-2 form-label">HDD Space (GB) <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="hd_space_f2" name="hd_space_f2" value="<?php echo $row2['hd_space_f2']?>" required>
                      </div>
                    </div>
                    <!-- Memory fields -->
                    <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">Memory (GB) <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="memory_f2" name='memory_f2' value="<?php echo $row2['memory_f2']?>" required>
                      </div>
                    </div>
                  </div>

                  <!-- Software fields -->
                  <div class="form-row">
                    <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">Software's <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="software_f2" style="text-transform: capitalize;" name='software_f2' value="<?php echo $row2['software_f2']?>" required>
                      </div>
                    </div>
                  </div>

                  <!-- Tools & utilities fields -->
                  <div class="form-row">
                    <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">Tools & Utilities <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="tnu_f2" style="text-transform: capitalize;" name='tnu_f2' value="<?php echo $row2['tnu_f2']?>" required>
                      </div>
                    </div>
                  </div>

                  <!-- Others fields -->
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
    
                  <!-- Remarks fields -->
                  <div class="form-row">
                    <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">Remarks</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="remarks_f2" style="text-transform: capitalize;" name='remarks_f2' value="<?php echo $row2['remarks_f2']?>">
                      </div>
                    </div>
                  </div>

                  <hr>
                  <h6><b>SETTINGS</b></h6> <!-- Header title -->
      
                  <!-- Domain user fields -->
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Domain User <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="domain_user_f2" name="domain_user_f2" value="<?php echo $row2['domain_user_f2']?>" required>
                    </div>
                  </div>

                  <!-- Lan mac id fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">LAN MAC ID <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="lan_mac_id_f2" name="lan_mac_id_f2" value="<?php echo $row2['lan_mac_id_f2']?>" required>
                    </div>
                  </div>

                  <!-- Wifi mac ID fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">WIFI MAC ID <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="wifi_mac_id_f2" name="wifi_mac_id_f2" value="<?php  echo $row2['wifi_mac_id_f2']?>" required>
                    </div>
                  </div>

                  <br>
                  <!-- Button submit -->
                  <div class="row mb-3">
                    <label for="" class="col-sm-2 form-label"></label>
                    <div class="col-sm-10">
                      <button type="submit" name="submit_form_2" class="btn btn-primary">Save Changes</button>
                    </div>
                  </div>  

                </form><!-- End Asset sign off Edit Form -->

              </div>
            </div>
          </div>

        </div>
    
      </section>

    <?php

  }else if($row1_permission['permission_f2'] == "0"){ // If permission deactive for user
    ?>

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <!-- Asset sign off Edit Form -->
              <form action="#" method="post">
                <?php
                  // Retrieving user ID from GET parameter
                  $id = $_GET['user'];

                  // Fetching data from 'user' table joined with 'form_1' table based on user ID
                  $select_form_1 ="SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                  $sql1 = mysqli_query($link, $select_form_1);
                  $row = mysqli_fetch_assoc($sql1);

                  // Fetching data from 'form_2' table based on user ID
                  $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$id'";
                  $sql2 = mysqli_query($link, $select_form_2);
                  $row2 = mysqli_fetch_assoc($sql2);

                  // Fetching data from 'approval_by' table based on user ID
                  $select_approval_by ="SELECT * FROM approval_by WHERE user_id_ap='$id'";
                  $sql3 = mysqli_query($link, $select_approval_by);
                  $row3 = mysqli_fetch_assoc($sql3);
                  

                ?>

                <!-- Diplay message -->
                <?php echo $msg11; ?>

                <!-- Hidden input field to store the user ID obtained from the GET parameter 'user' -->
                <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>

                <?php
                  // Fetching user ID from the GET parameter
                  $user = $_GET['user'];

                  // Query to fetch data from 'user' table based on the obtained user ID
                  $select = "SELECT * FROM user WHERE form_userid = '$user'";
                  $sql2 = mysqli_query($link, $select);
                  $row2222qq = mysqli_fetch_assoc($sql2);
      
                  // Checking a condition based on retrieved data
                  if($row2222qq['companyidd'] == "1"){
                    // Printing the link to a specific print form if 'companyidd' equals '1'
                    ?>
                    <div align="right">
                      <a href="print/asset_sign_off_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                  }else{
                    // Printing the link to another print form if 'companyidd' doesn't equal '1'
                    ?>
                    <div align="right">
                      <a href="print/asset_sign_off_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                  }
                ?>

                <!-- Date fields -->
                <div class="form-group row">
                  <label for="date" class="col-sm-2 col-form-label">Date</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" id="datesignoff_f2" value="<?php echo $row2['datesignoff_f2']; ?>" name="datesignoff_f2" readonly>
                  </div>
                </div>

                <hr>
                <h6><b>GENERAL DETAILS</b></h6> <!-- Header title -->

                <!-- employee name fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Employee</label>
                  <div class="col-sm-5">
                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                  </div>
                  <div class="col-sm-5">
                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                  </div>
                </div>

                <!-- Staff Id fields -->
                <div class="row mb-3">
                  <label for="date" class="col-sm-2 col-form-label">Staff ID</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="staffid_f1" value="<?php echo $row['staffid_f1']; ?>" name="staffid_f1" readonly>
                  </div>
                </div>

                <!-- Ic number fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">IC Number</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ic_no_emp_f2" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']?>" name="ic_no_emp_f2" readonly>
                  </div>
                </div>

                <!-- Contact number fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Contact Number</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="phoneemp_f2" value="<?php echo $row['hp_f1']?>" name="phoneemp_f2" readonly>
                  </div>
                </div>

                <!-- Email fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" class="form-control" value="<?php echo $row['emailc_f1']?>" id="email_f2" name='email_f2' readonly>
                  </div>
                </div>

                <!-- Designation fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row2['designation_f2']?>" name="designation_f2" id="designation_f2" name="designation_f2" readonly>
                  </div>
                </div>

                <!-- Department fields -->
                <div class="row mb-3">
                  <label for="firstname" class="col-sm-2 form-label">Department <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" style="text-transform: capitalize;" id="department_f2" name="department_f2" value="<?php echo $row2['department_f2']?>" readonly>
                  </div>
                </div>

                <hr>
                <h6><b>ASSETS DETAILS</b></h6>  <!-- Title header -->

                <div>
                  <!-- Asset name fields -->
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Asset Name <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="asset_f2" style="text-transform: capitalize;" name="asset_f2" value="<?php echo $row2['asset_f2']?>" readonly>
                    </div>
                  </div>

                  <!-- Asset No fields -->
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Asset No.# <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="assetno_f2" style="text-transform: capitalize;" name="assetno_f2" value="<?php echo $row2['assetno_f2']?>" readonly>
                    </div>
                  </div>

                  <!-- Model fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">Model <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="model_f2" style="text-transform: capitalize;" name="model_f2" value="<?php echo $row2['model_f2']?>" readonly>
                    </div>
                  </div>

                </div>

                <div>
                  <!-- Serial No fields -->
                  <div class="row  mb-3">
                    <label for="ic_no" class="col-sm-2 form-label">Serial No.# <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="serial_f2" style="text-transform: capitalize;" name="serial_f2" value="<?php echo $row2['serial_f2']?>" readonly>
                    </div>
                  </div>

                  <!-- Brand fields -->
                  <div class="row  mb-3">
                    <label for="designation" class="col-sm-2 form-label">Brand <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="brand_f2" style="text-transform: capitalize;" name="brand_f2" value="<?php echo $row2['brand_f2']?>" readonly>
                    </div>
                  </div>

                </div>

                <div class="form-row">
                    <!-- Processor fields -->
                    <div class="row  mb-3">
                      <label for="department" class="col-sm-2 form-label">Processor <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="processor_f2" style="text-transform: capitalize;" name="processor_f2" value="<?php echo $row2['processor_f2']?>" readonly>
                      </div>
                    </div>

                    <!-- OS fields -->
                    <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">OS <span class="required">*</span></label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="os_f2" style="text-transform: capitalize;" name="os_f2" value="<?php echo $row2['os_f2']?>" readonly>
                      </div>
                    </div>
                </div>

                <div class="form-row">
                  <!-- HDD Space fields -->
                  <div class="row  mb-3">
                    <label for="department" class="col-sm-2 form-label">HDD Space (GB) <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="hd_space_f2" name="hd_space_f2" value="<?php echo $row2['hd_space_f2']?>" readonly>
                    </div>
                  </div>
                  <!-- Memory fields -->
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Memory (GB) <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="memory_f2" name='memory_f2' value="<?php echo $row2['memory_f2']?>" readonly>
                    </div>
                  </div>
                </div>

                <!-- Software fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Software's <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="software_f2" style="text-transform: capitalize;" name='software_f2' value="<?php echo $row2['software_f2']?>" readonly>
                    </div>
                  </div>
                </div>

                <!-- Tools & utilities fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                    <label for="email" class="col-sm-2 form-label">Tools & Utilities <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="tnu_f2" style="text-transform: capitalize;" name='tnu_f2' value="<?php echo $row2['tnu_f2']?>" readonly>
                    </div>
                  </div>
                </div>

                <!-- Others fields -->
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
            
                <!-- Remarks fields -->
                <div class="form-row">
                  <div class="row  mb-3">
                      <label for="email" class="col-sm-2 form-label">Remarks</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="remarks_f2" style="text-transform: capitalize;" name='remarks_f2' value="<?php echo $row2['remarks_f2']?>" readonly>
                      </div>
                  </div>
                </div>

                <hr>
                <h6><b>SETTINGS</b></h6>  <!-- Header title -->

                <!-- Domain user fields -->
                <div>
                  <div class="row  mb-3">
                    <label for="employee" class="col-sm-2 form-label">Domain User <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="domain_user_f2" name="domain_user_f2" value="<?php echo $row2['domain_user_f2']?>" readonly>
                    </div>
                  </div>

                  <!-- Lan mac id fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">LAN MAC ID <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="lan_mac_id_f2" name="lan_mac_id_f2" value="<?php echo $row2['lan_mac_id_f2']?>" readonly>
                    </div>
                  </div>
                          
                  <!-- Wifi mac ID fields -->
                  <div class="row  mb-3">
                    <label for="phone" class="col-sm-2 form-label">WIFI MAC ID <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" style="text-transform: capitalize;" id="wifi_mac_id_f2" name="wifi_mac_id_f2" value="<?php  echo $row2['wifi_mac_id_f2']?>" readonly>
                    </div>
                  </div>
                </div>


              </form><!-- End Asset sign off Edit Form -->

            </div>
          </div>
        </div>
      </div>
    </section>

    <?php

  }
  ?>

  <!-- #################### ISSUED BY ########################################### -->
  <?php
  if($role == "1"){ // Admin
    ?>
    <section>
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <h5 class="card-title"> Issued By:</h5> <!-- Header title -->

              <form action="#" method="post">
                <?php
                  // Selecting data from the 'signature' table where user_id_s matches $user and status is '3'
                  $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
                  $sql_sign = mysqli_query($link, $select_sign);
                  $row_sign_n= mysqli_fetch_assoc($sql_sign);

                  // Selecting data from the 'form_2' table where user_id_f2 matches $user
                  $select_date_sign_off = "SELECT * FROM form_2 WHERE user_id_f2='$user'";
                  $sql_date_sign_off = mysqli_query($link, $select_date_sign_off);
                  $row_date_sign_off= mysqli_fetch_assoc($sql_date_sign_off);

                ?>

                <!-- Display message -->
                <?php echo $msg_ibs; ?>

                <!-- Name fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">Name <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ib_name_f2" name="ib_name_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_name_f2']?>" required>
                  </div>
                </div>

                <!-- Designation fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ib_d_f2" name="ib_d_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_d_f2']?>" required>
                  </div>
                </div>

                <!-- Date fields -->
                <div class="row mb-3">
                  <label for="phone" class="col-sm-2 form-label">Date <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" id="ib_date_f2" name="ib_date_f2" value="<?php echo $row_date_sign_off['datesignoff_f2']; ?>" required>
                  </div>
                </div>

                <!-- Button submit -->
                <div class="row mb-3">
                  <label for="" class="col-sm-2 form-label"></label>
                  <div class="col-sm-10">
                    <input type="hidden" class="delete_id_value_signature" value="<?php echo $row_sign_n['id_s']; ?>">
                    <a href="javascript:void(0)" title="delete signature" onClick="deletesignature(<?php echo $row_sign_n['id_s']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_signature"><i class="bi bi-trash"></i></a>

                    <button type="submit" name="save_issued_by" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>

          
              </form>

              <br>
              <div class="row mb-3">
                <label for="phone" class="col-sm-2 form-label">Sign Here:</label>
                <div class="col-sm-10">
                  <button id="clearButton">Clear Signature</button>
                  <button id="saveButton">Save</button>
                    
                  <!-- signature pad -->
                  <div id="canvasDiv">
                    <canvas id="signatureCanvas"></canvas>
                  </div>

                  <?php
                    // Getting user ID from the GET parameters
                    $user = $_GET['user'];

                    // Selecting signature data for the user
                    $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
                    $sql_sign = mysqli_query($link, $select_sign);
                    $row_sign= mysqli_fetch_assoc($sql_sign);

                    // Checking if a signature exists for the user
                    if($row_sign['signature_name']){

                      $img_sign = "signatures/" . $row_sign['signature_name'];

                    }

                  ?>

                  <br>
                  Your Signature:
                  <!-- Hidden input fields to store signature name and user ID -->
                  <input type="hidden" value="<?php echo $row_sign['signature_name']; ?>" />
                  <input type="hidden" value="<?php echo $user; ?>" />

                  <br>
                  <div class="form-group mb-3">
                    <!-- Displaying the user's signature image -->
                    <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">  
                  </div>
                  <br><br>

                </div>
              </div>
            </div>
          </div>  
        </div>  
      </div> 
    </section>

  <?php
  }else if($row1_permission['permission_f2'] == "1"){ // If permission active
    ?>
    <section>
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <h5 class="card-title"> Issued By:</h5> <!-- Header title -->

              <form action="#" method="post">
                <?php
                  // Selecting data from the 'signature' table where user_id_s matches $user and status is '3'
                  $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
                  $sql_sign = mysqli_query($link, $select_sign);
                  $row_sign_n= mysqli_fetch_assoc($sql_sign);

                  // Selecting data from the 'form_2' table where user_id_f2 matches $user
                  $select_date_sign_off = "SELECT * FROM form_2 WHERE user_id_f2='$user'";
                  $sql_date_sign_off = mysqli_query($link, $select_date_sign_off);
                  $row_date_sign_off= mysqli_fetch_assoc($sql_date_sign_off);

                ?>

                <!-- Display message -->
                <?php echo $msg_ibs; ?>

                <!-- Name fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">Name <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ib_name_f2" name="ib_name_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_name_f2']?>" required>
                  </div>
                </div>

                <!-- Designation fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" id="ib_d_f2" name="ib_d_f2" style="text-transform: capitalize;" value="<?php echo $row_sign_n['ib_d_f2']?>" required>
                  </div>
                </div>

                <!-- Date fields -->
                <div class="row  mb-3">
                  <label for="phone" class="col-sm-2 form-label">Date <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" id="ib_date_f2" name="ib_date_f2" value="<?php echo $row_date_sign_off['datesignoff_f2']; ?>" required>
                  </div>
                </div>

                <!-- Button submit -->
                <div class="row mb-3">
                  <label for="" class="col-sm-2 form-label"></label>
                  <div class="col-sm-10">
                    <input type="hidden" class="delete_id_value_signature" value="<?php echo $row_sign_n['id_s']; ?>">
                    <a href="javascript:void(0)" title="delete signature" onClick="deletesignature(<?php echo $row_sign_n['id_s']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_signature"><i class="bi bi-trash"></i></a>

                    <button type="submit" name="save_issued_by" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>

          
              </form>

              <br>
              <div class="row mb-3">
                <label for="phone" class="col-sm-2 form-label">Sign Here:</label>
                <div class="col-sm-10">
                  <button id="clearButton">Clear Signature</button>
                  <button id="saveButton">Save</button>
                    
                  <!-- signature pad -->
                  <div id="canvasDiv">
                    <canvas id="signatureCanvas"></canvas>
                  </div>

                  <?php
                    // Getting user ID from the GET parameters
                    $user = $_GET['user'];

                    // Selecting signature data for the user
                    $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='3' LIMIT 1";
                    $sql_sign = mysqli_query($link, $select_sign);
                    $row_sign= mysqli_fetch_assoc($sql_sign);

                    // Checking if a signature exists for the user
                    if($row_sign['signature_name']){

                      $img_sign = "signatures/" . $row_sign['signature_name'];

                    }

                  ?>

                <br>
                Your Signature:
                <!-- Hidden input fields to store signature name and user ID -->
                <input type="hidden" value="<?php echo $row_sign['signature_name']; ?>" />
                <input type="hidden" value="<?php echo $user; ?>" />

              <br>
              <div class="form-group mb-3">
                <!-- Displaying the user's signature image -->
                <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">   
              </div>
              <br><br>

            </div>
          </div>
        </div>
      </div>     
    </section>

  <?php
  }
  ?>

</main><!-- End #main -->

  

<?php
  // Including the footer to display footer content
  include('footer.php');
?>

<!-- signature by touch screen & mouse only -->
<!-- Include Hammer.js library in your HTML -->
<script src="assets/js/hammer/hammer.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var canvasDiv = document.getElementById('canvasDiv');
    var canvas = document.getElementById('signatureCanvas');
    console.log(canvas);
    var context = canvas.getContext('2d');
    context.lineWidth = 2;
    context.strokeStyle = '#000';

    var isDrawing = false;

    // Functions to handle mouse and touch events
    function startDrawing(event) {
        isDrawing = true;
        context.beginPath();
        context.moveTo(event.clientX - canvas.getBoundingClientRect().left, event.clientY - canvas.getBoundingClientRect().top);
    }

    function continueDrawing(event) {
        if (isDrawing) {
            context.lineTo(event.clientX - canvas.getBoundingClientRect().left, event.clientY - canvas.getBoundingClientRect().top);
            context.stroke();
        }
    }

    function stopDrawing() {
        isDrawing = false;
        context.closePath();
    }

    // Mouse event listeners
    canvasDiv.addEventListener('mousedown', startDrawing);
    canvasDiv.addEventListener('mousemove', continueDrawing);
    canvasDiv.addEventListener('mouseup', stopDrawing);
    canvasDiv.addEventListener('mouseleave', stopDrawing);

    // Touch event listeners (for touch-enabled devices)
    canvasDiv.addEventListener('touchstart', function (e) {
        e.preventDefault();
        startDrawing(e.touches[0]);
    });
    canvasDiv.addEventListener('touchmove', function (e) {
        e.preventDefault();
        continueDrawing(e.touches[0]);
    });
    canvasDiv.addEventListener('touchend', stopDrawing);

      
  });
</script>

<!-- clear signature -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
      // Get a reference to the canvas element and its context
      var canvas = document.getElementById("signatureCanvas");
      console.log(canvas);

      var ctx = canvas.getContext("2d");
      console.log(ctx);

      // Function to clear the canvas
      function clearCanvas() {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          console.log("Button Clicked"); // Log a message to the console
      }

      // Attach the clearCanvas function to the click event of the clearButton
      var clearButton = document.getElementById("clearButton");
      console.log(clearButton);

      clearButton.addEventListener("click", clearCanvas);

    });
</script>

<!-- save signature -->
<script>
  $(document).ready(() => {
    $("#saveButton").click(function() {
      var mycanvas = document.getElementById('signatureCanvas');
      var img = mycanvas.toDataURL("image/png");

      // Get the user ID (or any user identifier) from the query string
      var userId = getParameterByName("user");

      // Send the image data and user information to the PHP script
      $.ajax({
          type: "POST",
          url: "asset_sign_off_form.php", // Replace with the actual path to your PHP script
          data: {
              image: img,
              user: userId // Include user information here
          },
          success: function(response) {
              // Handle the response from the server if needed
              
              swal("Signature saved successfully!", {
                icon: "success",
                }).then((result) => {
                location.reload();
                });
              
          },
          error: function() {
              // Handle errors here
              alert("Error saving signature.");
          }
      });
    });
  });

  // Function to get query parameter by name
  function getParameterByName(name) {
    var url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
        results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
  }
</script>