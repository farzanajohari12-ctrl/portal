<?php
  include('header.php');
  include('sidebar.php');
  require_once "database/db.php";

  // Login Check
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login_nosaml");
    exit;
  }

  $id = $_SESSION['id'];
  $role = $_SESSION['role'] ?? '1';

  // --- Profile Details Update (Secure Prepared Statements) ---
  // if(isset($_POST['edit_details'])){
  //   $name     = trim($_POST['name']);
  //   $lastname = trim($_POST['lastname']);
  //   $phone    = trim($_POST['phone']);
  //   $address  = trim($_POST['address']);

  //   $stmt = $link->prepare("UPDATE user SET name=?, lastname=?, address=?, phone=? WHERE id=?");
  //   $stmt->bind_param("ssssi", $name, $lastname, $address, $phone, $id);
    
  //   if($stmt->execute()){
  //     $_SESSION['status'] = "Profile updated successfully!";
  //     $_SESSION['status_code'] = "success";
  //   } else {
  //     $_SESSION['status'] = "Error updating database.";
  //     $_SESSION['status_code'] = "error";
  //   }
  //   echo "<script>window.location.href='details';</script>";
  //   exit;
  // }

  // --- Image Upload Logic ---
  if(isset($_POST['upload-profile'])) {
    $file = $_FILES["imgupload"];
    
    if($file['error'] !== 0) {
        $_SESSION['status'] = "Upload error code: " . $file['error'];
        $_SESSION['status_code'] = "error";
    } else {
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowed = array("jpg", "jpeg", "png", "gif");

        if(in_array($ext, $allowed)) {
            if($file["size"] < 2000000) { 
                
                // 1. Find and Delete Old Data (File + DB Row)
                $get_old = $link->prepare("SELECT img_profile FROM profile_image WHERE userId = ?");
                $get_old->bind_param("i", $id);
                $get_old->execute();
                $result_old = $get_old->get_result();
                
                while($row_old = $result_old->fetch_assoc()) {
                    $old_file_path = "uploads/img/profile-images/" . $row_old['img_profile'];
                    if(file_exists($old_file_path)) {
                        unlink($old_file_path); // Delete old physical file
                    }
                }
                $get_old->close();

                // Delete all old rows for this user in the table
                $del_db = $link->prepare("DELETE FROM profile_image WHERE userId = ?");
                $del_db->bind_param("i", $id);
                $del_db->execute();
                $del_db->close();

                // 2. Process New Upload
                $new_filename = "user_" . $id . "_" . time() . "." . $ext;
                $folder = "uploads/img/profile-images/" . $new_filename;

                if(move_uploaded_file($file["tmp_name"], $folder)){
                    $today = date("Y-m-d");
                    
                    // Insert the fresh record
                    $stmt = $link->prepare("INSERT INTO profile_image (img_profile, userId, date_upload_img) VALUES (?, ?, ?)");
                    $stmt->bind_param("sis", $new_filename, $id, $today);
                    
                    if($stmt->execute()) {
                        $_SESSION['status'] = "Photo replaced successfully!";
                        $_SESSION['status_code'] = "success";
                    } else {
                        $_SESSION['status'] = "Database error inserting new record.";
                        $_SESSION['status_code'] = "error";
                    }
                    $stmt->close();
                    
                    echo "<script>window.location.href='details';</script>";
                    exit;
                } else {
                    $_SESSION['status'] = "Permission error on server folder.";
                    $_SESSION['status_code'] = "error";
                }
            } else {
                $_SESSION['status'] = "File too large (Max 2MB).";
                $_SESSION['status_code'] = "error";
            }
        } else {
            $_SESSION['status'] = "Invalid file type.";
            $_SESSION['status_code'] = "error";
        }
    }
}

  // Fetch data
  $res = mysqli_query($link, "SELECT * FROM user WHERE id='$id'");
  $user_data = mysqli_fetch_assoc($res);
?>

