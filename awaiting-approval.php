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
    <h1><i class="bi bi-hourglass-split"></i> Awaiting Approval</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index">Home</a></li>
        <li class="breadcrumb-item active">Awaiting Approval</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section>
    <!-- Start User List -->
    <div class="col-12">
      <div class="card recent-sales overflow-auto">
        <div class="card-body pt-3"> <!-- Added padding top -->
          <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="card-title m-0">User Management</h5>
            <div class="d-flex align-items-center">
              <label class="me-2 fw-bold text-secondary small">Filter Status:</label>
              <select id="categoryFilter" class="form-select form-select-sm" style="width: 180px;">
                <option value="">All Statuses</option>
                <option value="Approved">Approved</option>
                <option value="Awaiting Approval">Awaiting Approval</option>
                <option value="Rejected">Rejected</option>
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table id="filterTable" class="table table-hover table-professional align-middle">
              <thead>
                <tr>
                  <th class="text-center" style="width: 50px;">#</th>
                  <th>User Details</th>
                  <th>Contact Info</th>
                  <th>Company</th>
                  <th class="text-center">Status</th>
                  <th>Date Approved</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                  <?php
                  // The JOIN connects form_submit (fs), form_1 (f1), register (r), and company (c)
                  $sql = "SELECT 
                              fs.user_id_f4, 
                              fs.status_check, 
                              fs.date_approved,
                              f1.firstname_f1, 
                              f1.lastname_f1,
                              f1.staffid_f1, 
                              f1.hp_f1, 
                              f1.emailc_f1,
                              c.c_name,
                              r.company_id,
                              f1.address_f1
                          FROM form_submit fs 
                          LEFT JOIN form_1 f1 ON fs.user_id_f4 = f1.user_id_f1 
                          LEFT JOIN register r ON fs.user_id_f4 = r.user_id 
                          LEFT JOIN company c ON c.c_id = r.company_id";

                  $result = mysqli_query($link, $sql);
                  $count = 0;
                  
                  while($rowu = mysqli_fetch_array($result)){
                      $count++;
                      
                      // Status Badge Logic based on Numeric status_check
                      $status_val = $rowu['status_check'];
                      $badgeClass = 'bg-light text-dark'; 
                      $status_text = 'Unknown';

                      if($status_val == '1') {
                          $status_text = 'Awaiting Approval';
                          $badgeClass = 'badge-soft-warning';
                      } else if($status_val == '2') { 
                          $status_text = 'Approved'; 
                          $badgeClass = 'badge-soft-success'; 
                      } else if($status_val == '3') {
                          $status_text = 'Rejected';
                          $badgeClass = 'badge-soft-danger';
                      }
                  ?>
                  <tr>
                      <td class="text-center text-secondary small fw-bold"><?php echo $count; ?></td>
                      <td>
                          <div class="d-flex align-items-center">
                              <div>
                                  <!-- Name from register table -->
                                  <div class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($rowu['firstname_f1'] . ' ' . $rowu['lastname_f1']); ?></div>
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
                              <i class="bi bi-envelope-fill me-2 text-primary opacity-50"></i><?php echo htmlspecialchars($rowu['emailc_f1']); ?>
                          </div>
                          <div class="small text-muted">
                              <i class="bi bi-telephone-fill me-2 text-primary opacity-50"></i><?php echo htmlspecialchars($rowu['hp_f1']); ?>
                          </div>
                      </td>
                      <td>
                          <!-- Company Name from company table -->
                          <div class="fw-semibold text-dark"><?php echo htmlspecialchars($rowu['c_name']); ?></div>
                      </td>
                      <td class="text-center">
                          <span class="badge <?php echo $badgeClass; ?> px-3 py-2"><?php echo $status_text; ?></span>
                      </td>
                      <td>
                          <div class="small text-secondary">
                              <i class="bi bi-calendar3 me-1"></i>
                              <?php echo $rowu['date_approved'] ? date('M d, Y', strtotime($rowu['date_approved'])) : '---'; ?>
                          </div>
                      </td>
                      <td class="text-end">
                          <div class="btn-group shadow-sm">
                              <button type="button" 
                                      class="btn btn-white btn-sm border" 
                                      data-bs-toggle="modal" 
                                      data-bs-target="#updateStatusModal" 
                                      data-id="<?php echo $rowu['user_id_f4']; ?>"
                                      data-fname="<?php echo htmlspecialchars($rowu['firstname_f1']); ?>"
                                      data-lname="<?php echo htmlspecialchars($rowu['lastname_f1']); ?>"
                                      data-staffid="<?php echo htmlspecialchars($rowu['staffid_f1']); ?>"
                                      data-email="<?php echo htmlspecialchars($rowu['emailc_f1']); ?>"
                                      data-phone="<?php echo htmlspecialchars($rowu['hp_f1']); ?>"
                                      data-address="<?php echo htmlspecialchars($rowu['address_f1']); ?>"
                                      data-company="<?php echo $rowu['company_id']; ?>">
                                  <i class="bi bi-pencil text-primary"></i>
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

    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="action/approval.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Review Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info border-0 shadow-sm mb-3">
                        <h6 class="fw-bold mb-1" id="display_user_name">---</h6>
                        <!-- Display Staff ID here -->
                        <div class="small text-dark fw-semibold">Staff ID: <span id="display_staff_id">---</span></div>
                        <div class="small text-muted" id="display_user_info">---</div>
                    </div>

                    <!-- Hidden Data -->
                    <input type="hidden" name="user_id" id="modal_user_id">
                    <input type="hidden" name="fname" id="modal_fname">
                    <input type="hidden" name="lname" id="modal_lname">
                    <input type="hidden" name="staffid" id="modal_staff_id">
                    <input type="hidden" name="email" id="modal_email">
                    <input type="hidden" name="phone" id="modal_phone">
                    <input type="hidden" name="address" id="modal_address">
                    <input type="hidden" name="company_id" id="modal_company_id">
                    
                    <!-- NEW: Admin Username Key-In -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Set Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="admin_username" class="form-control" placeholder="e.g. jsmith2024" required>
                        </div>
                        <div class="form-text">This will be the login username for the user.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Action</label>
                        <select class="form-select" name="status_check" required>
                            <option value="2">Approve & Create Account</option>
                            <option value="3">Reject Application</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="submit_status" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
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
        var statusColumn = data[4]; // Index of Status column
        if (selectedItem === "" || statusColumn.includes(selectedItem)) {
          return true;
        }
        return false;
      }
    );

    $("#categoryFilter").change(function () {
      table.draw();
    });
  });
