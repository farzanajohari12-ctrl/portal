<?php
  // Include header, sidebar, database connection file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

?>

  <main id="main" class="main">

    <!-- Page Title Section -->
    <div class="pagetitle">
      <?php
        // Fetching group information based on group_id from the URL
        $groupid = $_GET['group_id'];
        $sql = mysqli_query($link, "SELECT * FROM groups WHERE group_id = '$groupid'");
        $row = mysqli_fetch_array($sql);
      ?>
      <!-- Displaying group name -->
      <h1><?php echo $row['name'] ?></h1>

      <!-- Breadcrumb navigation -->
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active"><a href="group-product.php">Group of Applications</a></li>
          <li class="breadcrumb-item active">Group</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Section for displaying applications associated with the group -->
    <section>
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">Applications</span></h5>
            <!-- Table displaying applications -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th></th>
                  <th scope="col">Applications</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetching applications associated with the group
                  $groupid = $_GET['group_id'];
                  $result = mysqli_query($link, "SELECT * FROM group_product JOIN product ON group_product.product=product.p_id WHERE groupid='$groupid' AND product IS NOT NULL GROUP BY product");
                  $count = 0;

                  if(mysqli_num_rows($result) > 0){
                  while($rowu = mysqli_fetch_array($result)){
                    $count++;
                    $img = "./img/" . $rowu['p_img'];
                    
                ?>
                <tr>
                  <th scope="row"><?php echo $count; ?></th>
                  <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="width: 40px; height: 40px;"></td>
                  <td><?php echo $rowu['p_name'] ?></td>
                </tr>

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

    <!-- Section for adding applications to the group (hidden) -->
    <section class="section" style="display:none;">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Applications</h5>
              <!-- Form for adding applications to the group -->
              <form method="post" action="process.php">

                <?php
                  // Fetching group information based on group_id from the URL
                  $groupid = $_GET['group_id'];
                  $sql = mysqli_query($link, "SELECT * FROM user_group WHERE groupid = '$groupid'");
                  $row = mysqli_fetch_array($sql);
                ?>

                <!-- Hidden input field for passing group ID -->
                <input type="hidden" name="groupidss" id="groupidss" value="<?= $groupid; ?>">\

                <!-- Field for selecting applications -->
                <div class="row mb-3">
                  <legend class="col-sm-2 col-form-label">Applications</legend>
                  <div class="col-sm-10">
                    <div class="form-check">
                      <?php
                        // Fetching available applications
                        $product_query = "SELECT * FROM product";
                        $query_run = mysqli_query($link, $product_query);

                        if(mysqli_num_rows($query_run) > 0){
                          foreach($query_run as $product){
                            ?>
                              <input class="form-check-input" type="checkbox" name="productlists[]" value="<?= $product['p_id']; ?>" /> <?= $product['p_name']; ?> <br/>
                            <?php
                          }
                        }else{
                          echo "No record found";
                        }
                      ?>
                      
                    </div>
                  </div>
                </div>

                <!-- Submit button for adding applications -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="btn-add-product-group">Save Changes </button>
                  </div>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Section for displaying a list of users in the group -->
    <section>
      <!-- user list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">List of User</span></h5>
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Username</th>
                  <th scope="col">Name</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetching users in the group
                  $groupid = $_GET['group_id'];
                  $result = mysqli_query($link, "SELECT * FROM user JOIN user_group ON user.id=user_group.userid WHERE groupid='$groupid' GROUP BY userid");
                  $count = 0;

                  while($rowu = mysqli_fetch_array($result)){
                      $count++;
                    
                ?>
                  <tr>
                    <th scope="row"><?php echo $count; ?></th>
                    <td><?php echo $rowu['username'] ?></td>
                    <td><?php echo $rowu['name'] ?> <?php echo $rowu['lastname'] ?></td>
                    <td>
                      <!-- Delete button for removing user from the group -->
                      <input type="hidden" class="delete_id_value_user_group" value="<?php echo $groupid; ?>">
                      <a href="javascript:void(0)" title="delete" onClick="deleteusers(<?php echo $groupid; ?>)" type="button" class="btn btn-danger delete_btn_ajax_user_group font-button"><i class="bi bi-trash"></i></a>	
                    </td>
                  </tr>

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
  // Include footer file
  include('footer.php');
?>