<main id="main" class="main">
  <div class="pagetitle">
    <h1><i class="bi bi-shield-lock me-2"></i>Account Configuration</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index">Admin</a></li>
        <li class="breadcrumb-item active">Directory Settings</li>
      </ol>
    </nav>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-10 mx-auto"> <!-- Focused width like LDAP pages -->

        <div class="card shadow-sm border-0">
          <div class="card-header bg-transparent border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold text-dark">Profile Settings</h5>
          </div>
          
          <div class="card-body pt-4">
            
            <!-- AVATAR SECTION -->
            <div class="row mb-5 align-items-center">
              <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Profile Photo</label>
              <div class="col-sm-9 d-flex align-items-center">
                <?php
                  $img_q = mysqli_query($link, "SELECT img_profile FROM profile_image WHERE userId='$id' ORDER BY imgpId DESC LIMIT 1");
                  $img_r = mysqli_fetch_assoc($img_q);
                  
                  // FIXED IMAGE PATH LOGIC
                  // Use the relative URL path, not the absolute system path
                  if (!empty($img_r['img_profile'])) {
                      $pic = "uploads/img/profile-images/" . $img_r['img_profile'];
                  } else {
                      // Ensure this file exists at this relative URL
                      $pic = "uploads/img/profile-images/default_profile.png"; 
                  }
                ?>
                <img src="<?= $pic ?>" alt="Profile" class="rounded border shadow-sm me-4" style="width: 80px; height: 80px; object-fit: cover; background: #f8f9fa;">
                
                <form method="POST" action="" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                  <input type="file" name="imgupload" class="form-control form-control-sm" style="max-width: 200px;" required>
                  <button type="submit" name="upload-profile" class="btn btn-outline-primary btn-sm">Upload New</button>
                </form>
              </div>
            </div>

            <hr class="mb-5 opacity-25">

            <!-- SETTINGS FORM (LDAP STYLE) -->
            <form action="" method="post">
              
              <!-- System Status -->
              <div class="row mb-4">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Account Status</label>
                <div class="col-sm-9">
                   <span class="badge <?= ($user_data['status'] == "1") ? "bg-success" : "bg-danger" ?>-light text-<?= ($user_data['status'] == "1") ? "success" : "danger" ?> border px-3">
                     <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> <?= ($user_data['status'] == "1") ? "Active / Valid" : "Locked / Inactive" ?>
                   </span>
                </div>
              </div>

              <!-- Username -->
              <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Username (UID)</label>
                <div class="col-md-7">
                  <input type="text" class="form-control bg-light" value="<?= $user_data['username'] ?>" readonly style="cursor: not-allowed;">
                </div>
              </div>

              <!-- Email -->
              <div class="row mb-4">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Email Address</label>
                <div class="col-md-7">
                  <input type="text" class="form-control bg-light" value="<?= $user_data['email'] ?>" readonly style="cursor: not-allowed;">
                </div>
              </div>

              <hr class="my-4 opacity-25">

              <!-- Names -->
              <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Full Name</label>
                <div class="col-md-3">
                  <!-- Added readonly and bg-light -->
                  <input name="name" type="text" class="form-control bg-light" value="<?= $user_data['name'] ?>" readonly>
                </div>
                <div class="col-md-4">
                  <!-- Added readonly and bg-light -->
                  <input name="lastname" type="text" class="form-control bg-light" value="<?= $user_data['lastname'] ?>" readonly>
                </div>
              </div>

              <!-- Phone -->
              <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Mobile</label>
                <div class="col-md-7">
                  <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-telephone text-muted"></i></span>
                    <!-- Added readonly and bg-light -->
                    <input name="phone" type="text" class="form-control bg-light" value="<?= $user_data['phone'] ?>" readonly>
                  </div>
                </div>
              </div>

              <!-- Address -->
              <div class="row mb-5">
                <label class="col-sm-3 col-form-label fw-bold text-secondary text-sm-end">Home Address</label>
                <div class="col-md-7">
                  <!-- Added readonly and bg-light -->
                  <textarea name="address" class="form-control bg-light" rows="3" readonly><?= $user_data['address'] ?></textarea>
                  <div class="form-text small text-muted">This residential information is currently locked for editing.</div>
                </div>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<?php include('footer.php'); ?>