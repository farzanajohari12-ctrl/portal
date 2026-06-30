<?php
  // Include the header and sidebar files
  include('header.php');
  include('sidebar.php');

  // Include the database connection file
  include_once 'database/db.php';

  //  Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

?>
  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>Group of Applications</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Group of Applications</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- Group list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">List of Group</span></h5>

            <!-- Add Group Button -->
            <div style="text-align: right;">
              <a href="#add-group" type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add Group</a>
            </div>

            <!-- Group Table -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Group Name</th>
                  <th scope="col">Date</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetch groups from the database
                  $listg = mysqli_query($link, "SELECT * FROM groups ORDER BY group_id DESC");
                  $count = 0;

                  // Check if there are groups
                  if(mysqli_num_rows($listg) > 0){
                    while($row = mysqli_fetch_array($listg)){
                      $count++;
                    
                ?>
                <!-- Display group information in a table row -->
                <tr id="<?php echo $row['group_id'] ?>">
                  <th scope="row"><?php echo $count; ?></th>
                  <td><a href="list-user.php?group_id=<?php echo $row['group_id'] ?>"><?php echo $row['name'] ?></a></td>
                  <td>
                    <?php 
                      // Format the date
                      $originalDate = $row['date'];
                      $newDate = date("d M Y", strtotime($originalDate));

                      echo $newDate;
                    ?>
                  </td>
                  <td>
                    <!-- Edit Button -->
                    <a class="btn btn-success font-button" title="edit" data-bs-toggle="modal" data-bs-target="#basicModal<?php echo $row['group_id'] ?>" href="#"><i class="bi bi-pencil-square"></i></a>
                    
                    <!-- Applications Button -->
                    <a href="product-group.php?group_id=<?php echo $row['group_id'] ?>" title="application" class="btn btn-primary font-button">Applications</a>
                    
                    <!-- Delete Button -->
                    <input type="hidden" class="delete_id_value" value="<?php echo $row['group_id']; ?>">
                    <a href="javascript:void(0)" onClick="deletegroupproduct(<?php echo $row['group_id']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax"><i class="bi bi-trash"></i></a>

                  </td>
                </tr>

                <!-- Include modal for updating group -->
                <?php include('group-update-modal.php'); ?>

                <?php
                    }
                  }else{
                    echo "0 results";
                  }
                ?>
                
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
        <div class="col-lg-12">
          <!-- Card for adding a group -->
          <div class="card">
            <div class="card-body">
              <h5 class="card-title" id="add-group">Add Group</h5>
              <!-- General Form Elements -->
              <form method="post" action="process.php">
                <!-- Group Name Input -->
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Group Name <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="text" name="gname" id="gname" pattern="[a-zA-Z\s]+" title="Please enter on alphabets only." class="form-control" required>
                  </div>
                </div>
               
                <!-- Date Input -->
                <div class="row mb-3">
                  <label for="inputDate" class="col-sm-2 col-form-label">Date <span class="required">*</span></label>
                  <div class="col-sm-10">
                    <input type="date" name="gdate" id="gdate" class="form-control" required>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="btn-add">Save Changes </button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->
            </div>
          </div>
        </div>
    </section>

    <section class="section">
      <div class="col-lg-12">
        <!-- Card for assigning users to groups -->
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Assign User to Group</h5>
            <!-- General Form Elements -->
            <form method="post" action="process.php">
              <?php
                // Fetch data for users and groups from the database
                $query1 = "SELECT * FROM groups";
                $result1 = mysqli_query($link, $query1);

                $query2 = "SELECT * FROM user ORDER BY username ASC";
                $result2 = mysqli_query($link, $query2);
              
              ?>

              <!-- User Selection Dropdown -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">User <span class="required">*</span></label>
                <div class="col-sm-10">
                  <select multiple required style="width: 100% !important;" class="form-select" id="users[]" name="users[]" aria-label="Default select example" required>
                    <?php while($row2 = mysqli_fetch_array($result2)):;?>
                      <option value="<?php echo $row2['id'];?>"><?php echo $row2['username']; ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>

              <!-- Group Selection Dropdown -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Group <span class="required">*</span></label>
                <div class="col-sm-10">
                  <select multiple style="width: 100% !important;" class="form-select" id="groups[]" name="groups[]" aria-label="Default select example" required>
                    <?php while($row1 = mysqli_fetch_array($result1)):;?>
                      <option value="<?php echo $row1['group_id'];?>"><?php echo $row1['name']; ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label"></label>
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary" name="btn-add-userg">Save Changes </button>
                </div>
              </div>

            </form><!-- End General Form Elements -->
          </div>
        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?php
  // Include the footer file to display the footer content
  include('footer.php');
?>

  <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> -->
  <!-- Get date before today date -->
  <script>
    $(function(){
      var dtToday = new Date();

      var month = dtToday.getMonth() + 1;
      var day = dtToday.getDate();
      var year = dtToday.getFullYear();
      if(month < 10)
        month = '0' + month.toString();
      if(day < 10)
        day = '0' + day.toString();

      var minDate= year + '-' + month + '-' + day;

      $('#gdate').attr('min', minDate);
    });
  </script>

  <!-- search selected option -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

  <!-- Change selectboxes to selectize mode to be searchable -->
  <script>
    $(document).ready(function () {
      $("select").select2();
    });
  </script>

  <!-- javascript -->
  <script>
    jQuery(function() {

      $('.my-select2').each(function() {
        $(this).select2({
          theme: "bootstrap",
          dropdownParent: $(this).parent(), // fix select2 search input focus bug
        })
      })

      // fix select2 bootstrap modal scroll bug
      $(document).on('select2:close', '.my-select2', function(e) {
        var evt = "scroll.select2"
        $(e.target).parents().off(evt)
        $(window).off(evt)
      })

    })
  </script>



