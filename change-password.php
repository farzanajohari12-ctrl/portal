<?php
    // Including the database connection files
    require_once 'database/db.php';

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

    // Email Setting
    $select_smtp_email = "SELECT * FROM email_setting WHERE email_id='1'";
    $sql1 = mysqli_query($link, $select_smtp_email);
    $row = mysqli_fetch_assoc($sql1);

    $smtp_server = $row['smtp_server'];
    $smtp_username = $row['smtp_username'];
    $smtp_password = $row['smtp_password'];
    $smtp_secure = $row['smtp_secure'];
    $port = $row['port'];

    // Define variables and initialize with empty values
    $new_password = $confirm_password = "";
    $new_password_err = $confirm_password_err = "";
    $msg_success = "";
    $msg="";

    // Check if the form for updating the password is submitted
    if(isset($_POST['update-password'])){

        // Retrieve input data from the form
        $verifytoken = $_POST['verify_token'];
        $password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Hash the new password
        $new_password = password_hash($password, PASSWORD_DEFAULT);

        // Generate a new token for the user
        $token=md5(rand());

        // Fetch the email associated with the provided verification token
        $temail ="SELECT * FROM user WHERE verify_token='$verifytoken'";
        $sqlemail = mysqli_query($link, $temail);
        $rowe = mysqli_fetch_assoc($sqlemail);
        $email = $rowe['email'];

        // Check if the verification token is valid
        $check_token = "SELECT verify_token FROM user WHERE verify_token='$verifytoken' LIMIT 1";
        $check_token_run = mysqli_query($link, $check_token);

        if(mysqli_num_rows($check_token_run) > 0){
            // Check if the entered passwords match
            if($password == $confirm_password){
                // Update the user's password and verification token in the database
                $update_pass = "UPDATE user SET password='$new_password', verify_token='$token' WHERE verify_token='$verifytoken' LIMIT 1";
                $update_pass_run = mysqli_query($link, $update_pass);

                if($update_pass_run){
                    // Send an email to notify the user about the password change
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
                    
                        // Send the email
                        $mail->send();
                
                    } catch (Exception $e) {
                        // Handle email sending errors
                        ?>
                        <?php echo $mail->ErrorInfo; ?>
                        <?php
                    }
                    
                    // Display success message if password is successfully changed
                    $msg = "<div style='color: #28a745' class='alert alert-success alert-dismissible fade show' role='alert'> Your password successfully change.</div>";
                }else{
                    // Display error message if password change fails
                    $msg = "<div style='color: #dc3545' class='alert alert-danger alert-dismissible fade show' role='alert'> Failed change password !</div>";
                }
            }else{
                // Display error message if entered passwords do not match
                $msg = "<div style='color: #dc3545' class='alert alert-danger'>Please enter same password !</div>";
            }
            
        }else{
            // Display error message for invalid verification token
            $msg = "<div style='color: #dc3545' class='alert alert-danger'>Invalid token. Please make another request reset password !</div>";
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
            <!-- Header section with an image -->
            <div class="header" style="overflow: hidden; !important">
                <div>
                    <img width="185" src="assets/img/logo.png" alt="#" />
                </div>
            </div>
            <br>
            <!-- Login form section -->
            <div class="login">
                <form action="" method="post">
                    <!-- Display any message (e.g., error message) -->
                    <?php echo $msg; ?>
                    
                    <br>
                    <!-- Input field for a hidden token, likely for security purposes -->
                    <input type="hidden" id="verify_token" name="verify_token" value="<?php echo $_GET['token'] ?>">

                    <!-- Password input field for the new password -->
                    <input type="password" placeholder="new password" name="new_password" id="new_password" required><br>

                    <!-- Password input field to confirm the new password -->
                    <input type="password" placeholder="confirm password" name="confirm_password" id="confirm_password" required><br>
                
                    <!-- Submit button to update the password -->
                    <input type="submit" name="update-password" id="update-password" value="Update password">
                </form>

                <br>
                <!-- Link to go back to the login page -->
                <p><span><a href="login.php">Go to login !</a></span></p>
            </div>
        </div>
    </body>
</html>