<?php
include('header.php');
include('sidebar.php');

// Redirect if not logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

require_once "database/db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// --- HANDLE SAVING CHANGES ---
if (isset($_POST['edit_email'])) {
    $stmt = $link->prepare("UPDATE email_setting SET smtp_server=?, smtp_username=?, smtp_password=?, smtp_secure=?, port=?, statusemailset='0' WHERE email_id='1'");
    $stmt->bind_param("sssss", $_POST['smtp_server'], $_POST['smtp_username'], $_POST['smtp_password'], $_POST['smtp_secure'], $_POST['port']);
    
    if ($stmt->execute()) {
        $_SESSION['status'] = "Settings updated. Please test connection.";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Update failed.";
        $_SESSION['status_code'] = "error";
    }
    $stmt->close();
}

// --- HANDLE TEST CONNECTION ---
if (isset($_POST['verify_email'])) {
    // Fetch latest data to ensure we test current inputs
    $email = $_POST['smtp_username'];
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $_POST['smtp_server'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $_POST['smtp_username'];
        $mail->Password   = $_POST['smtp_password'];
        $mail->SMTPSecure = $_POST['smtp_secure'];
        $mail->Port       = $_POST['port'];
        $mail->Timeout    = 10; // Don't let the user wait forever

        $mail->setFrom($_POST['smtp_username'], 'System Mailer');
        $mail->addAddress($_POST['smtp_username']);
        $mail->isHTML(true);
        $mail->Subject = "SMTP Connection Test";
        $mail->Body    = "<h1>Test Successful</h1><p>Your SMTP settings are working correctly.</p>";

        $mail->send();

        // Update database status to Active
        $link->query("UPDATE email_setting SET statusemailset='1' WHERE email_id='1'");
        $_SESSION['status'] = "Connection Successful! Email sent.";
        $_SESSION['status_code'] = "success";
    } catch (Exception $e) {
        $link->query("UPDATE email_setting SET statusemailset='0' WHERE email_id='1'");
        $_SESSION['status'] = "Connection Failed: " . $mail->ErrorInfo;
        $_SESSION['status_code'] = "error";
    }
}

// Fetch current settings for the form
$result = $link->query("SELECT * FROM email_setting WHERE email_id='1'");
$row = $result->fetch_assoc();
?>

  <main id="main" class="main">
    <!-- Start Page Title -->
    <div class="pagetitle">
        <h1><i class="bi bi-envelope-at"></i> Email Configuration</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">System Settings</li>
                <li class="breadcrumb-item active">Email Settings</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title m-0 text-primary">SMTP Server Settings</h5>
                        <small class="text-muted">Configure how the system sends automated notifications and alerts.</small>
                    </div>
                    
                    <div class="card-body pt-4">
                        <form action="" method="post" class="needs-validation">
                            
                            <!-- Status Indicator Section -->
                            <div class="row mb-4">
                                <label class="col-md-3 col-form-label fw-bold">Connection Status</label>
                                <div class="col-md-8">
                                    <?php if($row['statusemailset'] == "1"): ?>
                                        <div class="p-2 border-start border-success border-4 bg-light">
                                            <span class="text-success fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Verified & Active
                                            </span>
                                            <div class="small text-muted">System is currently sending emails.</div>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-2 border-start border-danger border-4 bg-light">
                                            <span class="text-danger fw-bold">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Not Configured
                                            </span>
                                            <div class="small text-muted">System email functionality is disabled.</div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <hr class="my-4 opacity-25">

                            <!-- SMTP Host -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">SMTP Host</label>
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-server"></i></span>
                                        <input name="smtp_server" type="text" class="form-control" 
                                               placeholder="smtp.gmail.com" 
                                               value="<?= htmlspecialchars($row['smtp_server']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <!-- SMTP Username -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Username (Email)</label>
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                                        <input name="smtp_username" type="email" class="form-control" 
                                               placeholder="sender@example.com"
                                               value="<?= htmlspecialchars($row['smtp_username']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <!-- SMTP Password -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Password</label>
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                                        <input name="smtp_password" type="password" class="form-control" 
                                               value="<?= htmlspecialchars($row['smtp_password']); ?>" required>
                                    </div>
                                    <div class="form-text mt-2 text-info">
                                        <i class="bi bi-info-circle me-1"></i> 
                                        Pro Tip: Use an <strong>App Password</strong> if using 2FA on Gmail or Outlook.
                                    </div>
                                </div>
                            </div>

                            <!-- Security and Port -->
                            <div class="row mb-4">
                                <label class="col-md-3 col-form-label fw-bold">Encryption & Port</label>
                                <div class="col-md-4">
                                    <select class="form-select" name="smtp_secure">
                                        <option value="tls" <?= $row['smtp_secure'] == 'tls' ? 'selected' : '' ?>>TLS (Standard)</option>
                                        <option value="ssl" <?= $row['smtp_secure'] == 'ssl' ? 'selected' : '' ?>>SSL (Legacy)</option>
                                        <option value="starttls" <?= $row['smtp_secure'] == 'starttls' ? 'selected' : '' ?>>STARTTLS</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">Port</span>
                                        <input name="port" type="number" class="form-control" 
                                               placeholder="587" 
                                               value="<?= htmlspecialchars($row['port']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 opacity-25">

                            <!-- Action Buttons -->
                            <div class="row">
                                <div class="col-md-8 offset-md-3 d-flex gap-2">
                                    <button type="submit" name="edit_email" class="btn btn-primary px-4">
                                        <i class="bi bi-check-lg me-1"></i> Save Configuration
                                    </button> 
                                    
                                    <button type="submit" name="verify_email" class="btn btn-outline-secondary px-4">
                                        <i class="bi bi-send-check me-1"></i> Test Connection
                                    </button> 
                                </div>
                            </div>
              
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
  // Including the footer to display footer content
  include('footer.php');
?>
