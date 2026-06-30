<?php
// Include header, sidebar, and database connection files
include('header.php');
include('sidebar.php');
include_once 'database/db.php';

// 1. DATA INITIALIZATION & SECURITY
if (!isset($_GET['user']) || empty($_GET['user'])) {
    echo "<script>window.location.href='user.php';</script>";
    exit();
}

$user_id_param = mysqli_real_escape_string($link, $_GET['user']);
$current_role = $_SESSION['role']; // From your session login

// 2. FETCH COMPREHENSIVE DATA
// Fetch Personal Details (form_1)
$sql1 = mysqli_query($link, "SELECT * FROM form_1 WHERE user_id_f1='$user_id_param'");
$row1 = mysqli_fetch_assoc($sql1);

// Fetch Designation (form_2)
$form2 = mysqli_query($link, "SELECT * FROM form_2 WHERE user_id_f2='$user_id_param'");
$rowform2 = mysqli_fetch_assoc($form2);

// Fetch System User & Company Info
$user_query = mysqli_query($link, "SELECT u.*, c.c_name, c.company_address FROM user u 
                                   LEFT JOIN company c ON u.companyidd = c.c_id 
                                   WHERE u.form_userid = '$user_id_param'");
$rowuser = mysqli_fetch_assoc($user_query);

// 3. UI LOGIC (BADGES)
$status_val = $rowuser['user_status'];
if($status_val == "Active"){
    $status_badge = '<span class="badge badge-soft-success px-3 py-2">Active</span>';
} else if($status_val == "Terminated"){
    $status_badge = '<span class="badge badge-soft-danger px-3 py-2">Terminated</span>';
} else if($status_val == "Resigned"){
    $status_badge = '<span class="badge badge-soft-warning px-3 py-2">Resigned</span>';
} else {
    $status_badge = '<span class="badge bg-light text-dark px-3 py-2">Inactive</span>';
}

// 4. ACTION HANDLERS
// Handle Resignation Upload
if (isset($_POST['upload-resignation-letter'])) {
    if (!empty($_FILES['file']['name'])) {
        $filename = time() . "_" . $_FILES['file']['name']; // Unique filename
        $location = "resignation_letter/" . $filename;
        $extension = strtolower(pathinfo($location, PATHINFO_EXTENSION));
        
        if ($extension == "pdf") {
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $location)) {
                $insert = "INSERT INTO letter_resignation_upload(file_name, date_upload, userid_resign) 
                           VALUES('$filename', NOW(), '$user_id_param')";
                if (mysqli_query($link, $insert)) {
                    $_SESSION['status'] = "Resignation Letter Uploaded!";
                    $_SESSION['status_code'] = "success";
                }
            } else {
                $_SESSION['status'] = "Upload Failed!";
                $_SESSION['status_code'] = "error";
            }
        } else {
            $_SESSION['status'] = "Only PDF allowed!";
            $_SESSION['status_code'] = "error";
        }
    }
}
?>

