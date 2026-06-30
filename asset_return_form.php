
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

  // Initialize variables
  $user = $_GET['user'];
  $msg_auth_sign ="";
  $msg_auth_sign_name="";
  $msg_off="";

  // If Data Not Exits In Asset Return Form
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if userId exists in POST data
    if (isset($_POST["userId"])) {
        $userId = $_POST["userId"];

        // You can perform any necessary data validation here before inserting into the database
        // Insert data into the database
        $insertQuery = "INSERT INTO form_return_asset (form_return_asset_userid, permission_return_asset) VALUES ('$userId', '1')";
        if (mysqli_query($link, $insertQuery)) {
          echo "Data inserted successfully";
        } else {
          echo "Error inserting data: " . mysqli_error($link);
        }
    } else {
      echo "Invalid input";
    }
  } else {
    echo "Invalid request";
  }

  // Handle form submission for 'submit_return_form_1'
  if(isset($_POST['submit_return_form_1'])){
    // Retrieve form data
    $user = $_POST['form_return_asset_userid'];
    $lastday_fr  = $_POST['lastday_fr'];
    $extension_fe  = $link -> real_escape_string($_POST['extension_fe']);
    $officelocation_fr  = $link -> real_escape_string($_POST['officelocation_fr']);
    $replacename_fr  = $link -> real_escape_string($_POST['replacename_fr']);

    // Check if data exists for the user in 'form_return_asset' table
    $check_rf = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
    $res_rf = mysqli_query($link, $check_rf);

    if(mysqli_num_rows($res_rf) > 0){
      // Update existing record in 'form_return_asset' table
      $query_run = mysqli_query($link, "UPDATE form_return_asset SET lastday_fr = '$lastday_fr', extension_fe = '$extension_fe', officelocation_fr = '$officelocation_fr', replacename_fr = '$replacename_fr' WHERE form_return_asset_userid = '$user'");

      if($query_run){
        $_SESSION['status'] = "Data Saved Successfully";
        $_SESSION['status_code'] = "success";
      }else{
        $_SESSION['status'] = "Failed updated !";
        $_SESSION['status_code'] = "error";
      }
    }else{
      // Insert new record into 'form_return_asset' table
      $insert = "INSERT into form_return_asset(form_return_asset_userid, lastday_fr,extension_fe,officelocation_fr,replacename_fr) values('$user', '$lastday_fr','$extension_fe','$officelocation_fr','$replacename_fr')";
      if(mysqli_query($link, $insert)){
        $_SESSION['status'] = "Data Saved Successfully";
      }
      else{
        echo 'Error: '.mysqli_error($link);
      }

    }
  
  }

  // Handle form submission for 'submit_auth_sign'
  if(isset($_POST['submit_auth_sign'])){ 
    // Retrieve form data
    $authname_fe = $link -> real_escape_string($_POST['authname_fe']);
    $user = $_POST['user'];

    // Check if data exists for the user in 'form_return_asset' table
    $checkuserid = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // Update 'authname_fe' for the existing user in 'form_return_asset' table
      $query_run = mysqli_query($link, "UPDATE `form_return_asset` SET `authname_fe` = '$authname_fe' WHERE `form_return_asset_userid` = '$user'") or die(mysqli_error());
      if($query_run){
        $msg_auth_sign_name = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Saved successfully !  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }else{
        $msg_auth_sign_name = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }else{
      // Insert new 'authname_fe' for the user in 'form_return_asset' table
      $sql = "INSERT INTO form_return_asset (form_return_asset_userid,authname_fe)
	    VALUES ('$user','$authname_fe')";

      if (mysqli_query($link, $sql)) {
        $msg_auth_sign_name = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Saved successfully !  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      } else {
        echo "Error: " . $sql . "
        " . mysqli_error($link);
        $msg_auth_sign_name = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
        
    }
  } 

  // Handle form submission for 'submit_off'
  if(isset($_POST['submit_off'])){ 
    // Retrieve form data
    $date_recieved_o = $_POST['date_recieved_o'];
    $asset_verified_o = $_POST['asset_verified_o'];
    $date_verified_o = $_POST['date_verified_o'];
    $update_inventory_list_o = $_POST['update_inventory_list_o'];
    $date_updated_o = $_POST['date_updated_o'];
    $signed_off_by_o = $link -> real_escape_string($_POST['signed_off_by_o']);
    $user = $_POST['user'];
    $msg_off="";

    // Check if data exists for the user in 'form_return_asset' table
    $checkuserid = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // Update data for the existing user in 'form_return_asset' table
      $query_run = mysqli_query($link, "UPDATE `form_return_asset` SET `date_recieved_o` = '$date_recieved_o', `asset_verified_o` = '$asset_verified_o', `date_verified_o` = '$date_verified_o', `update_inventory_list_o` = '$update_inventory_list_o', `date_updated_o` = '$date_updated_o', `signed_off_by_o` = '$signed_off_by_o' WHERE `form_return_asset_userid` = '$user'") or die(mysqli_error());
      if($query_run){
        $msg_off = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Saved successfully !  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }else{
        $msg_off = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";  
      }
    }else{
      // Display error message
      $msg_off = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed saved data ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
  } 

  // Handle image signature submission
  if (isset($_POST['image'])) {
    // Process and save image signature to the server
    $signature = $_POST['image'];
    $user = $_POST['user'];
    $signatureFileName = uniqid() . '.png';
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);
    $data = base64_decode($signature);
    $file = 'signatures/' . $signatureFileName;

    // Save the image to the server
    if (file_put_contents($file, $data)) {
      // Image saved successfully in the folder
      $checkuserid = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
      $res_u = mysqli_query($link, $checkuserid);

      if (!$res_u) {
        die("Query failed: " . mysqli_error($link));
      }

      if (mysqli_num_rows($res_u) > 0) {
        $query = "UPDATE `form_return_asset` SET `authsign_fe` = '$signatureFileName', `date_sign_auth` = '$today' WHERE `form_return_asset_userid` = '$user'";
      } else {
        $query = "INSERT INTO `form_return_asset` (`form_return_asset_userid`, `authsign_fe`, `date_sign_auth`) VALUES ('$user', '$signatureFileName', '$today')";
      }

      $query_run = mysqli_query($link, $query);

      if (!$query_run) {
        // Error executing the SQL query
        echo "Error: " . mysqli_error($link);
      } else {
        // Query executed successfully
        $msg_auth_sign = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded !  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }

      // Close the database connection
      mysqli_close($link);

    } else {
      // Error saving the image to the folder
      echo "Error saving the signature image.";
    }
  } else {
    // Display error for invalid request
    echo "Invalid request.";
    error_log("Error message: " . mysqli_error($link)); // Log the database error
  }
  
