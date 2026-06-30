<?php
  // Include header, sidebar file
  include('header.php');
  include('sidebar.php');

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  // database connection
  require_once "database/db.php";

  $id = $_SESSION['id'];
  $msg = "";
  $today = date("d/m/Y"); 

  // Edit profile
  // Check if the 'edit_profile' form has been submitted
  if(isset($_POST['edit_profile'])){
    // Retrieve form data
    $name = $link -> real_escape_string($_POST['name']);
    $lastname = $link -> real_escape_string($_POST['lastname']);
    $user = $_GET['user'];  // Presumably the user ID from the URL parameter
    $phone = $_POST['phone'];

    // Fetch user data from the database based on the provided user ID
    $select ="SELECT * FROM user WHERE id='$user'";
    $sql = mysqli_query($link, $select);
    $row = mysqli_fetch_assoc($sql);

    // Construct and execute an SQL query to update user information in both the 'user' and 'form_1' tables
    $update = "UPDATE user u JOIN form_1 f1 ON (u.form_userid=f1.user_id_f1) SET u.name='$name', u.lastname='$lastname', u.phone='$phone', f1.firstname_f1='$name', f1.lastname_f1='$lastname', f1.hp_f1='$phone' WHERE form_userid='$user'";
    $sql2 = mysqli_query($link, $update);

    // Check if the update query was successful
    if($sql2){
      $_SESSION['status'] = "Data Saved Successfully";
      $_SESSION['status_code'] = "success";
      header("location: details.php");

    }else{
      header('location: index.php');
    }
  }

  // Upload profile image user
  if(isset($_POST['upload-profile'])) {
    $filename = $_FILES["imgupload"]["name"];
    $tempname = $_FILES["imgupload"]["tmp_name"];
    $folder = "img/profile-images/" . $filename;

    // get the image extension
    $extension = substr($filename,strlen($filename)-4,strlen($filename));

    // allowed extensions
    $allowed_extensions = array(".jpg","jpeg",".png",".gif");

    // Validation for allowed extensions .in_array() function searches an array for a specific value.
    if(!in_array($extension,$allowed_extensions))
    {
      $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png /gif format allowed !";
      $_SESSION['status_code'] = "error";
      header("location: details.php");

    }else if(($_FILES["imgupload"]["size"] > 2000000)) {
      $_SESSION['status'] = "Image size exceeds 2MB !";
      $_SESSION['status_code'] = "error";
      header("location: details.php");

    }else{
      $sql = "INSERT INTO profile_image (img_profile, userId, date_upload_img) VALUES ('$filename', '$id', '$today')";
    
      // Execute query
      mysqli_query($link, $sql);
  
      // Now let's move the uploaded image into the folder: image
      if (move_uploaded_file($tempname, $folder)) {
        echo "<meta http-equiv='refresh' content='0'>";    //refresh all page
          
      } else {
        $_SESSION['status'] = "Failed to upload profile image !";
        $_SESSION['status_code'] = "error";
        header("location: details.php");
      }

    }
  }

  // Check if the 'signaturesubmit' form has been submitted
  if(isset($_POST['signaturesubmit'])){ 
    // Retrieve form data
    $signature = $_POST['signature'];
    $user = $_POST['user'];

    // Generate a unique filename for the signature
    $signatureFileName = uniqid().'.png';

    // Remove unnecessary prefixes from the base64-encoded signature data
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);

    // Decode base64 data and save the signature to a file
    $data = base64_decode($signature);
    $file = 'signatures/'.$signatureFileName;
    file_put_contents($file, $data);

    // Check if a signature already exists for the user
    $checkuserid = "SELECT * FROM signature WHERE status='1' AND user_id_s='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // If a signature exists, update the existing record
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName', `status` = '1', `date_sign` = '$today' WHERE `user_id_s` = '$user' AND status='1'") or die(mysqli_error());
        if($query_run){
          $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
          
        }else{
          $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        }
    }else{
      // If no signature exists, insert a new record
      $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) VALUES ('$signatureFileName', '$user', '1', '$today')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }
  } 

