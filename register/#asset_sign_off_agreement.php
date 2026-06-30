<?php
  // Include database connection file
  include '../database/db.php';

  $today = date("d/m/Y"); 
  $user = $_GET['user'];

  // Database: form_3
  if(isset($_POST['submit_form_3'])){

    $user = $_GET['user'];  // Retrieve the 'user' parameter from the URL using the GET method

    // Construct SQL query to insert data into 'form_3' table
    $sqlf3 = "INSERT INTO form_3 (ack1, ack2, user_id_f3) VALUES ('1', '1', '$user')";

    // Execute the SQL query and handle any errors
    $query_runf3 = mysqli_query($link, $sqlf3) or die(mysqli_error($link));

  }

  // Construct SQL query to select all columns from 'form_3' where 'user_id_f3' matches the specified user
  $select_form_3 ="SELECT * FROM form_3 WHERE user_id_f3='$user'";
  $sql3 = mysqli_query($link, $select_form_3);
  $row3 = mysqli_fetch_assoc($sql3);

  // Save signature of employee
  if(isset($_POST['image'])){ 
    $signature = $_POST['image'];
    $user = $_POST['user'];

    $signatureFileName = uniqid().'.png';
    $signature = str_replace('data:image/png;base64,', '', $signature);
    $signature = str_replace(' ', '+', $signature);
    $data = base64_decode($signature);
    $file = '../signatures/'.$signatureFileName;
    file_put_contents($file, $data);

    $checkuserid = "SELECT * FROM signature WHERE status='1' AND user_id_s='$user' LIMIT 1";
    $res_u = mysqli_query($link, $checkuserid);
    if(mysqli_num_rows($res_u) > 0){
      $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$signatureFileName', `status` = '1', `date_sign` = '$today' WHERE `user_id_s` = '$user' AND status='1'") or die(mysqli_error());

      if($query_run){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded!  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";

        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    }else{
      $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) VALUES ('$signatureFileName', '$user', '1', '$today')";
      $query_sql = mysqli_query($link, $sql);

      if($query_sql){
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Signature Uploaded!  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        
      }else{
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Uploaded! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
      }
    } 
  }

  // Upload image signature
  if (isset($_POST['upload-signature'])) {
    $filename = $_FILES["signimg"]["name"];
    $tempname = $_FILES["signimg"]["tmp_name"];
    $folder = "../signatures/" . $filename;

    // get the image extension
    $extension = substr($filename, strlen($filename) - 4, strlen($filename));

    // allowed extensions
    $allowed_extensions = array(".jpg", ".jpeg", ".png");

    // Validation for allowed extensions .in_array() function searches an array for a specific value.
    if (!in_array($extension, $allowed_extensions)) {
      $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Invalid format. Only jpg / jpeg / png format allowed !</div>";
    } else if ($_FILES["signimg"]["size"] > 9000000) {
      $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Signature size exceeds 2MB !</div>";
    } else {
      $checksignature = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' LIMIT 1";
      $res_u = mysqli_query($link, $checksignature);

      if (mysqli_num_rows($res_u) > 0) {
        $query_run = mysqli_query($link, "UPDATE `signature` SET `signature_name` = '$filename', `user_id_s` = '$user', `status` = '1', `date_sign` = '$today', `permission` = '1'  WHERE `user_id_s` = '$user' AND status='1'") or die(mysqli_error());

        // Now let's move the uploaded image into the folder: image
        if (move_uploaded_file($tempname, $folder)) {
          $msg_img_profile = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            
            <form method="POST">
            Signature uploaded successfully
                <button type="submit" name="close_button_clicked" class="close btn btn-outline-success-edit" style="float: right !important;" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </form>
          </div>';

        } else {
          $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Failed to upload signature !</div>";
        }
      } else {
        $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign, permission) VALUES ('$filename', '$user', '1', '$today', '1')";

        // Execute query
        mysqli_query($link, $sql);

        // Now let's move the uploaded image into the folder: image
        if (move_uploaded_file($tempname, $folder)) {
          $msg_img_profile = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            
          <form method="POST">
          Signature uploaded successfully
              <button type="submit" name="close_button_clicked" class="close btn btn-outline-success-edit" style="float: right !important;" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </form>
          </div>';
      
        } else {
          $msg_img_profile = "<div class='alert alert-danger alert-dismissible fade show' role='alert'><button type='button' class='close' data-dismiss='alert'>&times;</button> Failed to upload signature !</div>";
        }
      }

    }
  }

?>

