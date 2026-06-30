<?php
  // Include the database connection, header, sidebar file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // code for updating user status based on form input
  if(isset($_POST['update_user_status'])){

    // Get user and user status from the POST data
    $user = $_POST['user'];
    $user_status = $_POST['user_status'];
  
    // Check if the user status is "Active"
    if($user_status == "Active"){
      // Update the user status to '1' and set 'user_status' to the provided value
      $query_run = mysqli_query($link, "UPDATE `user` SET `status` = '1', `user_status` = '$user_status' WHERE `form_userid` = '$user'") or die(mysqli_error());
      
      // Set session messages for successful status update
      $_SESSION['status'] = "Successfully update status!";
      $_SESSION['status_code'] = "success";
    }else{

      // Update the user status to '0' and set 'user_status' to the provided value
      $query_run = mysqli_query($link, "UPDATE `user` SET `status` = '0', `user_status` = '$user_status' WHERE `form_userid` = '$user'") or die(mysqli_error());
      
      // Set session messages for successful status update
      $_SESSION['status'] = "Successfully update status!";
      $_SESSION['status_code'] = "success";
    }
  }


?>
  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>1st Mical Solution Sdn Bhd</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Staff</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Section containing a list of staff with filtering options -->
    <section>
      <!-- User list card -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">

          <div class="card-body">
            <!-- Card title -->
            <h5 class="card-title">List of Staff</span></h5>

            <!-- Category filter dropdown -->
            <div class="category-filter">
              <select id="categoryFilter" class="form-control" style=" display: inline;
                width: 200px;
                margin-left: 25px; -webkit-appearance: listbox !important;">   
                <option value="">Show All</option>
                <option value="Active">Active</option>
                <option value="Resigned">Resigned</option>
                <option value="Terminated">Terminated</option>       
              </select>
            </div>

            <!-- Staff table -->
            <table id="filterTable" class="table">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Staff ID</th>
                  <th scope="col">Username</th>
                  <th scope="col">Full Name</th>
                  <th scope="col">Designation</th>
                  <th scope="col">Mobile</th>
                  <th scope="col">Email</th>
                  <th scope="col">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetch data from the database
                  $result = mysqli_query($link, "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 JOIN form_2 ON form_2.user_id_f2=user.form_userid WHERE companyidd = '3' ORDER BY staffid_f1 ASC");
                  $count = 0;

                  while($rowu = mysqli_fetch_array($result)){
                    $array_inserted = array();
                      $count++;

                      // Determine user status and set badge color
                      if($rowu['user_status'] == "Active"){
                        $user_status = '<p class="badge rounded-pill bg-success">Active</p>';
                      }else if($rowu['user_status'] == "Terminated"){
                        $user_status = '<p class="badge rounded-pill bg-danger">Terminated</p>';
                      }else if($rowu['user_status'] == "Resigned"){
                        $user_status = '<p class="badge rounded-pill bg-warning">Resigned</p>';
                      }else if($rowu['user_status'] == "Inactive"){
                        $user_status = '<p class="badge rounded-pill bg-danger">Inactive</p>';
                      }
                    
                ?>
                <tr>
                  <!-- Staff details -->
                  <td scope="row"><?php echo $count; ?></td>
                  <td><a href="employee-detail.php?user=<?php echo $rowu['form_userid']; ?>"><?php echo $rowu['staffid_f1'] ?></a></td>
                  <td><?php echo $rowu['username'] ?></td>
                  <td><?php echo $rowu['name'] ?> <?php echo $rowu['lastname'] ?></td>
                  <td><?php echo $rowu['designation_f2'] ?></td>
                  <td><?php echo $rowu['phone'] ?></td>
                  <td><?php echo $rowu['email'] ?></td>
                  <td><?php echo $user_status; ?></td>
                </tr>

                  <!-- Basic Modal update-->
                  <div class="modal fade" id="basicModal<?php echo $rowu['form_userid'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <!-- Modal content -->
                      <div class="modal-content">
                          <!-- Modal header -->
                          <div class="modal-header">
                            <!-- Modal title -->
                            <h5 class="modal-title">Edit User Status</h5>
                          
                            <!-- Close button -->
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>

                          <!-- Modal body -->
                          <div class="modal-body">

                          <!-- General Form Elements -->
                          <form method="post" action="#">

                            <!-- Hidden input to store the user ID -->
                            <input type="hidden" value="<?php echo $rowu['form_userid']; ?>" id="user" name="user">

                            <div class="row mb-3">
                              <!-- Status label and dropdown -->
                              <label for="inputText" class="col-sm-3 col-form-label">Status <span class="required">*</span></label>
                              <div class="col-sm-9">
                                <!-- Dropdown for selecting user status -->
                                <select class="form-control" name="user_status" id="user_status" required>
                                    <?php
                                      // Generate options based on current user status
                                      if($rowu['user_status'] == "Active"){
                                        ?>
                                          <option value="<?php echo $rowu['user_status']; ?>">Active</option>
                                          <option value="Resigned">Resigned</option>
                                          <option value="Terminated">Terminated</option>
                                        <?php
                                      }else if($rowu['user_status'] == "Terminated"){
                                        ?>
                                          <option value="<?php echo $rowu['user_status']; ?>">Terminated</option>
                                          <option value="Active">Active</option>
                                          <option value="Resigned">Resigned</option>
                                        <?php
                                      }else if($rowu['user_status'] == "Resigned"){
                                        ?>
                                          <option value="<?php echo $rowu['user_status']; ?>">Resigned</option>
                                          <option value="Active">Active</option>
                                          <option value="Terminated">Terminated</option>
                                        <?php
                                      }else{
                                        ?>
                                          <option value="Active">Active</option>
                                          <option value="Resigned">Resigned</option>
                                          <option value="Terminated">Terminated</option>
                                        <?php
                                      }
                                    ?>
                                    
                                </select>
                              </div>
                            </div>

                            <!-- Modal footer with close and save changes buttons -->
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              <button type="submit" name="update_user_status" class="btn btn-primary">Save changes</button>
                            </div>

                          </form><!-- End General Form Elements -->
                      </div>
                    </div>
                  </div>
                  <!-- End Basic Modal-->

                <?php
                  }
                ?>
                
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </main><!-- End #main -->



