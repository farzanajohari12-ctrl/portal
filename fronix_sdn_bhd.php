<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login_nosaml");
    exit;
  }

  // Assign the current date to the variable
  $today = date("d/m/Y"); 
?>

<main id="main" class="main">

  <div class="pagetitle">
    <h1><i class="bi bi-buildings-fill"></i> Fronix Sdn Bhd</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index">Home</a></li>
        <li class="breadcrumb-item active">Users</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section>
    <!-- Start User List -->
    <div class="col-12">
      <div class="card recent-sales overflow-auto">
        <div class="card-body pt-3"> <!-- Added padding top -->
          <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="card-title m-0">Staff Directory</h5>
            <div class="d-flex align-items-center">
              <label class="me-2 fw-bold text-secondary small">Filter Status:</label>
              <select id="categoryFilter" class="form-select form-select-sm" style="width: 180px;">
                <option value="">All Statuses</option>
                <option value="Active">Active</option>
                <option value="Terminate">Terminate</option>
                <option value="Resign">Resign</option>
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table id="filterTable" class="table table-hover table-professional align-middle">
              <thead>
                <tr>
                  <th class="text-center" style="width: 50px;">#</th>
                  <th>Username</th>
                  <th>User Details</th>
                  <th>Contact Info</th>
                  <th>Company</th>
                  <th class="text-center">Status</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                  <?php
                  $sql = "SELECT
                              u.name, 
                              u.lastname,
                              f1.staffid_f1, 
                              u.phone, 
                              u.email,
                              c.c_name,
                              u.address,
                              u.user_status,
                              u.username,
                              u.companyidd,
                              u.role,
                              u.id,
                              u.form_userid
                          FROM user u 
                          LEFT JOIN form_1 f1 ON u.form_userid = f1.user_id_f1
                          LEFT JOIN company c ON c.c_id = u.companyidd WHERE companyidd='1'";

                  $result = mysqli_query($link, $sql);
                  $count = 0;
                  
                  while($rowu = mysqli_fetch_array($result)){
                      $count++;
                      
                      // Status Badge Logic
                      $status_text = $rowu['user_status'];
                      $badgeClass = 'bg-light text-dark'; 

                      if($status_text == 'Active') {
                          $badgeClass = 'badge-soft-warning';
                      } else if($status_text == 'Terminate') { 
                          $badgeClass = 'badge-soft-success'; 
                      } else if($status_text == 'Resign') {
                          $badgeClass = 'badge-soft-danger';
                      }
                  ?>
                  <tr>
                      <td class="text-center text-secondary small fw-bold"><?php echo $count; ?></td>
                      <td>
                        <?php echo htmlspecialchars($rowu['username']); ?>
                      </td>
                      <td>
                          <div class="d-flex align-items-center">
                              <div>
                                  <!-- Name from register table -->
                                  <div class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($rowu['name'] . ' ' . $rowu['lastname']); ?></div>
                                  <div class="text-muted small">
                                      <!-- Staff ID from form_1 table -->
                                      <span class="ms-1">STAFF ID: <?php echo htmlspecialchars($rowu['staffid_f1']); ?></span>
                                  </div>
                              </div>
                          </div>
                      </td>
                      <td>
                          <!-- Email and Phone from form_1 table -->
                          <div class="small mb-1 text-dark">
                              <i class="bi bi-envelope-fill me-2 text-primary opacity-50"></i><?php echo htmlspecialchars($rowu['email']); ?>
                          </div>
                          <div class="small text-muted">
                              <i class="bi bi-telephone-fill me-2 text-primary opacity-50"></i><?php echo htmlspecialchars($rowu['phone']); ?>
                          </div>
                      </td>
                      <td>
                          <!-- Company Name from company table -->
                          <div class="fw-semibold text-dark"><?php echo htmlspecialchars($rowu['c_name']); ?></div>
                      </td>
                      <td class="text-center">
                          <span class="badge <?php echo $badgeClass; ?> px-3 py-2"><?php echo $status_text; ?></span>
                      </td>
                      <td class="text-end">
                        <div class="btn-group shadow-sm" role="group">
                            <a href="employee-detail?user=<?php echo $rowu['id']; ?>" 
                              class="btn btn-white btn-sm border" 
                              title="View Employee Profile">
                                <i class="bi bi-eye text-primary"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-white btn-sm border" 
                                    title="Delete User"
                                    onclick="confirmDelete(<?php echo $rowu['id']; ?>, '<?php echo addslashes($rowu['username']); ?>')">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                  </tr>
                  <?php } ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div><!-- End User List -->
    
  </section>

</main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>


<!-- filter by status user -->
<script>
  $(document).ready(function () {
    var table = $('#filterTable').DataTable({
      "pageLength": 10,
      "language": {
        "search": "_INPUT_",
        "searchPlaceholder": "Search users..."
      }
    });

    // Custom Filter Logic
    $.fn.dataTable.ext.search.push(
      function (settings, data, dataIndex) {
        var selectedItem = $('#categoryFilter').val();
        
        // Use index 5 for the Status column
        // .trim() removes any accidental whitespace
        var statusColumn = data[5] ? data[5].trim() : ""; 

        if (selectedItem === "") {
          return true;
        }
        
        // Check if the text matches exactly
        if (statusColumn === selectedItem) {
          return true;
        }
        return false;
      }
    );

    // Redraw table when select changes
    $("#categoryFilter").on('change', function () {
      table.draw();
    });
  });
</script>

<?php if(isset($_GET['msg'])): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let msg = "<?= $_GET['msg']; ?>";

let config = {};

if(msg === "updated"){
    config = {
        icon: 'success',
        title: 'User Updated!',
        text: 'The profile, role, and company details have been successfully saved.'
    };
}
else if(msg === "error"){
    config = {
        icon: 'error',
        title: 'Update Failed',
        text: 'An error occurred while trying to update the user record. Please try again.'
    };
}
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
