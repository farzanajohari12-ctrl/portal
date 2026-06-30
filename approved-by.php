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

  $user = $_GET['user'];  // Get user information from the GET request
  $msg_auth_sign="";

  if(isset($_POST['signaturesubmit'])){ // If the form with name 'signaturesubmit' is submitted
    // Get signature and user data from the POST request
    $signature = $_POST['signature'];
    $user = $_POST['user'];

    // Generate a unique file name for the signature
    $signatureFileName = uniqid().'.png';

    // Removing unwanted parts from the signature data
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);

    // Decode the base64 encoded signature data
    $data = base64_decode($signature);

    // Define the file path to store the signature
    $file = 'signatures/'.$signatureFileName;

    // Write the signature data to the file
    file_put_contents($file, $data);

    // Check if a record for the user with status=4 exists in the 'signature' table
    $checkuserid = "SELECT * FROM signature WHERE user_id_s='$user' AND status='4' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // If the record exists, update the existing signature name
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName' WHERE `user_id_s` = '$user' AND status='4'") or die(mysqli_error());
      if($query_run){
        // If the query is successful, set a success message in the session
        $_SESSION['status'] = "Signature uploaded sucessfully !";
        $_SESSION['status_code'] = "success";
      }else{
        // If the query fails, set an error message in the session
        $_SESSION['status'] = "Failed to upload signature !";
        $_SESSION['status_code'] = "error";
      }
    }else{
      // If no record is found, set an error message in the session
      $_SESSION['status'] = "Failed to upload signature !";
      $_SESSION['status_code'] = "error";
    }
  } 
    
?>

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Resignation Letter</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="resignation-letter.php?user=<?php echo $_GET['user']; ?>">Resignation Letter</a></li>
        <li class="breadcrumb-item active">Office</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section profile">
    <div class="row">

      <div class="col-xl-12">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Go back link -->
            <a class="close" href="javascript:history.go(-1)"></a>
            <!-- Title -->
            <h2 style="font-size: 20px;"><center><b>Approved By:</b></center></h2>
            <br>
            
            <div class="form-row">
              <div class="form-group mb-3">
                <!-- Display message for signature submission -->
                <?php echo isset($msg_auth_sign)?$msg_auth_sign:''; ?>

                <!-- Label for signature -->
                <label for="sign">Sign Here:</label>
                
                <!-- Canvas for signature -->
                <div id="canvasDiv"></div>
                <br>
                
                <!-- Clear and Save buttons for signature -->
                <button type="button" class="btn btn-danger" id="reset-btn">Clear</button>
                <button type="button" class="btn btn-success" id="btn-save">Save</button>
                <br><br>

              </div>

              <!-- Form for signature submission -->
              <form id="signatureform" action="" style="display:none" method="post">
                <input type="hidden" id="signature" name="signature">
                <input type="hidden" name="signaturesubmit" value="1">
                <input type="hidden" id="user" name="user" value="<?php echo $_GET['user']; ?>">
              </form>
            
            </div>  

            <?php
              // Get user ID from GET parameters
              $user = $_GET['user'];

              // Select the signature for the user with status=4
              $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='4' LIMIT 1";
              $sql_sign = mysqli_query($link, $select_sign);
              $row_sign= mysqli_fetch_assoc($sql_sign);


              // If a signature exists for the user, display it
              if($row_sign['signature_name']){
                $img_sign = "signatures/" . $row_sign['signature_name'];
              }

            ?>
            Your Signature:
            <br>
            <div class="form-group mb-3">
              <!-- Display user's signature -->
              <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">
              <br>
            </div>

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