</script>

<script>
  document.getElementById('updateStatusModal').addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      
      // Update Visual Displays
      document.getElementById('display_user_name').textContent = button.getAttribute('data-fname') + ' ' + button.getAttribute('data-lname');
      document.getElementById('display_staff_id').textContent = button.getAttribute('data-staffid');
      document.getElementById('display_user_info').textContent = button.getAttribute('data-email');

      // Populate Hidden Inputs for PHP
      document.getElementById('modal_user_id').value = button.getAttribute('data-id');
      document.getElementById('modal_fname').value = button.getAttribute('data-fname');
      document.getElementById('modal_lname').value = button.getAttribute('data-lname');
      document.getElementById('modal_staff_id').value = button.getAttribute('data-staffid');
      document.getElementById('modal_email').value = button.getAttribute('data-email');
      document.getElementById('modal_phone').value = button.getAttribute('data-phone');
      document.getElementById('modal_address').value = button.getAttribute('data-address');
      document.getElementById('modal_company_id').value = button.getAttribute('data-company');
  });
</script>

<?php if(isset($_GET['msg'])): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let msg = "<?= $_GET['msg']; ?>";

let config = {};

if(msg === "approved"){
    config = {
        icon: 'success',
        title: 'Approved!',
        text: 'User successfully approved and created.'
    };
}
else if(msg === "rejected"){
    config = {
        icon: 'warning',
        title: 'Rejected',
        text: 'Application has been rejected.'
    };
}
else if(msg === "already-approved"){
    config = {
        icon: 'info',
        title: 'Already Approved',
        text: 'This user was already approved before.'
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
