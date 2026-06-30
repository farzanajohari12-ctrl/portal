<?php
  // Initialize the session
  session_start();
  
  // Include database connection file
  require_once "database/db.php";

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\OAuth;

  // Include PHPMailer library files
  require 'PHPMailer/src/Exception.php';
  require 'PHPMailer/src/PHPMailer.php';
  require 'PHPMailer/src/SMTP.php';
  require 'PHPMailer/src/OAuth.php';

  $mail = new PHPMailer(true);

  $successLogin = "";

  // Email setiing
  $select_smtp_email = "SELECT * FROM email_setting WHERE email_id='1'";
  $sql1 = mysqli_query($link, $select_smtp_email);
  $row = mysqli_fetch_assoc($sql1);

  $smtp_server = $row['smtp_server'];
  $smtp_username = $row['smtp_username'];
  $smtp_password = $row['smtp_password'];
  $smtp_secure = $row['smtp_secure'];
  $port = $row['port'];

  // Reset password
  if(isset($_POST['submit'])){

    $email = $_POST['email'];

    // Check if the email exists in the database
    $select_username ="SELECT * FROM user WHERE email='$email'";
    $sql1 = mysqli_query($link, $select_username);
    $row1 = mysqli_fetch_assoc($sql1);

    // Generate a verification token using md5 and rand functions
    $token=md5(rand());

    // Verify if the email exists in the database
    $verifyRef = $link->query("SELECT * FROM user WHERE email='$email' LIMIT 1");

    // If the email does not exist, display an error message
    if($verifyRef->num_rows != "1"){
      $successLogin = "<div class='alert alert-danger'>Invalid email.</div>";
    }else{
      // If the email exists, update the user's verify_token in the database
      $updateToken="UPDATE user SET verify_token='$token' WHERE email='$email' LIMIT 1";
      $update_run=mysqli_query($link, $updateToken);

      if($update_run){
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
            $mail->setFrom($smtp_username,$smtp_username);
            $mail->addAddress($email);
            // $mail->addReplyTo($email, $name);

            //Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject =  "Reset Password";
        $mail->Body    = '<!DOCTYPE html>
          <html lang="en">
            <head>
              <title></title>
              <meta charset="utf-8">
              <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
            </head>
            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
              <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
              
                <img src="'.$domainURL.'img/company/logo.png" style="width:180px !important;height:180px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                <br>
                <br>

                You are receiving this email because we received a password reset request for your account.  If you did not make this request, you can safely ignore this message.
                <br><br>
                You may click the button below to reset your new password.
                <br>
                
                <a href="'.$domainURL.'change-password.php?token='.$token.'"> Reset your password </a>
                <br><br>
                Thank You for receiving us.

              
              </div>
              <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">

                Fronix Sdn Bhd | Intra Logyc Sdn Bhd
              
              </div>
          
            </body>
          </html>';

          $mail->send();
    
        } catch (Exception $e) {
          ?>
          <?php echo $mail->ErrorInfo; ?>
          <?php
        }

        $successLogin = "<div style='color: #003263;' class='alert alert-success'>We e-mailed you a password reset link</div>";
      }

    }
  }


?>

<html>
  <head>
    <title>Reset Password</title>
    <!-- site icon -->
    <link rel="icon" href="assets/img/logo.png" type="image/png" />
    <link rel="stylesheet" href="assets/css/login.css" />
  </head>

  <body style="overflow: hidden; !important">
    <div class="body" style="background-image: url('assets/img/3274387.jpg'); !important"></div>
      <div class="grad"></div>
      <div class="header" style="overflow: hidden; !important">
        <div>
          <img width="185" src="assets/img/logo.png" alt="#" />
        </div>
      </div>
      <br>
      <div class="login">
        <form method="post" action="" class="row g-3 needs-validation">
          <?php echo $successLogin; ?>
          <br>
          <input type="email" placeholder="email" name="email" required><br>
          <br>
          <input type="submit" name="submit" id="submit" value="Send Message">
          <p>
            <span>Back to <a href="login_nosaml.php"> Login !</a></span>
          </p>
        </form>
      </div>
    </div>
  </body>
</html>