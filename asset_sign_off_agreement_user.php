<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include 'define.php';
  require_once "database/db.php";

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  // Initializing variables
  $user = $_GET['user'];

  // This code retrieves the latest signature data for the specified user and status from the database
  $select_sign_s = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
  $sql_sign_s = mysqli_query($link, $select_sign_s);
  $row_sign_s= mysqli_fetch_assoc($sql_sign_s);

  // Initializing variables
  $id = $_SESSION['id'];
  $msg_u = "";
  $msg_err_input = "";
  $msg_del_file = "";

  // signature of staff / ACKNOWLEDGMENT
  if(isset($_POST['image'])){ 
    // Retrieving data from the POST request
    $signature = $_POST['image'];
    $user = $_POST['user'];

    // Generating a unique filename for the signature image
    $signatureFileName = uniqid().'.png';

    // Processing the signature image data
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);
    $data = base64_decode($signature);

    // Saving the decoded signature image to a file
    $file = 'signatures/'.$signatureFileName;
    file_put_contents($file, $data);

    // Checking if a signature for the user already exists
    $checkuserid = "SELECT * FROM signature WHERE status='1' AND user_id_s='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      // If a signature for the user already exists, update the existing signature
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName', `status` = '1', `date_sign` = '$today' WHERE `user_id_s` = '$user' AND status='1'") or die(mysqli_error());
      
      // Displaying a success or failure message based on the update query result
      if($query_run){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }else{
      // If no signature exists for the user, insert a new signature record
      $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) VALUES ('$signatureFileName', '$user', '1', '$today')";
      $query_sql = mysqli_query($link, $sql);

      // Displaying a success or failure message based on the insertion query result
      if($query_sql){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded Signature <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    
    }
  } 

  // Handling HR data submission
  if(isset($_POST['save_hr'])){
    $user = $_GET['user'];

    // Retrieving data from the POST request
    $approval_name = $link -> real_escape_string($_POST['approval_name']);
    $approval_ic = $link -> real_escape_string($_POST['approval_ic']);

    // Update existing signature record if found
    $query_run = mysqli_query($link, "UPDATE signature SET approval_name = '$approval_name', approval_ic = '$approval_ic' WHERE user_id_s = '$user' AND status='2'");
  
    if($query_run){
      $msg_u = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Data update successfully <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }else{
      $msg_u = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    }
  }

  // db: form_3
  if(isset($_POST['submit_form_3'])){
    // Escaping and retrieving get data
    $user = $_GET['user'];
    $select_f3 = "SELECT * FROM form_3 WHERE user_id_f3='$user'";
    $sql1 = mysqli_query($link, $select_f3);
   
    if(mysqli_num_rows($sql1) > 0){
      // If user's form_3 data exists, update acknowledgment values
      $query_run = mysqli_query($link, "UPDATE `form_3` SET `ack1` = '1', `ack2` = '1',  `user_id_f3` = '$user' WHERE `user_id_f3` = '$user'") or die(mysqli_error());
      
      $_SESSION['status'] = "I agree to terms !";
      $_SESSION['status_code'] = "success";
    }else{
      // If user's form_3 data doesn't exist, insert new acknowledgment values
      $sqlf3 = "INSERT INTO form_3 (ack1, ack2, user_id_f3) VALUES ('1', '1', '$user')";
      $query_runf3 = mysqli_query($link, $sqlf3) or die(mysqli_error($link));
      
      $_SESSION['status'] = "I agree to terms !";
      $_SESSION['status_code'] = "success";
    }
  }


?>

<style>
  table {
  border: 1px solid black;
  border-collapse: collapse;
  height: 40px;
  width: 100%;
  /* padding-right: 20px; */
}

th, td {
  text-align: left;
  padding: 7px;
  border: 1px solid black;
  border-collapse: collapse;
  }

