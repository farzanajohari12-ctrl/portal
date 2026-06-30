<?php
  // Include header, sidebar, database connection file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // Include PHPMailer library files
  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\OAuth;

  // Include PHPMailer library files
  require 'PHPMailer/src/Exception.php';
  require 'PHPMailer/src/PHPMailer.php';
  require 'PHPMailer/src/SMTP.php';
  require 'PHPMailer/src/OAuth.php';

  // Initialize PHPMailer
  $mail = new PHPMailer(true);

  // Email setting
  $select_smtp_email = "SELECT * FROM email_setting WHERE email_id='1'";
  $sql1 = mysqli_query($link, $select_smtp_email);
  $row = mysqli_fetch_assoc($sql1);

  $smtp_server = $row['smtp_server'];
  $smtp_username = $row['smtp_username'];
  $smtp_password = $row['smtp_password'];
  $smtp_secure = $row['smtp_secure'];
  $port = $row['port'];

  // Update status comment
  if(isset($_POST['update_status_comment'])){
    $id = $_GET['id'];
    $useriddd = $_POST['useriddd'];
    $c_username = $_POST['c_username'];
    $c_status = $_POST['c_status'];
    $c_comment = $_POST['c_comment'];
    $today = date("d/m/Y");
  
    if(!empty($c_status)){
      $query_run = mysqli_query($link, "UPDATE `comment` SET `c_comment` = '$c_comment', `c_status` = '$c_status', `send_email` = '0' WHERE `uc_id` = '$useriddd'") or die(mysqli_error());

      if($query_run){
        if($c_status == "Approval"){
          // Get all the submitted data from the form
          $query_runuser = mysqli_query($link, "UPDATE `user` SET `username` = '$c_username', `status` = '1', `date_approved` = '$today', `user_status` = 'Active' WHERE `form_userid` = '$id'") or die(mysqli_error());

          $query_nty = mysqli_query($link, "UPDATE `notification` SET `title` = '1', `status` = '1' WHERE `user_id_form` = '$id'") or die(mysqli_error());

        }else if($c_status == "Rejected"){
          // Get all the submitted data from the form
          $query_runuser = mysqli_query($link, "UPDATE `user` SET `username` = '$c_username', `status` = '0', `date_approved` = NULL, `user_status` = 'Inactive' WHERE `form_userid` = '$id'") or die(mysqli_error());

          $query_nty = mysqli_query($link, "UPDATE `notification` SET `title` = '0', `status` = '1' WHERE `user_id_form` = '$id'") or die(mysqli_error());

        }else if($c_status == "Awaiting Approval"){
          $query_runuser = mysqli_query($link, "UPDATE `user` SET `username` = '$c_username', `status` = '2', `date_approved` = NULL, `user_status` = NULL WHERE `form_userid` = '$id'") or die(mysqli_error());

          $query_nty = mysqli_query($link, "UPDATE `notification` SET `title` = '2', `status` = '0' WHERE `user_id_form` = '$id'") or die(mysqli_error());

        }

        // Insert tbl resignation letter
        $select = "SELECT * FROM `resignation_letter` WHERE `useridform_rl` = '$id'";
        $sql = mysqli_query($link, $select);

        if (mysqli_num_rows($sql) > 0) {
          $query_runrs = mysqli_query($link, "UPDATE `resignation_letter` SET `useridform_rl` = '$id', `permission_resign` = '1' WHERE `useridform_rl` = '$id'") or die(mysqli_error());
          echo "Data updated successfully.";
        } else {
          $query = "INSERT INTO `resignation_letter` (`useridform_rl`, `permission_resign`) VALUES (?, ?)";
          $stmt = mysqli_prepare($link, $query);

          $permissionValue = 1;

          mysqli_stmt_bind_param($stmt, "si", $id, $permissionValue); // Assuming useridform_rl is a string and permission_resign is an integer

          if (mysqli_stmt_execute($stmt)) {
            echo "Data inserted successfully.";
          } else {
            echo "Error inserting data: " . mysqli_error($link);
          }
        }

        // Insert tbl asset return form
        $selectrf = "SELECT * FROM `form_return_asset` WHERE `form_return_asset_userid` = '$id'";
        $sqlrf = mysqli_query($link, $selectrf);

        if (mysqli_num_rows($sqlrf) > 0) {
          $query_runrf = mysqli_query($link, "UPDATE `form_return_asset` SET `form_return_asset_userid` = '$id', `permission_return_asset` = '1' WHERE `form_return_asset_userid` = '$id'") or die(mysqli_error());
          echo "Data updated successfully.";
        } else {
          $queryrf = "INSERT INTO `form_return_asset` (`form_return_asset_userid`, `permission_return_asset`) VALUES (?, ?)";
          $stmtrf = mysqli_prepare($link, $queryrf);

          $permissionValuerf = 1;

          mysqli_stmt_bind_param($stmtrf, "si", $id, $permissionValuerf); // Assuming useridform_rl is a string and permission_resign is an integer

          if (mysqli_stmt_execute($stmtrf)) {
            echo "Data inserted successfully.";
          } else {
            echo "Error inserting data: " . mysqli_error($link);
          }
        }
        $_SESSION['status'] = "Data Saved Successfully!";
        $_SESSION['status_code'] = "success";
        header( "Location: status.php?id={$id}" );

      }else{
        $_SESSION['status'] = "Data Failed!";
        $_SESSION['status_code'] = "error";
        header( "Location: status.php?id={$id}" );
      }
    }
  }

  // send email
  // change status/approved
  if(isset($_POST['send_email_status'])){

    $useriddd = $_POST['useriddd'];
    $email = $_POST['email'];
    $c_username = $_POST['c_username'];
    $statusss = $_POST['statusss'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $c_comment = $_POST['c_comment'];
    $verify_token = $_POST['verify_token'];
    $companyidd = $_POST['companyidd'];

    $checkemail= "SELECT * FROM comment WHERE uc_id='$useriddd' AND send_email = '1'";
    $sql_email = mysqli_query($link, $checkemail);
    $row_email = mysqli_fetch_assoc($sql_email);

    if($row_email > 0){  
      $_SESSION['status'] = "An email has already been sent.";
      $_SESSION['status_code'] = "error";
      header( "Location: status.php?id={$id}" );

    }else{

      $query_run = mysqli_query($link, "UPDATE `comment` SET `send_email` = '1' WHERE `uc_id` = '$useriddd'") or die(mysqli_error());

      if($query_run){

        if($statusss == "Approval" && $companyidd == "2"){

          try {
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = $smtp_username;                 // SMTP username
            $mail->Password = $smtp_password;                           // SMTP password
            $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = $port;                                    // TCP port to connect to

            //Recipients
            $mail->setFrom($smtp_username, $smtp_username);
            $mail->addAddress($email);
            // $mail->addReplyTo($email, $name);

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject =  "APPROVED";
            $mail->Body    = '<!DOCTYPE html>
              <html lang="en">
                <head>
                  <title></title>
                  <meta charset="utf-8">
                  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                </head>
                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                  
                    <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                    <br><br>
                    Dear '.$name.' '.$lastname.', <br><br>
                    Your user registration portal has been approved.

                    <br><br>
                    Username: '.$c_username.'<br>
                    Password: F$b1l$b@123
                    <br><br>

                    You can reset your password by clicking the link below:
                    <br>
                    <a href="https://selfcareportal.intralogyc.com/identity/person/passwordReminder.htm"> Reset your password </a>
                    <br><br>
                    
                    Thank you for reaching us.
                  
                  </div>

                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">

                    INTRA LOGYC SDN BHD
                  
                  </div>
              
                </body>
              </html>';

            $mail->send();
    
          } catch (Exception $e) {
          ?>
            <?php echo $mail->ErrorInfo; ?>
            <?php
          }

          $_SESSION['status'] = "Email send Successfully !";
          $_SESSION['status_code'] = "success";
          header( "Location: status.php?id={$id}" );

        }else if($statusss == "Approval" && $companyidd == "1"){

          try {
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = $smtp_username;                 // SMTP username
            $mail->Password = $smtp_password;                           // SMTP password
            $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = $port;                                    // TCP port to connect to

            //Recipients
            $mail->setFrom($smtp_username, $smtp_username);
            $mail->addAddress($email);
            // $mail->addReplyTo($email, $name);

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject =  "APPROVED";
            $mail->Body    = '<!DOCTYPE html>
              <html lang="en">
                <head>
                  <title></title>
                  <meta charset="utf-8">
                  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                </head>
                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                  
                      <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                      <br><br>
                      Dear '.$name.' '.$lastname.', <br><br>
                      Your user registration portal has been approved.

                      <br><br>
                      Username: '.$c_username.'<br>
                      Password: F$b1l$b@123
                      <br><br>
                      You can reset your password by clicking the link below:
                        <br>
                        <a href="https://selfcareportal.intralogyc.com/identity/person/passwordReminder.htm"> Reset your password </a>
                        <br><br>
                      
                    
                      Thank you for reaching us.
                  
                  </div>
                    
                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">

                    FRONIX SDN BHD
        
                  </div>
                
                </body>
              </html>';

            $mail->send();
    
          } catch (Exception $e) {
          ?>
            <?php echo $mail->ErrorInfo; ?>
            <?php
          }

          $_SESSION['status'] = "Email send Successfully !";
          $_SESSION['status_code'] = "success";
          header( "Location: status.php?id={$id}" );


        }else if($statusss == "Rejected" && $companyidd == "2"){

          try {
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = $smtp_username;                 // SMTP username
            $mail->Password = $smtp_password;                           // SMTP password
            $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = $port;                                    // TCP port to connect to

            //Recipients
            $mail->setFrom($smtp_username, $smtp_username);
            $mail->addAddress($email);
            // $mail->addReplyTo($email, $name);

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject =  "REJECTED";
            $mail->Body    = '<!DOCTYPE html>
              <html lang="en">
                <head>
                  <title></title>
                  <meta charset="utf-8">
                  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                </head>
                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                  
                    <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                    <br><br>

                    Dear '.$name.' '.$lastname.', <br><br>
                    Sorry, Your request for the User Registration Portal has been rejected.

                    <br><br>
                    Reason: '.$c_comment.'
                    <br><br>
                    Thank you for reaching us.

              
                  </div>
                  <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:5px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">

                    INTRA LOGYC SDN BHD
          
                  
                  </div>
              
                </body>
              </html>';

            $mail->send();
    
          } catch (Exception $e) {
          ?>
            <?php echo $mail->ErrorInfo; ?>
            <?php
          }

          $_SESSION['status'] = "Email send Successfully !";
          $_SESSION['status_code'] = "success";
          header( "Location: status.php?id={$id}" );

        }else if($statusss == "Rejected" && $companyidd == "1"){

          try {
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = $smtp_username;                 // SMTP username
            $mail->Password = $smtp_password;                           // SMTP password
            $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = $port;                                    // TCP port to connect to

            //Recipients
            $mail->setFrom($smtp_username, $smtp_username);
            $mail->addAddress($email);
            // $mail->addReplyTo($email, $name);

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject =  "REJECTED";
            $mail->Body    = '<!DOCTYPE html>
              <html lang="en">
                  <head>
                  <title></title>
                  <meta charset="utf-8">
                  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                  </head>
                  <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                      <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                      
                      <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                      <br><br>

                      Dear '.$name.' '.$lastname.', <br><br>
                      Sorry, Your request for the User Registration Portal has been rejected.

                      <br><br>
                      Reason: '.$c_comment.'
                      <br><br>
                      Thank you for reaching us.

                  
                      </div>
                      <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:5px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
  
                      FRONIX SDN BHD
              
                      
                      </div>
                  
                  </body>
              </html>';

            $mail->send();
    
          } catch (Exception $e) {
          ?>
            <?php echo $mail->ErrorInfo; ?>
            <?php
          }

          $_SESSION['status'] = "Email send Successfully !";
          $_SESSION['status_code'] = "success";
          header( "Location: status.php?id={$id}" );

        }else{
          $_SESSION['status'] = "Failed Send Email. Please update user account status !";
          $_SESSION['status_code'] = "error";
          header( "Location: status.php?id={$id}" );
        }

      }else{
        $_SESSION['status'] = "Data Failed!";
        $_SESSION['status_code'] = "error";
        header( "Location: status.php?id={$id}" );

      }


    }

  }
   
?>
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Awaiting Approval</h1>
      <nav>
        <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="awaiting-approval.php">Awaiting Approval</a></li>
          <li class="breadcrumb-item active">Status</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <a class="close" href="awaiting-approval.php"></a><br>
              <br>

              <!-- General Form Elements -->
              <form method="post" action="#">

                <?php
                  // Get user ID from the URL parameter
                  $user = $_GET['id'];

                  // Query to retrieve user information and associated comments
                  $query_run2 = " SELECT * FROM user JOIN comment ON user.form_userid=comment.uc_id WHERE form_userid='$user'";
                  $resultss2 = mysqli_query($link, $query_run2);

                  // Fetch the result as an associative array
                  $rowu = mysqli_fetch_assoc($resultss2);
                ?>

                <input type="hidden" name="userid" value="<?php echo $user; ?>" id="userid" class="form-control">
                <input type="hidden" name="statusss" value="<?php echo $rowu['c_status']?>" id="statusss" class="form-control">
                <input type="hidden" name="useriddd" value="<?php echo $rowu['uc_id'] ?>" id="useriddd" class="form-control">
                <input type="hidden" name="verify_token" value="<?php echo $rowu['verify_token'] ?>" id="verify_token" class="form-control">
                <input type="hidden" name="email" value="<?php echo $rowu['email']?>" id="email" class="form-control">
                <input type="hidden" name="name" value="<?php echo $rowu['name']?>" id="name" class="form-control">
                <input type="hidden" name="lastname" value="<?php echo $rowu['lastname']?>" id="lastname" class="form-control">
                <input type="hidden" name="companyidd" value="<?php echo $rowu['companyidd']?>" id="companyidd" class="form-control">
                
                <div class="row mb-3">
                  <label for="username" class="col-sm-2 col-form-label">Username<span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" name="c_username" value="<?php echo $rowu['username'] ?>" id="c_username" class="form-control checking_username" required>
                    <small class="error_username" style="color: red;"></small>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="Status" class="col-sm-2 col-form-label">Status<span class="required">*</span></label>
                  <div class="col-sm-10">
                    <select required name="c_status" style="width: 100%" id="c_status" class="form-control">
                      <?php 
                        if($rowu['c_status'] == "Awaiting Approval"){
                        ?>
                          <option selected value="<?php echo $rowu['c_status'] ?>">Awaiting Approval</option>
                          <option value="Approval">Approved</option>
                          <option value="Rejected">Rejected</option>
                        <?php
                        }else if($rowu['c_status'] == "Approval"){
                        ?>
                          <option selected value="<?php echo $rowu['status'] ?>">Approved</option>
                          <option value="Rejected">Rejected</option>
                        <?php
                        }else if($rowu['c_status'] == "Rejected"){
                        ?>
                          <option selected value="<?php echo $rowu['c_status'] ?>">Rejected</option>
                          <option value="Approval">Approved</option>
                        <?php
                        }else{
                          ?>
                            <option selected disabled value="">Select one..</option>
                            <option value="Awaiting Approval">Awaiting Approval</option>
                            <option value="Approval">Approved</option>
                            <option value="Rejected">Rejected</option>
                          <?php
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="row mb-3" id="com">
                  <label for="comment" class="col-sm-2 col-form-label">Comment</label>
                  <div class="col-sm-10">
                    <input type="text" name="c_comment" value="<?php echo $rowu['c_comment'] ?>" id="c_comment" class="form-control">
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="update_status_comment">Save Changes </button>
                    <button type="submit" class="btn btn-secondary" name="send_email_status"><i class="bi bi-send"></i> Send Email </button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div> 
      </div>
    </section>

  </main><!-- End #main -->

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"
    integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

  <!-- checking username -->
  <script>
    $(document).ready(function () {
      $('.checking_username').keyup(function (e) {
        // alert("works");

        var username = $('.checking_username').val();
        // var key = (key == 8 || key == 32 || (key >= 48 && key <= 57) || (key >= 64 && key < 91) || (key > 96 && key < 123)  );


        // alert(email);
        $.ajax({
          type: "POST",
          url: "process.php",
          data: {
              "check_submit_btn": 1,
              "username_id": username,
              // "return" : key,
          },
          success: function (response){
              // alert(response);
              $('.error_username').text(response);
          }
        })
      });
    });
  </script>

<?php
  // Include footer file
  include('footer.php');
?>

