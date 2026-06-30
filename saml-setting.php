<?php
  // Include header, sidebar file
  include('header.php');
  include('sidebar.php');

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  // Include database connection file
  require_once "database/db.php";
  $id = $_SESSION['id'];  // Get user id from session

  // Check if the form is submitted for editing email settings
  if(isset($_POST['edit_saml'])){
  
    // Retrieve values from the form
    $smtp_server = $_POST['smtp_server'];
    $smtp_username = $_POST['smtp_username'];
    $smtp_password = $_POST['smtp_password'];
    $smtp_secure = $_POST['smtp_secure'];
    $port = $_POST['port'];
    
    // Update the email settings in the database
    $update1 = "UPDATE email_setting SET smtp_server='$smtp_server', smtp_username='$smtp_username', smtp_password='$smtp_password', smtp_secure='$smtp_secure', port='$port' where email_id='1'";
    $sql1 = mysqli_query($link, $update1);
      
    // Check if the update was successful
    if($sql1){
      // Set session variables for success message
      $_SESSION['status'] = "Data Saved Successfully";
      $_SESSION['status_code'] = "success";
      header("location: details.php");  // Redirect to the details page

    }else{
      // Redirect to the index page in case of failure
      header('location: index.php');
    }

  }

?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Saml Settings</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Settings</li>
          <li class="breadcrumb-item active">Saml Settings</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <form action="#" method="post">
                <?php
                  // Select email settings from the database for email_id = 1
                  $select1 ="SELECT * FROM email_setting WHERE email_id='1'";
                  $sql1 = mysqli_query($link, $select1);

                  // Fetch the result as an associative array
                  $row = mysqli_fetch_assoc($sql1);
                ?>

                <div class="row mb-3">
                  <label for="fullName" class="col-md-4 col-lg-3 col-form-label">IDP Servers</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="smtp_server" type="text" class="form-control" id="smtp_server" value="<?php echo $row['smtp_server']; ?>">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="company" class="col-md-4 col-lg-3 col-form-label">Client ID</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="smtp_username" type="text" class="form-control" id="smtp_username" value="<?php echo $row['smtp_username']; ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="Job" class="col-md-4 col-lg-3 col-form-label">Client Secret</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="smtp_secure" type="text" class="form-control" id="smtp_secure" value="<?php echo $row['smtp_secure']; ?>" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="Job" class="col-md-4 col-lg-3 col-form-label">SP RedirectURL</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="port" type="text" class="form-control" id="port" value="<?php echo $row['port']; ?>" required>
                  </div>
                </div>
                                  
                <div class="row mb-3">
                  <label for="" class="col-md-4 col-lg-3 col-form-label"></label>
                  <div class="col-md-8 col-lg-9">
                    <button type="submit" name="edit_email" class="btn btn-primary" style="margin-right: 10px;">Save Changes</button> 
                  </div>
                </div>
      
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