?>

<main id="main" class="main">

  <div class="pagetitle">
    <!-- Page Title -->
    <h1>Asset Return Form</h1>

    <!-- Check the role of the user -->
    <?php
      if($role == "1"){
        ?>
          <!-- Breadcrumb for Admin Role -->
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
              <li class="breadcrumb-item active">Asset Return Form</li>
            </ol>
          </nav>
          <?php
      }else{
        ?>
        <!-- Breadcrumb for Non-Admin Role -->
        <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
              <li class="breadcrumb-item active">Asset Return Form</li>
            </ol>
          </nav>

        <?php
      }
    ?>
  </div><!-- End Page Title -->

  <?php
    // SQL query to select data from the form_return_asset table based on the user ID
    $select_form_return_permission ="SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user'";

    // Execute the SQL query using mysqli_query() with the database connection ($link)
    $sql1_permission = mysqli_query($link, $select_form_return_permission);

    // Fetch a single row of the query result as an associative array using mysqli_fetch_assoc()
    // This retrieves the first row of the result set
    $row1_permission = mysqli_fetch_assoc($sql1_permission);

  ?>
  <?php
    // This is the section for role admin
    if($role == "1"){
    ?>
      <!-- Asset Return Form Information -->
      <section class="section profile">
        <div class="row">

          <div class="col-xl-12">
            <?php
              $select_form_return_asset ="SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user'";
              $sql1 = mysqli_query($link, $select_form_return_asset);
              $row1 = mysqli_fetch_assoc($sql1);
            ?>
            <label class="form-check-label">Allow edited form</label>
            <div class="form-check form-switch">
              <?php if ($row1) { ?>
                <input class="form-check-input" <?php if ($row1['permission_return_asset'] == '1') {echo "checked";}?>
                onclick="toggleformreturn(<?php echo $row1['form_return_asset_userid']; ?>, <?php echo $row1['permission_return_asset']; ?>)"
                type="checkbox" role="switch" id="check">
                <?php } else { ?>
                  
                <!-- Display a toggle button to insert new data -->
                <button onclick="insertNewData(<?php echo $_GET['user']; ?>)">Allow Edited Form</button>
              <?php } ?>
            </div>

            <div class="card">
              <div class="card-body pt-3">
                <?php
                  $id = $_GET['user'];
                  
                  // Query to fetch data from 'user' and 'form_1' tables based on 'form_userid'
                  $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                  $results = mysqli_query($link, $sqls);

                  // Check if there are rows returned from the query
                  if(mysqli_num_rows($results) > 0){
                    while($row = mysqli_fetch_assoc($results)){

                      // Query to fetch data from 'user' and 'form_2' tables based on 'form_userid'
                      $select_f2 = "SELECT * FROM user JOIN form_2 ON user.form_userid=form_2.user_id_f2 WHERE form_userid = '$id'";
                      $sql2_f2 = mysqli_query($link, $select_f2);
                      $row_f2 = mysqli_fetch_assoc($sql2_f2);  

                      // Query to fetch data from 'user', 'form_return_asset', and 'company' tables based on 'form_userid'
                      $select_fr = "SELECT * FROM user JOIN form_return_asset ON user.form_userid=form_return_asset.form_return_asset_userid JOIN company ON company.c_id=user.companyidd WHERE form_userid = '$id'";
                      $sql2_fr = mysqli_query($link, $select_fr);
                      $row_fr = mysqli_fetch_assoc($sql2_fr);  
                ?>

                <!-- Print Asset Return Form -->
                <?php
                  $user = $_GET['user'];
                  $select = "SELECT * FROM user WHERE form_userid = '$user'";
                  $sql2 = mysqli_query($link, $select);
                  $row2222qq = mysqli_fetch_assoc($sql2);
      
                  if($row2222qq['companyidd'] == "1"){
                    ?>
                    <div align="right">
                  <a href="print/asset_return_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                  }else{
                    ?>
                    <div align="right">
                  <a href="print/asset_return_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                  }
                ?>

                <form action="" method="post">

                  <!-- Display any message related to return form 1 -->
                  <?php echo $msg_return_form_1; ?>

                  <!-- Hidden input field to store the form_return_asset_userid -->
                  <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="form_return_asset_userid" name="form_return_asset_userid" >

                  <!-- Department field -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Department</label>
                    <div class="col-sm-5">
                      <input type="text" pattern="[a-zA-Z\s]+" placeholder="" value="<?php echo $row_f2['department_f2']; ?>" class="form-control" id="department_f2" name="department_f2" readonly>
                    </div>
                    <label for="firstname" class="col-sm-2 form-label">Last Day <span class="required">*</span></label>
                    <div class="col-sm-3">
                      <input type="date" class="form-control" value="<?php echo $row_fr['lastday_fr']; ?>" id="lastday_fr" name="lastday_fr" required>
                    </div>
                  </div>

                  <!-- Last Day field -->
                  <div class="row mb-3">
                    <label for="firstname" class="col-sm-2 form-label">Full Name </label>
                    <div class="col-sm-5">
                      <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                    </div>
                    <div class="col-sm-5">
                      <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                    </div>
                  </div>

                  <!-- Full Name fields -->
                  <div class="row mb-3">
                    <label for="ic/passport" class="col-sm-2 form-label">ID Number </label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" readonly>
                    </div>
                  </div>

                  <!-- ID Number field -->
                  <div class="row mb-3">
                    <label for="emailc" class="col-sm-2 form-label">Email </label>
                    <div class="col-sm-10">
                      <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" readonly>
                    </div>
                  </div>

                  <!-- Email field -->
                  <div class="row mb-3">
                    <label for="ic/passport" class="col-sm-2 form-label">Extension</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" id="extension_fe" value="<?php echo $row_fr['extension_fe']; ?>" name="extension_fe">
                    </div>
                  </div>

                  <!-- Extension field -->
                  <div class="row mb-3">
                    <label for="ic/passport" class="col-sm-2 form-label">Position Title</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" value="<?php echo $row_f2['designation_f2']; ?>" id="designation_f2" name="designation_f2" readonly>
                    </div>
                  </div>

                  <!-- Position Title field -->
                  <div class="row mb-3">
                    <label for="address" class="col-sm-2 form-label">Office Location</label>
                    <div class="col-sm-10">
                      <textarea readonly id="officelocation_fr" class="form-control" name="officelocation_fr" cols="50" rows="3"><?php echo $row_fr['company_address']; ?></textarea>
                    </div>
                  </div>

                  <!-- Office Location field -->
                  <div class="row mb-3">
                    <label for="age" class="col-sm-4 form-label">Is this user being replacing? If so, by whom?</label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" id="replacename_fr" value="<?php echo $row_fr['replacename_fr']; ?>" name="replacename_fr">
                    </div>
                  </div>

                  <!-- Is this user being replaced? field -->
                  <div class="row mb-3">
                    <label for="" class="col-sm-4 form-label"></label>
                    <div class="col-sm-8">
                      <button type="submit" name="submit_return_form_1" class="btn btn-primary">Save Changes</button>
                    </div>
                  </div>

                </form>

                <?php
                  }
                  }
                ?>

                      

                  

              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- Asset To Return -->
      <section class="section profile">
        <div class="row">
          <div class="col-xl-12">
            <div class="card">
              <div class="card-body pt-3">
                <!-- Header for the list of assets -->
                <b>List of Seminary Owned Assets that were used with this position:</b><br><br>

                <!-- List of Asset to Return Form -->
                <form method="post" action="process.php">
                  <?php
                    // Fetch assets from the database
                    $asset_return = "SELECT * FROM asset_return_form ORDER BY asset_return_id ASC";
                    $result_asset_return = mysqli_query($link, $asset_return);
                  ?>

                  <!-- Display any message related to return form 2 -->
                  <?php echo $msg_return_form_2; ?>

                  <!-- Hidden input to store the user ID -->
                  <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="fr_asset_return_userid" name="fr_asset_return_userid" >

                  <div class="row mb-3">
                    <label for="emailc" class="col-sm-2 form-label">Asset : <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <!-- Dropdown to select an asset to return -->
                      <select required style="width: 100% !important;" class="form-select" id="asset_return_name_u" name="asset_return_name_u" aria-label="Default select example">
                        <option selected disabled value="">Select asset to return</option>
                        <?php while($row_asset_retun = mysqli_fetch_array($result_asset_return)):;?>
                        <option value="<?php echo $row_asset_retun['asset_return_id'];?>"><?php echo $row_asset_retun['asset_return_name']; ?></option>
                        <?php endwhile; ?>
                      </select>
                    </div>
                  </div>

                  <!-- Input field for asset tag -->
                  <div class="row mb-3">
                    <label for="emailc" class="col-sm-2 form-label"> Asset Tag # : <span class="required">*</span></label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" value="" id="asset_tag_u" name="asset_tag_u" required>
                    </div>
                  </div>

                  <!-- Input field for asset description -->
                  <div class="row mb-3">
                    <label for="emailc" class="col-sm-2 form-label"> Description :</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" value="" id="asset_desc_u" name="asset_desc_u">
                    </div>
                  </div>

                  <!-- Buttons to submit or clear the form -->
                  <div class="row mb-3">
                    <label for="" class="col-sm-2 form-label"></label>
                    <div class="col-sm-10">
                      <button type="submit" style="font-size: 13px; padding: 5px 10px" name="submit_return_form_2" class="btn btn-primary">+</button>
                      <button type="reset" style="font-size: 13px; padding: 5px 10px" class="btn btn-secondary">Clear</button>
                    </div>
                  </div>

                </form>

                <!-- List of Asset Return -->
                <div class="table-responsive">
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Asset</th>
                        <th scope="col">Asset Tag # </th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <?php
                      // Query to fetch assets related to the user
                      $result = mysqli_query($link, "SELECT * FROM user JOIN form_return_asset_user ON user.form_userid=form_return_asset_user.fr_asset_return_userid JOIN asset_return_form ON asset_return_form.asset_return_id=form_return_asset_user.asset_return_name_u WHERE form_userid='$user'");
                      $count = 0;

                      if(mysqli_num_rows($result) > 0){
                      while($rowu = mysqli_fetch_array($result)){
                      $array_inserted = array();
                          $count++;

                    ?>
                    <tbody>
                      <tr>  <!-- Display asset details -->
                        <th scope="row"><?php echo $count; ?></th>
                        <td><?php echo $rowu['asset_return_name'] ?></td>
                        <td><?php echo $rowu['asset_tag_u'] ?></td>
                        <td><?php echo $rowu['asset_desc_u'] ?></td>
                        <td>
                          <!-- Action buttons -->
                          <input type="hidden" class="delete_id_value_fr" value="<?php echo $rowu['fr_return_asset_id_u']; ?>">
                          <a href="javascript:void(0)" type="button" title="delete" class="btn btn-danger delete_btn_ajax_fr font-button"><i class="bi bi-trash"></i></a>
                        </td>
                      </tr>
                    </tbody>
                    <?php
                    }
                      }else{
                        echo "0 results";
                      }
                    ?>
                  </table>
                </div>
              
              </div>
            </div>
          </div>
        </div>
      </section>

    <?php
    }else if($row1_permission['permission_return_asset'] == "1"){ // If permission active to edit form
      ?>
        <!-- Asset Return Form Information -->
        <section class="section profile">
          <div class="row">
            <div class="col-xl-12">
              <div class="card">
                <div class="card-body pt-3">
                  <?php
                    // Fetching user information from form_1 and form_2 tables
                    // based on the provided user ID ($_GET['user'])
                    $id = $_GET['user'];
                    
                    $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                    $results = mysqli_query($link, $sqls);
                    if(mysqli_num_rows($results) > 0){
                      while($row = mysqli_fetch_assoc($results)){
                        // Retrieving data from form_2 table
                        $select_f2 = "SELECT * FROM user JOIN form_2 ON user.form_userid=form_2.user_id_f2 WHERE form_userid = '$id'";
                        $sql2_f2 = mysqli_query($link, $select_f2);
                        $row_f2 = mysqli_fetch_assoc($sql2_f2);  

                        // Retrieving data related to return assets and associated company information
                        $select_fr = "SELECT * FROM user JOIN form_return_asset ON user.form_userid=form_return_asset.form_return_asset_userid JOIN company ON company.c_id=user.companyidd WHERE form_userid = '$id'";
                        $sql2_fr = mysqli_query($link, $select_fr);
                        $row_fr = mysqli_fetch_assoc($sql2_fr);  
                  ?>

                  <?php
                    $user = $_GET['user'];
                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                    $sql2 = mysqli_query($link, $select);
                    $row2222qq = mysqli_fetch_assoc($sql2);
        
                    if($row2222qq['companyidd'] == "1"){  // Print for Fronix Company
                      ?>
                      <div align="right">
                    <a href="print/asset_return_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                    }else{  // Print For Intralogyc Company
                      ?>  
                      <div align="right">
                    <a href="print/asset_return_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                    </div>
                    <?php
                    }
                  ?>

                  <form action="" method="post">
                    <!-- Display message -->
                    <?php echo $msg_return_form_1; ?>

                    <!-- Hidden input to store the user ID -->
                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="form_return_asset_userid" name="form_return_asset_userid" >

                    <div class="row mb-3">
                      <!-- Department field -->
                      <label for="firstname" class="col-sm-2 form-label">Department</label>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="" value="<?php echo $row_f2['department_f2']; ?>" class="form-control" id="department_f2" name="department_f2" readonly>
                      </div>
                      <!-- Last Day field -->
                      <label for="firstname" class="col-sm-2 form-label">Last Day <span class="required">*</span></label>
                      <div class="col-sm-3">
                        <input type="date" class="form-control" value="<?php echo $row_fr['lastday_fr']; ?>" id="lastday_fr" name="lastday_fr" required>
                      </div>
                    </div>

                    <!-- Full name field -->
                    <div class="row mb-3">
                      <label for="firstname" class="col-sm-2 form-label">Full Name </label>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                      </div>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                      </div>
                    </div>

                    <!-- IC field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">ID Number </label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" readonly>
                      </div>
                    </div>

                    <!-- Email field -->
                    <div class="row mb-3">
                      <label for="emailc" class="col-sm-2 form-label">Email </label>
                      <div class="col-sm-10">
                        <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" readonly>
                      </div>
                    </div>

                    <!-- Extension field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">Extension</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="extension_fe" value="<?php echo $row_fr['extension_fe']; ?>" name="extension_fe">
                      </div>
                    </div>

                    <!-- Position title field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">Position Title</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?php echo $row_f2['designation_f2']; ?>" id="designation_f2" name="designation_f2" readonly>
                      </div>
                    </div>

                    <!-- Office Location field -->
                    <div class="row mb-3">
                      <label for="address" class="col-sm-2 form-label">Office Location</label>
                      <div class="col-sm-10">
                        <textarea readonly id="officelocation_fr" class="form-control" name="officelocation_fr" cols="50" rows="3"><?php echo $row_fr['company_address']; ?></textarea>
                      </div>
                    </div>

                    <!-- User replaced field -->
                    <div class="row mb-3">
                      <label for="age" class="col-sm-4 form-label">Is this user being replacing? If so, by whom?</label>
                      <div class="col-sm-8">
                        <input type="text" class="form-control" id="replacename_fr" value="<?php echo $row_fr['replacename_fr']; ?>" name="replacename_fr">
                      </div>
                    </div>

                    <!-- Button submit / save -->
                    <div class="row mb-3">
                      <label for="" class="col-sm-4 form-label"></label>
                      <div class="col-sm-8">
                        <button type="submit" name="submit_return_form_1" class="btn btn-primary">Save Changes</button>
                      </div>
                    </div>

                  </form>

                  <?php
                    }
                    }
                  ?>

                </div>
              </div>
            </div>

          </div>
        </section>

        <!-- Asset To Return -->
        <section class="section profile">
          <div class="row">

            <div class="col-xl-12">

              <div class="card">
                <div class="card-body pt-3">
                  <!-- Header for the list of assets -->
                  <b>List of Seminary Owned Assets that were used with this position:</b><br><br>

                  <form method="post" action="process.php">
                      <?php
                      $asset_return = "SELECT * FROM asset_return_form ORDER BY asset_return_id ASC";
                      $result_asset_return = mysqli_query($link, $asset_return);
                      ?>

                      <?php echo $msg_return_form_2; ?>

                      <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="fr_asset_return_userid" name="fr_asset_return_userid" >

                      <div class="row mb-3">
                          <label for="emailc" class="col-sm-2 form-label">Asset : <span class="required">*</span></label>
                          <div class="col-sm-10">
                          <select required style="width: 100% !important;" class="form-select" id="asset_return_name_u" name="asset_return_name_u" aria-label="Default select example">
                              <option selected disabled value="">Select asset to return</option>
                              <?php while($row_asset_retun = mysqli_fetch_array($result_asset_return)):;?>
                              <option value="<?php echo $row_asset_retun['asset_return_id'];?>"><?php echo $row_asset_retun['asset_return_name']; ?></option>
                              <?php endwhile; ?>
                          
                          </select>
                          
                          </div>
                      </div>

                      <div class="row mb-3">
                          <label for="emailc" class="col-sm-2 form-label"> Asset Tag # : <span class="required">*</span></label>
                          <div class="col-sm-10">
                          <input type="text" class="form-control" value="" id="asset_tag_u" name="asset_tag_u" required>
                          </div>
                      </div>

                      <div class="row mb-3">
                          <label for="emailc" class="col-sm-2 form-label"> Description :</label>
                          <div class="col-sm-10">
                          <input type="text" class="form-control" value="" id="asset_desc_u" name="asset_desc_u">
                          </div>
                      </div>

                      <div class="row mb-3">
                          <label for="" class="col-sm-2 form-label"></label>
                          <div class="col-sm-10">
                          <button type="submit" style="font-size: 13px; padding: 5px 10px" name="submit_return_form_2" class="btn btn-primary">+</button>
                          <button type="reset" style="font-size: 13px; padding: 5px 10px" class="btn btn-secondary">Clear</button>
                          </div>
                      </div>

                  </form>

                  <div class="table-responsive">
                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Asset</th>
                                <th scope="col">Asset Tag # </th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <?php

                            $result = mysqli_query($link, "SELECT * FROM user JOIN form_return_asset_user ON user.form_userid=form_return_asset_user.fr_asset_return_userid JOIN asset_return_form ON asset_return_form.asset_return_id=form_return_asset_user.asset_return_name_u WHERE form_userid='$user'");
                            $count = 0;

                            if(mysqli_num_rows($result) > 0){
                            while($rowu = mysqli_fetch_array($result)){
                            $array_inserted = array();
                                $count++;

                            ?>
                        <tbody>
                      
                            <tr>
                                <th scope="row"><?php echo $count; ?></th>
                                <td><?php echo $rowu['asset_return_name'] ?></td>
                                <td><?php echo $rowu['asset_tag_u'] ?></td>
                                <td><?php echo $rowu['asset_desc_u'] ?></td>
                                <td>
                            
                                    <!-- <a class="btn btn-success font-button" data-bs-toggle="modal" title="edit" data-bs-target="#basicModalfr<?php echo $rowu['fr_return_asset_id_u'] ?>" href="#"><i class="bi bi-pencil-square font-button"></i></a> -->
                                
                                    <input type="hidden" class="delete_id_value_fr" value="<?php echo $rowu['fr_return_asset_id_u']; ?>">
                                    <a href="javascript:void(0)" type="button" title="delete" class="btn btn-danger delete_btn_ajax_fr font-button"><i class="bi bi-trash"></i></a>

                                </td>
                            </tr>
                            
                            
                    
                        </tbody>

                        <?php
                        }
                          }else{
                              echo "0 results";
                          }
                        ?>

                    </table>
                  </div>
                
                </div>
              </div>
            </div>

          </div>
        </section>

      <?php
    }else if($row1_permission['permission_return_asset'] == "0"){ // If permission deactive to edit form
      ?>
      
        <!-- Asset Return Form Information -->
        <section class="section profile">
          <div class="row">
            <div class="col-xl-12">
              <div class="card">
                <div class="card-body pt-3">
                  <?php
                    // Fetching user information from form_1 and form_2 tables
                    // based on the provided user ID ($_GET['user'])
                    $id = $_GET['user'];
                    
                    $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                    $results = mysqli_query($link, $sqls);
                    if(mysqli_num_rows($results) > 0){
                      while($row = mysqli_fetch_assoc($results)){
                        // Retrieving data from form_2 table
                        $select_f2 = "SELECT * FROM user JOIN form_2 ON user.form_userid=form_2.user_id_f2 WHERE form_userid = '$id'";
                        $sql2_f2 = mysqli_query($link, $select_f2);
                        $row_f2 = mysqli_fetch_assoc($sql2_f2);  

                        // Retrieving data related to return assets and associated company information
                        $select_fr = "SELECT * FROM user JOIN form_return_asset ON user.form_userid=form_return_asset.form_return_asset_userid JOIN company ON company.c_id=user.companyidd WHERE form_userid = '$id'";
                        $sql2_fr = mysqli_query($link, $select_fr);
                        $row_fr = mysqli_fetch_assoc($sql2_fr);  
                  ?>

                  <?php
                    $user = $_GET['user'];
                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                    $sql2 = mysqli_query($link, $select);
                    $row2222qq = mysqli_fetch_assoc($sql2);
        
                    if($row2222qq['companyidd'] == "1"){  // Print for Fronix Company
                      ?>
                      <div align="right">
                        <a href="print/asset_return_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                      </div>
                      <?php
                    }else{  // Print For Intralogyc Company
                      ?>
                      <div align="right">
                        <a href="print/asset_return_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                      </div>
                      <?php
                    }
                  ?>

                  <form action="" method="post">
                    <!-- Display message -->
                    <?php echo $msg_return_form_1; ?>

                    <!-- Hidden input to store the user ID -->
                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="form_return_asset_userid" name="form_return_asset_userid" >

                    <div class="row mb-3">
                      <!-- Department field -->
                      <label for="firstname" class="col-sm-2 form-label">Department</label>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="" value="<?php echo $row_f2['department_f2']; ?>" class="form-control" id="department_f2" name="department_f2" readonly>
                      </div>
                      <!-- Last Day field -->
                      <label for="firstname" class="col-sm-2 form-label">Last Day <span class="required">*</span></label>
                      <div class="col-sm-3">
                        <input type="date" class="form-control" value="<?php echo $row_fr['lastday_fr']; ?>" id="lastday_fr" name="lastday_fr" readonly>
                      </div>
                    </div>

                    <!-- Full name field -->
                    <div class="row mb-3">
                      <label for="firstname" class="col-sm-2 form-label">Full Name </label>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                      </div>
                      <div class="col-sm-5">
                        <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                      </div>
                    </div>

                    <!-- IC field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">ID Number </label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" readonly>
                      </div>
                    </div>

                    <!-- Email field -->
                    <div class="row mb-3">
                      <label for="emailc" class="col-sm-2 form-label">Email </label>
                      <div class="col-sm-10">
                        <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" readonly>
                      </div>
                    </div>

                    <!-- Extension field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">Extension</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" id="extension_fe" value="<?php echo $row_fr['extension_fe']; ?>" name="extension_fe" readonly>
                      </div>
                    </div>

                    <!-- Position title field -->
                    <div class="row mb-3">
                      <label for="ic/passport" class="col-sm-2 form-label">Position Title</label>
                      <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?php echo $row_f2['designation_f2']; ?>" id="designation_f2" name="designation_f2" readonly>
                      </div>
                    </div>

                    <!-- Office Location field -->
                    <div class="row mb-3">
                      <label for="address" class="col-sm-2 form-label">Office Location</label>
                      <div class="col-sm-10">
                        <textarea readonly id="officelocation_fr" class="form-control" name="officelocation_fr" cols="50" rows="3" readonly><?php echo $row_fr['company_address']; ?></textarea>
                      </div>
                    </div>

                    <!-- User replaced field -->
                    <div class="row mb-3">
                      <label for="age" class="col-sm-4 form-label">Is this user being replacing? If so, by whom?</label>
                      <div class="col-sm-8">
                        <input type="text" class="form-control" id="replacename_fr" value="<?php echo $row_fr['replacename_fr']; ?>" name="replacename_fr" readonly>
                      </div>
                    </div>


                  </form>

                  <?php
                    }
                    }
                  ?>

                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Asset To Return -->
        <section class="section profile">
          <div class="row">
            <div class="col-xl-12">
              <div class="card">
                <div class="card-body pt-3">
                  <b>List of Seminary Owned Assets that were used with this position:</b><br><br>
                  <div class="table-responsive">
                    <table class="table table-borderless datatable">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Asset</th>
                          <th scope="col">Asset Tag # </th>
                          <th scope="col">Description</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <?php
                        $result = mysqli_query($link, "SELECT * FROM user JOIN form_return_asset_user ON user.form_userid=form_return_asset_user.fr_asset_return_userid JOIN asset_return_form ON asset_return_form.asset_return_id=form_return_asset_user.asset_return_name_u WHERE form_userid='$user'");
                        $count = 0;

                        if(mysqli_num_rows($result) > 0){
                        while($rowu = mysqli_fetch_array($result)){
                        $array_inserted = array();
                            $count++;

                      ?>
                      <tbody>
                        <tr>
                          <th scope="row"><?php echo $count; ?></th>
                          <td><?php echo $rowu['asset_return_name'] ?></td>
                          <td><?php echo $rowu['asset_tag_u'] ?></td>
                          <td><?php echo $rowu['asset_desc_u'] ?></td>
                          <td>
                            <input type="hidden" class="delete_id_value_fr" value="<?php echo $rowu['fr_return_asset_id_u']; ?>">
                            <a href="javascript:void(0)" type="button" title="delete" class="btn btn-danger delete_btn_ajax_fr font-button"><i class="bi bi-trash"></i></a>
                          </td>
                        </tr>
                      </tbody>

                      <?php
                      }
                        }else{
                            echo "0 results";
                        }
                      ?>

                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      <?php
    }
  ?>

  <!-- ########################## signature ################################### -->
  <?php
    if($role == "1"){
  ?>
    <!-- Print Name of Authorizing Supervisor section -->
    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <br><br>  <!-- Two line breaks -->

              <!-- Display message -->
              <?php echo $msg_auth_sign_name; ?>

              <!-- Form start -->
              <form action="" method="post">
                <?php
                  // Retrieve 'user' value from the URL parameters using $_GET
                  $user = $_GET['user'];

                  // SQL query to select data from the database table 'form_return_asset'
                  $select_name = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
                  $sql_name = mysqli_query($link, $select_name);
                  $row_name= mysqli_fetch_assoc($sql_name);
                ?>

                <!-- Hidden input field to store 'user' value -->
                <input type="hidden" id="user" name="user" value="<?php echo $_GET['user']; ?>">

                <!-- Input field to print the name of the Authorizing Supervisor -->
                <div class="row mb-3">
                  <label for="age" class="col-sm-4 form-label">Print Name of Authorizing Supervisor: <span class="required">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="authname_fe" value="<?php echo $row_name['authname_fe']; ?>" name="authname_fe" required>
                  </div>
                </div>

                <!-- Button to submit the form -->
                <div class="row mb-3">
                  <label for="" class="col-sm-4 form-label"></label>
                  <div class="col-sm-8">
                    <button type="submit" name="submit_auth_sign" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>
            
              </form> <!-- End of the form -->
              
              <div class="row mb-3">
                <label for="" class="col-sm-4 form-label"></label>
                <div class="col-sm-8">
                  <!-- Display messages related to the Authorizing Supervisor's signature -->
                  <?php echo $msg_auth_sign; ?>

                  <!-- Label for signature -->
                  <label for="sign">Sign Here:</label>

                  <!-- Buttons for clearing and saving signature -->
                  <button id="clearButton">Clear Signature</button>
                  <button id="saveButton">Save</button>
                  
                  <!-- Canvas for capturing signature -->
                  <div id="canvasDiv">
                    <canvas id="signatureCanvas"></canvas>
                  </div>
                  
                </div>
            
              </div>


              <?php
                // Retrieve 'user' value from the URL parameters using $_GET
                $user = $_GET['user'];

                // SQL query to select signature data from the database table 'form_return_asset'
                $select_sign = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
                $sql_sign = mysqli_query($link, $select_sign);
                $row_sign= mysqli_fetch_assoc($sql_sign);

                // Check if 'authsign_fe' exists in the retrieved row
                if($row_sign['authsign_fe']){
                  $img_sign = "signatures/" . $row_sign['authsign_fe'];
                }

              ?>

              <!-- Display label for the Authorizing Supervisor's signature -->
              <div class="row mb-3">
                <label for="" class="col-sm-4 form-label"></label>
                Signature of Authorizing Supervisor:
              </div>

              <!-- Display the image of the Authorizing Supervisor's signature -->
              <div class="row mb-3">
                <label for="" class="col-sm-4 form-label"></label>
                <div class="col-sm-8">
                  <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section> 
    <!-- End Print Name of Authorizing Supervisor: -->

    <!-- Office section -->
    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <h2 style="font-size: 20px;"><center><b>For Office Use Only</b></center></h2>
              <br>

              <form action="" method="post">
                <!-- Display message -->
                <?php echo $msg_off; ?>
                
                <?php
                  // Retrieve 'user' value from the URL parameters using $_GET
                  $user = $_GET['user'];

                  // SQL query to select data from the database table 'form_return_asset'
                  $select_name = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
                  $sql_name = mysqli_query($link, $select_name);
                  $row_name= mysqli_fetch_assoc($sql_name);
                ?>

                <!-- Hidden input field to store 'user' value -->
                <input type="hidden" id="user" name="user" value="<?php echo $_GET['user']; ?>">

                <!-- Input fields to capture Date Received -->
                <div class="row mb-3">
                  <label for="age" class="col-sm-2 form-label">Date Received:</label>
                  <div class="col-sm-4">
                    <input type="date" class="form-control" id="date_recieved_o" value="<?php echo $row_name['date_recieved_o']; ?>" name="date_recieved_o">
                  </div>
                </div>
                <br>

                <!-- Input fields to capture Assets Verified status and Date Verified -->
                <div class="row mb-3">
                  <label for="age" class="col-sm-2 form-label">Assets Verified:</label>
                  <div class="col-sm-2">
                    <?php
                      if($row_name['asset_verified_o'] == "1"){
                        $style = "checked='checked'";
                      }else{
                        $style = "";
                      }
                    ?>
                  
                    <input type="hidden" class="form-check-input" <?php echo $style; ?> name="asset_verified_o" value="0">
                    <input class="form-check-input" <?php echo $style; ?> type="checkbox" value="1" id="asset_verified_o" name="asset_verified_o">                            
                  </div>
                  <label for="age" class="col-sm-2 form-label">Date Verified:</label>
                  <div class="col-sm-3">
                    <input type="date" id="date_verified_o" class="form-control" value="<?php echo $row_name['date_verified_o']; ?>" name="date_verified_o">
                  </div>
                </div>

                <!-- Input fields to capture Updated Inventory List status and Date Updated -->
                <div class="row mb-3">
                  <label for="age" class="col-sm-2 form-label">Updated Inventory List:</label>
                  <div class="col-sm-2">
                    <?php
                      if($row_name['update_inventory_list_o'] == "1"){
                        $style = "checked='checked'";
                      }else{
                        $style = "";
                      }
                    ?>
                  
                    <input type="hidden" class="form-check-input" <?php echo $style; ?> name="update_inventory_list_o" value="0">
                    <input class="form-check-input" <?php echo $style; ?> type="checkbox" value="1" id="update_inventory_list_o" name="update_inventory_list_o">                            
                  
                  </div>
                  <label for="age" class="col-sm-2 form-label">Date Updated:</label>
                  <div class="col-sm-3">
                    <input type="date" id="date_updated_o" class="form-control" value="<?php echo $row_name['date_updated_o']; ?>" name="date_updated_o">
                  </div>
                </div>

                <br>

                <!-- Input field to capture the name of the person who signed off -->
                <div class="row mb-3">
                  <label for="age" class="col-sm-2 form-label">Signed off by:</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" id="signed_off_by_o" value="<?php echo $row_name['signed_off_by_o']; ?>" name="signed_off_by_o"> 
                  </div>
                </div>

                <!-- Button to submit the form -->
                <div class="row mb-3">
                  <div class="col-sm-12">
                    <button type="submit" name="submit_off" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>
              
              </form>

              <?php
                $user = $_GET['user'];

                $select_sign = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$user' LIMIT 1";
                $sql_sign = mysqli_query($link, $select_sign);
                $row_sign11= mysqli_fetch_assoc($sql_sign);


                if($row_sign11['sign_office']){
                  $img_sign11 = "signatures/" . $row_sign11['sign_office'];
                }

              ?>

              <br><br>

              Your Signature: 
              <?php
                if($row_sign11['sign_office'] != NULL){
                  ?>
                  <a href="office.php?user=<?php echo $_GET['user']; ?>">Edit Signature</a>
                  <?php
                }else{
                    ?>
                    <a href="office.php?user=<?php echo $_GET['user']; ?>">Sign Here</a>
                    <?php
                }
              ?>
                
              <br>
              <div class="form-group mb-3">
                <img src="<?php echo $img_sign11 ?>" alt="" width="300px" length="300px">
                <br>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End office section -->

  <?php
    }
  ?>


</main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>

<script>
  function insertNewData(userId) {
    // You can create an AJAX request to insert new data into the database
    // Here's a basic example using jQuery
    $.ajax({
        type: 'POST',
        url: 'asset_return_form.php', // Replace with the actual URL to handle data insertion
        data: { userId: userId },
        success: function(response) {
            // Handle success (maybe show a success message)
            
                swal("Edited is ON!", {
                icon: "success",
                }).then((result) => {
                location.reload();
                });
        },
        error: function() {
            // Handle error (maybe show an error message)
        }
    });
  }
</script>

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
              url: "asset_return_form.php", // Replace with the actual path to your PHP script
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
