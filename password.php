<?php
// 1. Session & Header Include
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('header.php');
include('sidebar.php');

// 2. Database Connection
require_once "database/db.php";

// 3. Security Check
if(!isset($_SESSION['id'])){
    header("location: login_nosaml");
    exit;
}

$id = $_SESSION['id'];

// 4. Fetch User & Email Settings
$user_res = mysqli_query($link, "SELECT email, companyidd FROM user WHERE id='$id'");
$user_data = mysqli_fetch_assoc($user_res);
$email = $user_data["email"];
$companyidd = $user_data['companyidd'];

$smtp_res = mysqli_query($link, "SELECT * FROM email_setting WHERE email_id='1'");
$smtp = mysqli_fetch_assoc($smtp_res);

// 5. PHPMailer Setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// 6. Processing Password Update
if(isset($_POST['update-password'])){
    $password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $current_plaintext = $_POST['current_password'];
    
    // Validation
    if($password !== $confirm_password){
        $_SESSION['status'] = "Passwords do not match!";
        $_SESSION['status_code'] = "error";
    } else {
        // Verify Current Password
        $check_pwd = mysqli_query($link, "SELECT password FROM user WHERE email='$email'");
        $row_pwd = mysqli_fetch_assoc($check_pwd);
        
        if (password_verify($current_plaintext, $row_pwd['password'])) {
            $new_hashed = password_hash($password, PASSWORD_DEFAULT);
            $token = md5(rand());

            $update = mysqli_query($link, "UPDATE user SET password = '$new_hashed', verify_token='$token' WHERE email = '$email'");

            if($update){
                // Send Email Notification
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = $smtp['smtp_server'];
                    $mail->SMTPAuth   = true;
                    $mail->Username   = $smtp['smtp_username'];
                    $mail->Password   = $smtp['smtp_password'];
                    $mail->SMTPSecure = $smtp['smtp_secure'];
                    $mail->Port       = $smtp['port'];

                    $mail->setFrom($smtp['smtp_username'], 'Security Alert');
                    $mail->addAddress($email);
                    $mail->isHTML(true);
                    $mail->Subject = "Password Changed Successfully";
                    
                    // Compact Email Body
                    $mail->Body = "<h3>Security Notification</h3>
                                   <p>Your account password was recently changed. If this was not you, please contact support immediately.</p>";

                    $mail->send();
                } catch (Exception $e) {
                    // Silently fail or log mail error
                }

                $_SESSION['status'] = "Password updated successfully!";
                $_SESSION['status_code'] = "success";
            }
        } else {
            $_SESSION['status'] = "Incorrect current password!";
            $_SESSION['status_code'] = "error";
        }
    }
}
?>

<!-- Custom UI Styles -->
<style>
    .password-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .input-group-text { cursor: pointer; background: #f8f9fa; border-left: none; }
    .form-control { border-right: none; }
    .strength-meter { height: 5px; background-color: #eee; margin-top: 8px; border-radius: 10px; overflow: hidden; }
    .strength-meter div { height: 100%; width: 0; transition: all 0.3s ease; }
    .weak { background-color: #ff4d4d; width: 33% !important; }
    .medium { background-color: #ffd11a; width: 66% !important; }
    .strong { background-color: #00ce00; width: 100% !important; }
</style>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><i class="bi bi-shield-lock"></i> Security Settings</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index">Home</a></li>
                <li class="breadcrumb-item active">Change Password</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card password-card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                                <i class="bi bi-shield-lock text-primary fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Update Password</h5>
                            <p class="text-muted small">Enter your current password to authorize changes.</p>
                        </div>

                        <form action="" method="post">
                            <!-- Current Password -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Current Password</label>
                                <div class="input-group">
                                    <input name="current_password" type="password" class="form-control" id="currPwd" required>
                                    <span class="input-group-text" onclick="toggle('currPwd')"><i class="bi bi-eye" id="currPwdIcon"></i></span>
                                </div>
                            </div>

                            <hr class="my-4 opacity-25">

                            <!-- New Password -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">New Password</label>
                                <div class="input-group">
                                    <input name="new_password" type="password" class="form-control" id="newPwd" onkeyup="checkStrength(this.value)" required>
                                    <span class="input-group-text" onclick="toggle('newPwd')"><i class="bi bi-eye" id="newPwdIcon"></i></span>
                                </div>
                                <div class="strength-meter"><div id="meter-bar"></div></div>
                                <div id="strength-label" class="x-small mt-1 text-muted" style="font-size: 0.75rem;">At least 8 characters.</div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Confirm New Password</label>
                                <div class="input-group">
                                    <input name="confirm_password" type="password" class="form-control" id="confPwd" required>
                                    <span class="input-group-text" onclick="toggle('confPwd')"><i class="bi bi-eye" id="confPwdIcon"></i></span>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="update-password" class="btn btn-primary py-2 fw-bold shadow-sm">
                                    Save New Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function toggle(id) {
    const input = document.getElementById(id);
    const icon = document.getElementById(id + 'Icon');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = "password";
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

function checkStrength(val) {
    let bar = document.getElementById('meter-bar');
    let label = document.getElementById('strength-label');
    if (val.length === 0) { bar.className = ''; label.innerText = 'At least 8 characters.'; return; }
    if (val.length < 8) {
        bar.className = 'weak';
        label.innerHTML = '<span class="text-danger">Weak</span>';
    } else if (val.match(/[A-Z]/) && val.match(/[0-9]/)) {
        bar.className = 'strong';
        label.innerHTML = '<span class="text-success">Strong</span>';
    } else {
        bar.className = 'medium';
        label.innerHTML = '<span class="text-warning">Medium</span>';
    }
}
</script>

<?php include('footer.php'); ?>