<?php
  // Include the footer
  include('footer.php');
?>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"
    integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

  <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

  
  <!-- filter by status user -->
  <script>
    $("document").ready(function () {

      $("#filterTable").dataTable({
        "searching": true
      });

      //Get a reference to the new datatable
      var table = $('#filterTable').DataTable();

      //Take the category filter drop down and append it to the datatables_filter div. 
      //You can use this same idea to move the filter anywhere withing the datatable that you want.
      $("#filterTable_filter.dataTables_filter").append($("#categoryFilter"));
      
      //Get the column index for the Category column to be used in the method below ($.fn.dataTable.ext.search.push)
      //This tells datatables what column to filter on when a user selects a value from the dropdown.
      //It's important that the text used here (Category) is the same for used in the header of the column to filter
      var categoryIndex = 0;
      $("#filterTable th").each(function (i) {
        if ($($(this)).html() == "Status") {
          categoryIndex = i; return false;
        }
      });

      //Use the built in datatables API to filter the existing rows by the Category column
      $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
          var selectedItem = $('#categoryFilter').val()
          var category = data[categoryIndex];
          if (selectedItem === "" || category.includes(selectedItem)) {
            return true;
          }
          return false;
        }
      );

      //Set the change event for the Category Filter dropdown to redraw the datatable each time
      //a user selects a new filter.
      $("#categoryFilter").change(function (e) {
        table.draw();
      });

      table.draw();
    });
  </script>