</style>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="pagetitle">
      <h1>Asset Sign Off Agreement</h1>
      <?php
        if($role == "1"){ // admin section
          ?>
            <nav>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <?php
                  $user = $_GET['user'];
                  $select = "SELECT * FROM user WHERE form_userid = '$user'";
                  $sql2 = mysqli_query($link, $select);
                  $row2222 = mysqli_fetch_assoc($sql2);

                  if($row2222['companyidd'] == "1"){
                    ?>
                    <li class="breadcrumb-item"><a href="fronix_sdn_bhd.php">Staff</a></li>
                    <?php
                  }else{
                    ?>
                    <li class="breadcrumb-item"><a href="intra_logyc_sdn_bhd.php">Staff</a></li>
                    <?php
                  }
                  
                ?>
                <li class="breadcrumb-item active">Asset Sign Off Agreement</li>
              </ol>
            </nav>
          <?php
        }else{
          ?>
            <nav>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
                <li class="breadcrumb-item active">Asset Sign Off Agreement</li>
              </ol>
            </nav>
          <?php
        }
      ?>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">
              <br>
              <?php
                $user = $_GET['user'];

                // Selecting data from the 'user' table based on the provided 'user_id'
                $select = "SELECT * FROM user WHERE form_userid = '$user'";
                $sql2 = mysqli_query($link, $select);
                $row2222qq = mysqli_fetch_assoc($sql2);
    
                // Checking a condition based on retrieved data and generating print links accordingly
                if($row2222qq['companyidd'] == "1"){  // Print file for Fronix company
                  // If the condition is met, show print link for a specific agreement for fronix
                  ?>
                  <div align="right">
                    <a href="print/asset_sign_off_agreement_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                }else{  // Print file fo Intralogyc company
                  ?>
                  <div align="right">
                    <a href="print/asset_sign_off_agreement_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                  </div>
                  <?php
                }

              ?>
              
              <!-- Agreement content and form -->
              <div id="3box">
                <div class="box">
                  <p style="font-size: 23px; color: white;">ASSET SIGN OFF AGREEMENT</p>
                </div>
              </div>
            
              <form id="form" method="post" action="">
                <!-- Retrieving data for form_1 and related signature -->
                <?php
                  $user = $_GET['user'];

                  $select_form_1 ="SELECT * FROM form_1 JOIN signature ON form_1.user_id_f1=signature.user_id_s WHERE user_id_f1='$user'";
                  $sql1 = mysqli_query($link, $select_form_1);
                  $row33 = mysqli_fetch_assoc($sql1);

                  $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='2' LIMIT 1";
                  $sql_sign = mysqli_query($link, $select_sign);
                  $row_sign= mysqli_fetch_assoc($sql_sign);

                  if($row_sign['signature_name']){
                    $img_sign = "signatures/" . $row_sign['signature_name'];
                  }

                  $select_sign_s = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' ORDER BY id_s DESC LIMIT 1";
                  $sql_sign_s = mysqli_query($link, $select_sign_s);
                  $row_sign_s= mysqli_fetch_assoc($sql_sign_s);

                  if($row_sign_s['signature_name']){
                    $img_sign_staff = "signatures/" . $row_sign_s['signature_name'];
                  }

                  $select_user= "SELECT * FROM user JOIN company ON user.companyidd=company.c_id WHERE form_userid = '$user'";
                  $result = mysqli_query($link, $select_user);

                  if(mysqli_num_rows($result) > 0){
                      while($row = mysqli_fetch_assoc($result)){
                          $namecompany = $row['c_name'];

                ?>

                <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
            
                <!-- Agreement content -->
                <div style="text-align:justify;">
                  <!-- List of agreement terms -->
                  <ol>
                    <li style= "margin: 10px 0;">I undertake to use the asset only for the business and work of <?php echo $namecompany; ?> and shall not use it for any unlawful or prohibited purpose.</li>
                    <li style= "margin: 10px 0;">I undertake not to load/ use any unauthorized data (movies, songs, portable games, portable software, etc.) during use of the asset.</li>
                    <li style= "margin: 10px 0;">I undertake to take proper and reasonable care of the asset at all the times, shall not misuse the same and take all necessary and adequate safeguard to protect the asset of <?php echo $namecompany; ?>.</li>
                    <li style= "margin: 10px 0;">I agree that the asset shall be the property of <?php echo $namecompany; ?> at all times and that I will not have any right, <?php echo $namecompany; ?> or interest in the said asset except using such asset during my employment with <?php echo $namecompany; ?> or for such duration as may be decided by <?php echo $namecompany; ?>. Provided that <?php echo $namecompany; ?> will have the right to take back the asset at any time it deems fit without assigning any reason for the same.</li>
                    <li style= "margin: 10px 0;">I agree, in case of a loss of the laptop, the employee-user has to immediately report the loss, with all the relevant Information relating to the loss, to the relevant HR & IT Head.</li>
                    <li style= "margin: 10px 0;">I agree, in case of the loss of laptop - be it on, or off Company premises, due to negligence of the employee- user, the company will recover the cost of the laptop from the employee- user (current market value). It is the company’s discretion to impose further penalties on account of loss of sensitive company information.</li>
                    <li style= "margin: 10px 0;">I agree to submit myself to random audit by <?php echo $namecompany; ?>, to check the physical presence as well as the functional usability of the asset.</li>
                    <li style= "margin: 10px 0;">I undertake to maintain the secrecy and the confidentiality, at all times, with respect to all the data and information relating to <?php echo $namecompany; ?> and or used in relation to my employment with <?php echo $namecompany; ?>, contained in the asset, whether past, present or future, in whatever form. I shall not delete any data from the asset or official email. </li>
                    <li style= "margin: 10px 0;">I understand that I should not exchange my laptop with any other employee within the organization.  </li>
                    <li style= "margin: 10px 0;">I understand that I cannot format, install, or change any settings of the given laptop unless the necessary approvals are taken.  </li>
                    <li style= "margin: 10px 0;">I agree to defend and indemnify <?php echo $namecompany; ?> against, and hold <?php echo $namecompany; ?> harmless from, all claims, damages and losses, and expenses of any kind arising from or connected with the use of asset.</li>
                    <li style= "margin: 10px 0;">In case of my leaving the employment or being terminated for any reason, I will hand over the asset to <?php echo $namecompany; ?> to the IT Administrator (or HR in case of Administrator absence) in good condition before leaving the office premises failing which <?php echo $namecompany; ?> is authorized to file legal action or penalty against me.</li>
                    <li style= "margin: 10px 0;">The equipment will always remain <?php echo $namecompany; ?>’s property.</li>
                  </ol> 
                  <br>
                  The term of this agreement will be enforced till the last day of working in the organization.
                  <br><br>

                  <?php
                    $select_form_3 ="SELECT * FROM form_3 WHERE user_id_f3='$user'";
                    $sql3 = mysqli_query($link, $select_form_3);
                    $row3 = mysqli_fetch_assoc($sql3);
            
                    if($row3['ack1'] == "1"){
                      $style1 = "checked='checked'";
                    }else{
                      $style1 = "";
                    }

                    if($row3['ack2'] == "1"){
                      $style2 = "checked='checked'";
                    }else{
                      $style2 = "";
                    }
                  ?>

                  <!-- Checkbox inputs for agreement acknowledgment -->
                  <input <?php echo $style1; ?> value="<?= $row3['ack1']; ?>" class="active" type="checkbox" id="ack1" name="ack1" value="1" required> I have received all the above stated items and I am satisfied with their working condition. 
                  <br>
                  <input <?php echo $style2; ?> value="<?= $row3['ack2']; ?>" class="question" type="checkbox" id="ack2" name="ack2" value="1" required> I, acknowledge that I have read and understood the terms and conditions of this agreement and further agree to abide by all the terms and conditions set forth herein:
                  <br><br>

                  <!-- Display signatures and other details if both acknowledgments are agreed -->
                  <?php
                    if($row3['ack1'] == "1" && $row3['ack2'] == "1"){
                      ?>
                        <table>
                          <tr>
                            <td> Name: <?php echo $row33['firstname_f1']?> <?php echo $row33['lastname_f1']?></td>
                            <td> IC Number: <?php echo $row33['ic_passport_f1']?></td>
                          </tr>
                          <tr>
                            <td> Sign: 
                              <img src="<?php echo $img_sign_staff ?>" alt="" width="200px" length="200px">
                            </td>
                            <td> Date: <?php echo $row_sign_s['date_sign']?></td>
                          </tr>
                        </table>
                        <br>
                        <b>Manager / HR </b>
                        <table>
                          <tr>
                            <td> Name: <?php echo $row_sign['ap_name_f2']?></td>
                            <td> IC Number: <?php echo $row_sign['ap_ic_f2']?></td>
                          </tr>
                          <tr>
                            <td> Sign: 
                              <img src="<?php echo $img_sign ?>" alt="" width="200px" length="200px">
                            </td>
                            <td> Date: <?php echo $row_sign['date_sign']?></td>
                          </tr>
                        
                        </table>
                        <br>
                      <?php
                    }else{
                      ?>
                        <button type="submit" name="submit_form_3">I agree to terms !</button>
                      <?php
                    }
                  ?>
                  <br>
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

    <?php
      // Selecting form_3 data for a specific user
      $select_form_3_permission ="SELECT * FROM form_3 WHERE user_id_f3='$user'";
      $sql1_permission = mysqli_query($link, $select_form_3_permission);
      $row1_permission = mysqli_fetch_assoc($sql1_permission);

      // Checking user role and permission_f3 to determine if the following section should be displayed
      if($role == "2" && $row1_permission['permission_f3'] == "1"){
        ?>
        <section>
          <div class="row">
            <div class="col-xl-12">
              <div class="card">
                <div class="card-body pt-3">
                  <h5 class="card-title"> Edit Your Signature:</h5>

                  <div class="form-row">
                    <div class="form-group mb-3">
                      <?php echo isset($msg)?$msg:''; ?>

                      <label for="sign">Sign Here:</label>
                      <button id="clearButton">Clear Signature</button>
                      <button id="saveButton">Save</button>
                      
                      <div id="canvasDiv">
                        <canvas id="signatureCanvas"></canvas>
                      </div>
                    </div>
                  </div>  

                  <?php
                    $user = $_GET['user'];

                    // Fetching signature data for the user
                    $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' LIMIT 1";
                    $sql_sign = mysqli_query($link, $select_sign);
                    $row_sign= mysqli_fetch_assoc($sql_sign);

                    if($row_sign['signature_name']){
                      // If the signature exists, getting the image path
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
            url: "asset_sign_off_agreement_user.php", // Replace with the actual path to your PHP script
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