<style>
    /* PRO UI ENHANCEMENTS */
    .profile-card img { max-width: 120px; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .profile-overview .label { font-weight: 600; color: #4154f1; font-size: 14px; }
    .profile-overview .row { margin-bottom: 15px; border-bottom: 1px solid #f6f9ff; padding-bottom: 8px; }
    .badge-soft-success { background: #e1f6e1; color: #28a745; border: 1px solid #c3e6cb; }
    .badge-soft-danger { background: #fceaea; color: #dc3545; border: 1px solid #f5c6cb; }
    .badge-soft-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    .nav-tabs-bordered .nav-link.active { border-bottom: 3px solid #4154f1; color: #4154f1; font-weight: 700; }
    .card-title-pro { font-size: 1.1rem; font-weight: 700; color: #012970; margin-bottom: 20px; }
    .list-group-item-action:hover { background-color: #f6f9ff; color: #4154f1; }
</style>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><i class="bi bi-person-vcard text-primary me-2"></i>Employee Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">
                    <a href="<?php echo ($rowuser['companyidd'] == '1') ? 'fronix_sdn_bhd.php' : 'intra_logyc_sdn_bhd.php'; ?>">Staff</a>
                </li>
                <li class="breadcrumb-item active">Details</li>
            </ol>
        </nav>
    </div>

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">
                <div class="card shadow-sm">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        
                        <?php if($current_role == "1"): ?>
                        <div class="filter w-100 text-end">
                            <a class="icon text-secondary" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editModal"><i class="bi bi-pencil me-2"></i>Edit Profile</a></li>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php 
                            $img_sql = mysqli_query($link, "SELECT img_profile FROM profile_image WHERE userId='{$rowuser['id']}' ORDER BY imgpId DESC LIMIT 1");
                            $rowImg = mysqli_fetch_assoc($img_sql);
                            $profile_pic = (!empty($rowImg['img_profile'])) ? "img/profile-images/".$rowImg['img_profile'] : "img/profile-images/person.jpg";
                        ?>
                        <img src="<?php echo $profile_pic; ?>" alt="Profile" class="rounded-circle mb-3">
                        <h4 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($row1['firstname_f1'] . ' ' . $row1['lastname_f1']); ?></h4>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars($rowform2['designation_f2']); ?></p>
                        
                        <div class="mb-4"><?php echo $status_badge; ?></div>

                        <div class="w-100 px-2">
                            <div class="d-flex justify-content-between small border-bottom py-2">
                                <span class="text-secondary">Staff ID</span>
                                <span class="fw-bold"><?php echo $row1['staffid_f1']; ?></span>
                            </div>
                            <div class="d-flex justify-content-between small border-bottom py-2">
                                <span class="text-secondary">Employment</span>
                                <span class="fw-bold"><?php echo date("d M Y", strtotime($rowuser['start_date_work'])); ?></span>
                            </div>
                            <?php if($status_val != "Active"): ?>
                            <div class="d-flex justify-content-between small border-bottom py-2">
                                <span class="text-secondary">Leaving Date</span>
                                <span class="fw-bold text-danger"><?php echo date("d M Y", strtotime($rowuser['end_date_work'])); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card shadow-sm">
                    <div class="card-body pt-3">
                        <ul class="nav nav-tabs nav-tabs-bordered mb-4">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview">Overview</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#onboard">Onboarding</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#exit">Exit Procedure</button>
                            </li>
                        </ul>

                        <div class="tab-content pt-2">
                            <div class="tab-pane fade show active profile-overview" id="overview">
                                <h5 class="card-title-pro">Corporate Information</h5>
                                <div class="row">
                                    <div class="col-lg-3 label">Work Company</div>
                                    <div class="col-lg-9"><?php echo $rowuser['c_name']; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 label">Work Location</div>
                                    <div class="col-lg-9"><?php echo $rowuser['company_address']; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 label">Work Email</div>
                                    <div class="col-lg-9 text-primary fw-bold"><?php echo $row1['emailc_f1']; ?></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 label">Work Mobile</div>
                                    <div class="col-lg-9"><?php echo $row1['hp_f1']; ?></div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="onboard">
                                <h5 class="card-title-pro">Onboarding Documentation</h5>
                                <div class="list-group list-group-flush">
                                    <a href="personal_details_form.php?user=<?php echo $user_id_param; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-file-person me-3 text-primary"></i> Personal Details Form</span>
                                        <i class="bi bi-chevron-right text-muted small"></i>
                                    </a>
                                    <a href="ptb_form.php?user=<?php echo $user_id_param; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-file-earmark-check me-3 text-primary"></i> PTB Form</span>
                                        <i class="bi bi-chevron-right text-muted small"></i>
                                    </a>
                                    <a href="asset_sign_off_form.php?user=<?php echo $user_id_param; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-laptop me-3 text-primary"></i> Asset Sign Off</span>
                                        <i class="bi bi-chevron-right text-muted small"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="exit">
                                <h5 class="card-title-pro text-danger">Employee Offboarding</h5>
                                <div class="card bg-light border-0 mb-4">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold small mb-3 text-uppercase">Upload Resignation PDF</h6>
                                        <form method="post" enctype="multipart/form-data" class="row g-2">
                                            <div class="col-auto">
                                                <input type="file" class="form-control form-control-sm" name="file" required>
                                            </div>
                                            <div class="col-auto">
                                                <button type="submit" class="btn btn-primary btn-sm" name="upload-resignation-letter">Upload</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="list-group list-group-flush">
                                    <a href="asset_return_form.php?user=<?php echo $user_id_param; ?>" class="list-group-item list-group-item-action text-danger">
                                        <i class="bi bi-box-arrow-left me-3"></i> Asset Return Form
                                    </a>
                                    <a href="resignation-letter.php?user=<?php echo $user_id_param; ?>" class="list-group-item list-group-item-action">
                                        <i class="bi bi-file-earmark-pdf me-3"></i> View Resignation Letter
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Employee Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="user" value="<?php echo $user_id_param; ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Staff ID</label>
                            <input type="text" class="form-control" name="staffid_f1" value="<?php echo $row1['staffid_f1']; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Work Email</label>
                            <input type="email" class="form-control" name="emailc_f1" value="<?php echo $row1['emailc_f1']; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Current Status</label>
                            <select class="form-select" name="user_status" id="user_status" onchange="changereason()">
                                <option value="Active" <?php echo ($status_val == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Resigned" <?php echo ($status_val == 'Resigned') ? 'selected' : ''; ?>>Resigned</option>
                                <option value="Terminated" <?php echo ($status_val == 'Terminated') ? 'selected' : ''; ?>>Terminated</option>
                            </select>
                        </div>
                        <div id="displayreason" style="<?php echo ($status_val == 'Active') ? 'display:none;' : ''; ?>">
                             <label class="form-label small fw-bold text-danger">Leaving Date</label>
                             <input type="date" class="form-control" name="end_date_work" value="<?php echo $rowuser['end_date_work']; ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_emp_details" class="btn btn-primary w-100">Apply Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
function changereason() {
    var status = document.getElementById('user_status').value;
    var reasonDiv = document.getElementById('displayreason');
    reasonDiv.style.display = (status === 'Active') ? 'none' : 'block';
}
</script>

<?php include('footer.php'); ?>