?>

  <main id="main" class="main">
	
    <div class="pagetitle">
      <h1>Profile Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Profile Details</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <center>  
                <form method="post" action="" enctype="multipart/form-data">
                  <?php
                    // Query to select the latest profile image for a specific user
                    $img_sql = mysqli_query($link, "SELECT * FROM profile_image WHERE userId='$id' ORDER BY imgpId DESC LIMIT 1");

                    // Check if there are any rows in the result set
                    if(mysqli_num_rows($img_sql) > 0){
                      // Loop through each row in the result set
                      while($rowImg = mysqli_fetch_array($img_sql)){
                        // Check if the image profile column has a value
                        if($rowImg['img_profile']){
                          $img = "img/profile-images/" . $rowImg['img_profile'];
                        }else{
                          // If there is no profile image, use a default image
                          $img = "img/profile-images/person.jpg";
                        }
                  ?>
                    <!-- Display the profile image -->
                    <img src="<?php echo $img; ?>" alt="img" style="border: 1px solid #ddd;
                    border-radius: 50%;
                    padding: 5px; display: block;
                    margin-left: auto;
                    margin-right: auto;" height="15%" width="15%"/>
                    
                  <?php
                    }
                    }else{
                      echo "No Image Available";
                    }
                  ?>

                  <input type="file" required name="imgupload" id="imgupload" style="margin-top: 10px;" class="form-control-img">
                  <button type="submit" name="upload-profile" style="font-size: 11px; margin-top: 10px; margin-bottom: 20px;" class="btn btn-primary">Upload Image</button>
                  <br><br>
                </form>  
              </center>   
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <form action="" method="post">
                <?php
                  // Extract user ID from the URL parameter 'user'
                  $id = $_GET['user'];
                  
                  // SQL query to select data from multiple tables (user, form_1, form_2) based on user ID
                  $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 JOIN form_2 ON form_2.user_id_f2 = form_1.user_id_f1 WHERE form_userid='$id'";

                  // Execute the SQL query
                  $results = mysqli_query($link, $sqls);

                  // Check if there are any rows in the result set
                  if(mysqli_num_rows($results) > 0){
                    // Loop through each row in the result set
                    while($row = mysqli_fetch_assoc($results)){
                      // SQL query to select data from 'company' table based on the company ID associated with the user
                      $sqlco = "SELECT * FROM company JOIN user ON company.c_id=user.companyidd";
                      $sqlcoo = mysqli_query($link, $sqlco);

                      // Fetch data related to the company from the result of the second SQL query
                      $rowco = mysqli_fetch_assoc($sqlcoo);
                  
                      // Extract company name from the fetched data
                      $companyname = $rowco['c_name'];
                ?>

                <b>ACCOUNT INFORMATION</b><br>
              
                <div class="row mb-3">
                  <label for="username" class="col-md-4 col-lg-3 col-form-label">Username</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="username" type="text" class="form-control" id="username" value="<?php echo $row['username']; ?>" readonly>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="Email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="email" type="email" class="form-control" id="Email" value="<?php echo $row['email']; ?>" readonly>
                  </div>
                </div> 

                <div class="row mb-3">
                  <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Account Status</label>
                  <div class="col-md-8 col-lg-9">
                    <?php
                      if($row['status'] == "1"){
                        $status = "Active";
                      }else{
                        $status = "Inactive";
                      }
                    ?>
                    <input name="status" type="text" class="form-control" id="status" value="<?php echo $status ; ?>" readonly>
                  </div>
                </div>

                <br>
                <b>DETAILS INFORMATION</b><br>

                <div class="row mb-3">
                  <label for="username" class="col-md-4 col-lg-3 col-form-label">Staff ID</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="staffid" type="text" class="form-control" id="staffid" value="<?php echo $row['staffid_f1']; ?>" readonly>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="fullName" class="col-md-4 col-lg-3 col-form-label">First Name <span class="required">*</span></label>
                  <div class="col-md-8 col-lg-9">
                    <input name="name" type="text" class="form-control" onkeyup="this.value = this.value.toUpperCase();" id="name" value="<?php echo $row['name']; ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Last Name <span class="required">*</span></label>
                  <div class="col-md-8 col-lg-9">
                    <input name="lastname" type="text" class="form-control" onkeyup="this.value = this.value.toUpperCase();" id="lastname" value="<?php echo $row['lastname']; ?>" required>
                  </div>
                </div>
      
                <div class="row mb-3">
                  <label for="Phone" class="col-md-4 col-lg-3 col-form-label">Mobile Number <span class="required">*</span></label>
                  <div class="col-md-8 col-lg-9">
                    <input name="phone" type="text" patern="[0-9]{1}[0-9]{9,10}" class="form-control" id="Phone" value="<?php echo $row['phone']; ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="company" class="col-md-4 col-lg-3 col-form-label">Company </label>
                  <div class="col-md-8 col-lg-9">
                    <input name="company" type="text" class="form-control" id="company" value="<?php echo $companyname ?>" readonly>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="Job" class="col-md-4 col-lg-3 col-form-label">Designation </label>
                  <div class="col-md-8 col-lg-9">
                    <input name="job" type="text" class="form-control" id="Job" value="<?php echo $row['designation_f2']; ?>" readonly>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="" class="col-md-4 col-lg-3 col-form-label"></label>
                  <div class="col-md-8 col-lg-9">
                    <button type="submit" name="edit_profile" class="btn btn-primary">Save Changes</button>
                  </div>
                </div>

                <?php
                    }
                  }
                ?>

              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

  
  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>