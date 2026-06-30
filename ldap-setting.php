<?php
  include('header.php');
  include('sidebar.php');
  require_once "database/db.php";

  // Auth Check
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login_nosaml");
    exit;
  }

  // Handle Form Submission
  if(isset($_POST['edit'])){
    $settings = [
      'LDAP_SERVER'   => $_POST['server'],
      'LDAP_USERNAME' => $_POST['username'],
      'LDAP_PASSWORD' => $_POST['password'],
      'LDAP_BASEDN'   => $_POST['basedn']
    ];

    $error = false;
    // Prepare the statement once for better performance
    $stmt = mysqli_prepare($link, "UPDATE ldap_setting SET setting_value=? WHERE setting_name=?");
    
    foreach($settings as $name => $value) {
      mysqli_stmt_bind_param($stmt, "ss", $value, $name);
      if(!mysqli_stmt_execute($stmt)) {
        $error = true;
      }
    }

    if(!$error){
      $_SESSION['status'] = "Configuration updated successfully!";
      $_SESSION['status_code'] = "success";
    } else {
      $_SESSION['status'] = "Error updating settings.";
      $_SESSION['status_code'] = "error";
    }
    // Refresh to show updated data and status
    echo "<script>window.location.href='ldap-setting';</script>";
    exit;
  }

  // Fetch current settings into an associative array for easy access
  $res = mysqli_query($link, "SELECT setting_name, setting_value FROM ldap_setting");
  $config = [];
  while($row = mysqli_fetch_assoc($res)) {
    $config[$row['setting_name']] = $row['setting_value'];
  }
?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1><i class="bi bi-shield-lock"></i> LDAP Configuration</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index">Home</a></li>
        <li class="breadcrumb-item">Administration</li>
        <li class="breadcrumb-item active">LDAP Settings</li>
      </ol>
    </nav>
  </div><section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white py-3">
            <h5 class="card-title m-0 text-primary">Server Connection Details</h5>
            <small class="text-muted">Configure your directory service integration settings here.</small>
          </div>

          <div class="card-body pt-4">
            <form action="ldap-setting.php" method="post" class="needs-validation">

              <div class="row mb-4">
                <label class="col-md-3 col-form-label fw-bold">Connection Status</label>
                <div class="col-md-8">
                  <?php if(!empty($config['LDAP_SERVER'])): ?>
                    <div class="p-2 border-start border-success border-4 bg-light">
                      <span class="text-success fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Connected
                      </span>
                      <div class="small text-muted">The system is ready to sync with the directory service.</div>
                    </div>
                  <?php else: ?>
                    <div class="p-2 border-start border-danger border-4 bg-light">
                      <span class="text-danger fw-bold">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Not Configured
                      </span>
                      <div class="small text-muted">User synchronization is currently disabled.</div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

              <hr class="my-4 opacity-25">

              <div class="row mb-3">
                <label class="col-md-3 col-form-label fw-bold">LDAP Server</label>
                <div class="col-md-8">
                  <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-hdd-network"></i></span>
                    <input name="server" type="text" class="form-control" 
                           placeholder="ldap://your-server.com" 
                           value="<?php echo htmlspecialchars($config['LDAP_SERVER'] ?? ''); ?>" required>
                  </div>
                  <div class="form-text mt-1 text-muted small">e.g., ldap://192.168.1.100 or ldaps://corp-dc.local</div>
                </div>
              </div>

              <div class="row mb-3">
                <label class="col-md-3 col-form-label fw-bold">Service Account User</label>
                <div class="col-md-8">
                  <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                    <input name="username" type="text" class="form-control" 
                           placeholder="CN=Admin,CN=Users,DC=domain,DC=com"
                           value="<?php echo htmlspecialchars($config['LDAP_USERNAME'] ?? ''); ?>" required>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label class="col-md-3 col-form-label fw-bold">Service Account Password</label>
                <div class="col-md-8">
                  <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                    <input name="password" type="password" class="form-control" 
                           value="<?php echo htmlspecialchars($config['LDAP_PASSWORD'] ?? ''); ?>" required>
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <label class="col-md-3 col-form-label fw-bold">Base DN</label>
                <div class="col-md-8">
                  <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-diagram-3"></i></span>
                    <input name="basedn" type="text" class="form-control" 
                           placeholder="OU=Users,DC=example,DC=com"
                           value="<?php echo htmlspecialchars($config['LDAP_BASEDN'] ?? ''); ?>" required>
                  </div>
                  <div class="form-text mt-2 text-info">
                    <i class="bi bi-info-circle me-1"></i> 
                    <strong>Pro Tip:</strong> This is the starting point for searching users (Distinguished Name).
                  </div>
                </div>
              </div>

              <hr class="my-4 opacity-25">

              <div class="row">
                <div class="col-md-8 offset-md-3 d-flex gap-2">
                  <button type="submit" name="edit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                  </button>
                  
                  <a href="ldapsyncconnect.php" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-plug me-1"></i> Test Connection
                  </a>

                  <a href="ldapsync.php" class="btn btn-outline-success ms-auto px-4">
                    <i class="bi bi-arrow-repeat me-1"></i> Sync Users Now
                  </a>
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
  // Include footer file
  include('footer.php');
?>