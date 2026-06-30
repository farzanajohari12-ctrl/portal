<?php
include('header.php');
include('sidebar.php');
include_once 'database/db.php';
include_once 'includes/settings.php';

// Login check
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

/**
 * Renders a professional upload card for a specific setting
 * @param string $title Display title
 * @param string $key The 'setting_key' in the DB (e.g., 'site_logo')
 * @param string $folder The subfolder under uploads/
 * @param mysqli $link DB Connection
 */
function renderUploadCard($title, $key, $folder, $link) {
    // Fetch specifically by setting_key
    $stmt = $link->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Construct Path: base uploads + subfolder + filename
    $basePath = "uploads/" . $folder . "/";
    $fileName = (!empty($row['setting_value'])) ? $row['setting_value'] : "default-img.png";
    $imgSrc = $basePath . $fileName;
    ?>

    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold"><?= $title ?></h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                
                <div class="mb-4 border rounded p-2 bg-light d-flex align-items-center justify-content-center" 
                     style="width: 150px; height: 150px; overflow: hidden;">
                    <img src="<?= $imgSrc ?>" 
                         id="preview-<?= $key ?>" 
                         class="img-fluid" 
                         style="max-height: 100%; object-fit: contain;"
                         onerror="this.src='uploads/img/logo/default-img.png'">
                </div>

                <form action="action/upload_setting.php" method="POST" enctype="multipart/form-data" class="w-100">
                    <input type="hidden" name="setting_key" value="<?= $key ?>">
                    
                    <div class="mb-3">
                        <input type="file" 
                               name="uploadfile" 
                               class="form-control form-control-sm custom-file-input" 
                               onchange="previewImage(this, 'preview-<?= $key ?>')"
                               accept="image/*" 
                               required>
                    </div>

                    <button type="submit" name="update_setting" class="btn btn-primary w-100 btn-sm shadow-sm">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Update <?= $title ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><i class="bi bi-palette"></i> System Branding</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <?php
            // Using the keys exactly as they appear in your database screenshot
            renderUploadCard("Website Logo", "site_logo", "img/logo", $link);
            renderUploadCard("Favicon Icon", "favicon", "img/favicon", $link);
            renderUploadCard("Dashboard Logo", "dashboard_logo", "img/logo", $link);
            ?>
        </div>
    </section>
</main>

<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<style>
    .card { transition: transform 0.2s ease; }
    .card:hover { transform: translateY(-5px); }
    .custom-file-input:focus { box-shadow: none; border-color: #4154f1; }
</style>

<?php if(isset($_GET['msg'])): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let msg = "<?= htmlspecialchars($_GET['msg']); ?>"; // Added htmlspecialchars for security
let config = {};

if(msg === "updated"){
    config = {
        icon: 'success',
        title: 'Settings Updated',
        text: 'The file has been uploaded and settings saved successfully.'
    };
}
else if(msg === "error"){
    config = {
        icon: 'error',
        title: 'Update Failed',
        text: 'There was a problem updating the database.'
    };
}

// Trigger SweetAlert
Swal.fire({
    ...config,
    confirmButtonText: 'OK',
    confirmButtonColor: '#3085d6'
}).then((result) => {
    if (result.isConfirmed) {
        // ✅ REMOVE ?msg= FROM URL
        window.history.replaceState(
            {},
            document.title,
            window.location.pathname
        );
    }
});
</script>

<?php endif; ?>

<?php include('footer.php'); ?>