<!DOCTYPE html>
<html lang="en" >

  <head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>ILSB-SSO</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <?php
      $img_sql = mysqli_query($link, "SELECT * FROM favicon ORDER BY f_id DESC LIMIT 1");
      if(mysqli_num_rows($img_sql) > 0){
          while($row = mysqli_fetch_array($img_sql)){

            $img = "img/favicon/" . $row['f_img'];
        
    ?>

      <link href="<?php echo $img ?>" rel="icon">
      <link href="<?php echo $img ?>" rel="apple-touch-icon">

    <?php
        }
      }
    ?>

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jquery cdn -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- jquery ui css cdn  -->
    <link type="text/css" href="assets/css/jquery-ui.css" rel="stylesheet">

    <!-- jquery ui js cdn  -->
    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/south-street/jquery-ui.css" rel="stylesheet">

    <!-- signature library js -->
    <script src="assets/js/jquery.signature.min.js"></script>
    <script src="assets/js/jquery.signature.js"></script>

    <!-- signature library css -->
    <link rel="stylesheet" type="text/css" href="assets/css/jquery.signature.css">

    <!-- =======================================================
    * Template Name: NiceAdmin - v2.4.0
    * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->

    <!-- signature css -->
    <style>
      #canvasDiv{
        position: relative;
        border: 2px dashed grey;
        height:60px;
        width: 300px;
      }
    </style>

  </head>

  <body>
    <main style="background-color:#0b1f48;">
      <div class="container">
        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
                <div class="d-flex justify-content-center py-4">
                  <?php
                    // Retrieve the latest logo record from the database
                    $img_sql = mysqli_query($link, "SELECT * FROM logo ORDER BY logo_id DESC LIMIT 1");

                    // Check if there is at least one row returned
                    if(mysqli_num_rows($img_sql) > 0){
                      // Loop through the result set
                      while($row = mysqli_fetch_array($img_sql)){
                      
                        // Check if the logo_img column is not empty
                        if($row['logo_img']){
                          $img = "img/logo/" . $row['logo_img'];
                        }else{
                          $img = "img/logo/default-img.png";
                        }
                  ?>
                    <!-- Displaying the logo image with dynamic source -->
                    <a href="#" class="logo d-flex align-items-center w-auto">
                      <img src="<?php echo $img ?>" alt="" width="100px" length="300px">
                    </a>
                  <?php
                        }
                    }else{
                        echo "No Image Available";
                    }
                  ?>
                </div><!-- End Logo -->

                <div class="card">
                  <div class="card-body card-register">
                    <div class="pt-4 pb-2">
                      <h5 class="card-title text-center pb-0 fs-4">Asset Sign Off Agreement</h5>
                    </div>
                    <br>

                    <form id="form" method="post" action="#">
                      <?php
                        // Get the 'user' parameter from the URL
                        $user = $_GET['user'];

                        // SQL query to retrieve data from multiple tables using JOIN
                        $select_form_2= "SELECT * FROM form_2 JOIN register ON form_2.user_id_f2=register.user_id JOIN company ON company.c_id=register.company_id WHERE user_id_f2 = '$user'";
                        $result = mysqli_query($link, $select_form_2);  // Execute the SQL query

                        // Check if there are rows in the result set
                        if(mysqli_num_rows($result) > 0){
                          // Loop through the result set
                          while($row = mysqli_fetch_assoc($result)){
                            $namecompany = $row['c_name'];  // Assign the 'c_name' column value to the variable $namecompany
                      ?>

                      <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
                      
                      <div style= "height: 250px; text-align:justify; border: 1px solid #ddd; word-wrap:break-word; overflow-y: scroll;">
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
                          // Check if $row3['ack1'] is equal to "1"
                          if($row3['ack1'] == "1"){
                            // If true, set $style1 to "checked='checked'"
                            $style1 = "checked='checked'";
                          }else{
                            // If false, set $style1 to an empty string
                            $style1 = "";
                          }

                          // Check if $row3['ack2'] is equal to "1"
                          if($row3['ack2'] == "1"){
                            // If true, set $style2 to "checked='checked'"
                            $style2 = "checked='checked'";
                          }else{
                            // If false, set $style2 to an empty string
                            $style2 = "";
                          }
                        ?>
                        <input <?php echo $style1; ?> value="<?= $row3['ack1']; ?>" class="active" type="checkbox" id="ack1" name="ack1" value="1" required> I have received all the above stated items and I am satisfied with their working condition. 
                          <br>

                        <input <?php echo $style2; ?> value="<?= $row3['ack2']; ?>" class="question" type="checkbox" id="ack2" name="ack2" value="1" required> I, acknowledge that I have read and understood the terms and conditions of this agreement and further agree to abide by all the terms and conditions set forth herein:
                        <br><br>
                      
                        <?php
                          // Check if both $row3['ack1'] and $row3['ack2'] are equal to "1"
                          if($row3['ack1'] == "1" && $row3['ack2'] == "1"){
                            ?>
                              <!-- If both conditions are true, do nothing (no content is displayed) -->
                            <?php
                          }else{
                            ?>
                            <!-- If either or both conditions are false, display a submit button -->
                            <button type="submit" name="submit_form_3">I agree to terms !</button>
                            <?php
                          }
                        ?>
                        <br>
                      </div>

                      <?php
                          }
                        }
                      ?>

                    </form>

                    <br><br>
                    <?php
                      if($row3['ack1'] == "1" && $row3['ack2'] == "1"){
                        ?>
                        <div class="answer">
                          <div class="form-row ">
                            <div class="form-group mb-3">
                              <hr>
                              <!-- Display any message (if set) - likely an error or success message -->
                              <?php echo isset($msg)?$msg:''; ?>
                              <label for="sign">Sign Here:</label>
                              <button id="clearButton">Clear Signature</button> <!-- Button to clear the signature -->
                              <button id="saveButton">Save</button> <!-- Button to save the signature -->

                              <!-- Container for the signature canvas -->
                              <div id="canvasDiv">
                                <canvas id="signatureCanvas"></canvas>
                              </div>
                            </div>
                          </div>

                          OR<br><br>
                          
                          <div class="form-row">
                            <div class="form-group mb-3">
                              <?php
                                // Get the 'user' parameter from the URL
                                $user = $_GET['user'];

                                // Query to select data from the 'form_1' table based on the user_id
                                $select_form_1 = "SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                $sql2 = mysqli_query($link, $select_form_1);
                                $row2 = mysqli_fetch_assoc($sql2);  // Fetch the result as an associative array

                                // Query to select data from the 'signature' table based on the user_id and status
                                $select_sign = "SELECT * FROM signature WHERE user_id_s='$user' AND status='1' LIMIT 1";
                                $sql_sign = mysqli_query($link, $select_sign);
                                $row_sign= mysqli_fetch_assoc($sql_sign); // Fetch the result as an associative array

                                // Build the path to the signature image
                                $img_sign = "../signatures/" . $row_sign['signature_name'];
                              ?>

                              <!-- Message alert -->
                              <?php echo $msg_img_profile; ?> 

                              Upload signature: 
                              <form action="#" method="post" enctype="multipart/form-data">
                                <input type="file" id="signimg" class="form-control" name="signimg" required>
                                <button type="submit" name="upload-signature" style="margin-top: 10px; margin-bottom: 20px; font-size: 12px;" class="btn btn-primary">Upload Signature</button>
                                <br><br>

                                Your Signature:
                                <br>
                                <div class="form-group mb-3" style="margin-bottom: 0rem !important;">
                                  <img src="<?php echo $img_sign ?>" alt="" width="300px" length="300px">
                                  
                                </div>
                                <br>

                                <div class="form-group mb-3" style="margin-bottom: 0rem !important;">
                                  (<?php echo $row2['firstname_f1']?> <?php echo $row2['lastname_f1']?>)
                                </div>

                                <div class="form-group mb-3" style="margin-bottom: 0rem !important;">
                                  <label for="ic_no_u"><b>IC Number:</b> </label>
                                  <?php echo $row2['ic_passport_f1']?>
                              
                                </div>

                                <div class="form-group mb-3" style="margin-bottom: 0rem !important;">
                                  <label for="date_u"><b>Date:</b> </label>
                                  <?php echo $today; ?>
                                </div>
                              </form>

                            </div>
                            <br>
                        
                            <a href="asset_sign_off_form.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Previous</a>
                            <a href='submited_form.php?user=<?php echo $_GET['user']; ?>' class="btn btn-secondary btn_reg_new">Next</a>
                          </div>
                        </div>
                        <?php
                      }
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/chart.js/chart.min.js"></script>
    <script src="assets/vendor/echarts/echarts.min.js"></script>
    <script src="assets/vendor/quill/quill.min.js"></script>
    <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/sweetalert.min.js"></script>

    <!-- success update -->
    <?php
      if(isset($_SESSION['status']) && $_SESSION['status'] !='')
      {
    ?>
      <script>
        swal({
        text: "<?php echo $_SESSION['status']; ?>",
        icon: "<?php echo $_SESSION['status_code']; ?>",
        button: "OK",
      
        });
      </script>
    <?php unset($_SESSION['status']);
      }
    ?>

    <!-- <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha256-pasqAKBDmFT4eHoN2ndd6lN370kFiGUFyTiUHWhU7k8=" crossorigin="anonymous"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script> -->
    <!-- signature by touch screen & mouse only -->
    <!-- Include Hammer.js library in your HTML -->
    <script src="../assets/js/hammer/hammer.min.js"></script>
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
                  url: "asset_sign_off_agreement.php", // Replace with the actual path to your PHP script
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


    <script>
      $(document.ready(function (e) {
          $("input#autosave").click(function (e) {
              $("#form").submit();
          });
      })
      );
    </script>

    <!-- close button after upload signature and reload page -->
    <script>
        $(document).ready(function () {
            $('form[name="close_button_clicked"]').submit(function (e) {
                e.preventDefault(); // Prevent the form submission
                location.reload(); // Refresh the page
            });
        });
    </script>

  </body>

</html>

