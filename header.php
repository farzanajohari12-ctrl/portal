<?php
  header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
  header("Cache-Control: post-check=0, pre-check=0", false);
  header("Pragma: no-cache");

  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  require_once 'database/db.php';

  // Security & Session Check
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
      header("location: login_nosaml");
      exit;
  }

  $id = $_SESSION["id"];
  $user_form_id = $_SESSION['form_userid'] ?? null;

  // 1. Fetch User Data (Prepared Statements for Security)
  $stmt = $link->prepare("SELECT username, role FROM user WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $userData = $stmt->get_result()->fetch_assoc();
  $role = $userData["role"] ?? '0';
  $username = htmlspecialchars($userData['username']);

  // 2. Fetch Profile Image
  $stmt_img = $link->prepare("SELECT img_profile FROM profile_image WHERE userId = ? ORDER BY imgpId DESC LIMIT 1");
  $stmt_img->bind_param("i", $id);
  $stmt_img->execute();
  $res_img = $stmt_img->get_result()->fetch_assoc();
  $profile_pic = (!empty($res_img['img_profile'])) ? "uploads/img/profile-images/" . $res_img['img_profile'] : "uploads/img/profile-images/default_profile.png";

  // 3. Fetch Branding (Logo & Favicon)
  // The Query
  $sql = "SELECT setting_key, setting_value FROM settings";
  $result = $link->query($sql);

  // The Transformation
  $settings = [];
  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      // This maps 'site_logo' row to $settings['site_logo']
      $settings[$row['setting_key']] = $row['setting_value'];
    }
  }
  // Define the base URL or absolute path if necessary
  // If this script is in the root, leave empty. If not, define the base.
  $base_url = "uploads/"; 

  // Assign Logo Path
  // Maps to: /var/www/html/portal.intralogyc/uploads/img/logo/
  $logo_path = (!empty($settings['site_logo'])) 
    ? $base_url . "img/logo/" . $settings['site_logo'] 
    : $base_url . "img/logo/default-img.png";

  // Assign Favicon Path
  // Maps to: /var/www/html/portal.intralogyc/uploads/img/favicon/
  $favicon = (!empty($settings['favicon'])) 
    ? $base_url . "img/favicon/" . $settings['favicon'] 
    : $base_url . "img/favicon/default-img.png";

  // Assign Dashboard Logo
  $dash_logo = (!empty($settings['dashboard_logo'])) 
    ? $base_url . "img/logo/" . $settings['dashboard_logo'] 
    : $base_url . "img/logo/default-img.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SSO Dashboard</title>

  <link href="<?php echo $favicon; ?>" rel="icon">
  
  <!-- Modern Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" rel="stylesheet">
  <!-- Bootstrap Icons v1.11.0+ -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  

  <style>
    /* Professional Refinements */
    .header { background: #0b1f48; border-bottom: 1px solid #ebeef3; height: 60px; }
    .header .logo img { max-height: 50px; }
    .nav-profile img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .badge-number { font-size: 11px; padding: 3px 5px; top: 8px !important; }
    .notification-item { transition: background 0.2s; border-bottom: 1px solid #f6f9ff; }
    .notification-item:hover { background-color: #f6f9ff; }
    .dropdown-header { font-weight: 700; color: #012970; }

    /* Clean Table Header */
    .table-professional thead th {
      background-color: #0b1f48;
      color: #fff;
      font-weight: 700;
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.025em;
      padding: 1rem;
      border-bottom: 2px solid #e5e7eb;
    }

    /* Row Hover Effect */
    .table-hover tbody tr:hover {
      background-color: #f9fafb !important;
    }

    /* Professional Soft Badges */
    .badge-soft-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .badge-soft-warning { background-color: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
    .badge-soft-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* White Button Style for Actions */
    .btn-white {
      background-color: #fff;
      transition: all 0.2s;
    }
    .btn-white:hover {
      background-color: #f3f4f6;
      border-color: #d1d5db;
    }

    /* Typography fix */
    .table td {
      padding: 1rem !important;
      vertical-align: middle;
    }
  </style>
</head>

<body>
  <header id="header" class="header fixed-top d-flex align-items-center">
    <!-- Logo Section -->
    <div class="d-flex align-items-center justify-content-between px-3">
      <a href="index" class="logo d-flex align-items-center">
        <img src="<?php echo $logo_path; ?>" alt="Logo">
      </a>
      <i class="bi bi-list toggle-sidebar-btn ms-4"></i>
    </div>

    <!-- Right Navigation -->
    <nav class="header-nav ms-auto pe-4">
      <ul class="d-flex align-items-center">

        <!-- Notification Center (Admins Only) -->
        <?php if($role == "1"): 
          $notif_count_query = mysqli_query($link, "SELECT nty_id FROM notification WHERE status='0' AND title='2'");
          $countnty = mysqli_num_rows($notif_count_query);
        ?>
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell text-white" style="font-size: large;"></i>
            <?php if($countnty > 0): ?>
              <span class="badge bg-primary badge-number"><?php echo $countnty; ?></span>
            <?php endif; ?>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications py-0">
            <li class="dropdown-header p-3 d-flex justify-content-between align-items-center">
              <span>Pending Approvals (<?php echo $countnty; ?>)</span>
              <a href='notification-clear.php' class="badge rounded-pill bg-light text-primary border">Clear All</a>
            </li>
            
            <?php
              $notif_list = mysqli_query($link, "SELECT * FROM notification WHERE status='0' AND title='2' ORDER BY nty_id DESC LIMIT 4");
              while($n = mysqli_fetch_assoc($notif_list)):
            ?>
            <li class="notification-item p-3">
              <a href="status-update.php?id=<?php echo $n['user_id_form']; ?>" class="d-flex align-items-start text-decoration-none">
                <i class="bi bi-exclamation-circle text-warning me-3 fs-5"></i>
                <div>
                  <h4 class="text-dark fs-6 mb-1">Awaiting Approval</h4>
                  <p class="small text-muted mb-1">Staff ID: <?php echo $n['staff_id']; ?></p>
                  <p class="x-small text-secondary mb-0"><?php echo date('M d, H:i', strtotime($n['date_submitted'])); ?></p>
                </div>
              </a>
            </li>
            <?php endwhile; ?>

            <li class="dropdown-footer p-2 text-center">
              <a href="all_notification.php" class="small text-primary fw-bold">View all notifications</a>
            </li>
          </ul>
        </li>
        <?php endif; ?>

        <!-- User Profile -->
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="<?php echo $profile_pic; ?>" alt="Profile">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $username; ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header text-center">
              <h6><?php echo $username; ?></h6>
              <span class="text-muted small"><?php echo ($role == "1") ? "Administrator" : "Staff Member"; ?></span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item d-flex align-items-center py-2" href="details"><i class="bi bi-person me-2"></i> My Profile</a></li>
            <li><a class="dropdown-item d-flex align-items-center py-2" href="password"><i class="bi bi-lock me-2"></i> Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item d-flex align-items-center py-2 text-danger" href="logout_nosaml"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a></li>
          </ul>
        </li>

      </ul>
    </nav>
  </header>