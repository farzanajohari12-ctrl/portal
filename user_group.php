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

  // Add user group
  if(isset($_POST['btn-add-userug'])){
    $groups = $_POST['groups'];
    $users = $_GET['user_id'];
    $form_id_p = $_POST['form_id_p'];

    foreach($groups as $item){

      $select_p = "SELECT * FROM group_product WHERE groupid = '$item'";
      $query_select = mysqli_query($link, $select_p);

      while($row = mysqli_fetch_array($query_select)){
        // Fetch product information
        $productss = $row['product'];

        // Insert into user_group table
        $query = "INSERT INTO user_group (userid, groupid, product, up_id1, form_id_gp) VALUES ('$users', '$item', '$productss', '0', '$form_id_p')";
        $query_run = mysqli_query($link, $query);

        // Handle success or failure
        if($query_run){
          $_SESSION['status'] = "Data Saved Successfully !";
          $_SESSION['status_code'] = "success";
          header("location: user_group.php");
        }else{
          $_SESSION['status'] = "Data Failed!";
          $_SESSION['status_code'] = "error";
          header("location: user_group.php");
        }

      }
    }

    // product in groups not exits
    foreach($groups as $item){
      // Insert into user_group table without product
      $query = "INSERT INTO user_group (userid, groupid, product, up_id1, form_id_gp) VALUES ('$users', '$item', NULL, '0', '$form_id_p')";
      $query_run = mysqli_query($link, $query);

      // Handle success or failure
      if($query_run){
        $_SESSION['status'] = "Data Saved Successfully !";
        $_SESSION['status_code'] = "success";
        header("location: group-product.php");
      }else{
        $_SESSION['status'] = "Data Failed!";
        $_SESSION['status_code'] = "error";
        header("location: group-product.php");

      }
    }  
  }

?>

  <main id="main" class="main">

    <div class="pagetitle">
      <?php
        // Retrieve the 'user_id' from the URL parameter
        $user_id = $_GET['user_id'];

        // Perform a SQL query to fetch data from 'user' and 'form_1' tables
        $sql = mysqli_query($link, "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE id='$user_id'");
        $row = mysqli_fetch_array($sql);

      ?>
      <h1><?php echo $row['staffid_f1'] ?></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item "><a href="user.php">User</a></li>
          <li class="breadcrumb-item active"><a href="#">User Group</a></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- group list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">User Group</span></h5>
            <?php
              // Retrieve the 'user_id' from the URL parameter
              $userid = $_GET['user_id'];

              // Perform a SQL query to fetch data from 'user_product' table where 'userid' matches the provided 'user_id'
              $sql = mysqli_query($link, "SELECT * FROM user_product WHERE userid = '$userid'");
              $row = mysqli_fetch_array($sql);
            ?>

            <!-- Create a hidden input field to store the 'userid' value -->
            <input type="hidden" name="userss" id="userss" value="<?= $userid; ?>">
          
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Group Name</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Retrieve the 'user_id' from the URL parameter
                  $userid = $_GET['user_id'];

                  // Perform a SQL query to fetch data from 'user_group' and 'groups' tables
                  // where 'userid' matches the provided 'user_id' and group data is grouped by 'groupid'
                  $listp = mysqli_query($link, "SELECT * FROM user_group JOIN groups ON user_group.groupid=groups.group_id WHERE userid='$userid' GROUP BY groupid");
                  $count = 0; // Initialize a counter variable

                  // Check if there are rows in the result set
                  if(mysqli_num_rows($listp) > 0){
                    // Loop through the result set and fetch data
                    while($row = mysqli_fetch_array($listp)){
                      $count++; // Increment the counter
                ?>
                <tr>
                  <th scope="row"><?php echo $count; ?></th>
                  <td><?php echo $row['name'] ?></td>
                  <td>
                    <input type="hidden" class="delete_id_value_gu" value="<?php echo $row['groupid']; ?>">
                    <a href="javascript:void(0)" onClick="deleteusergroup(<?php echo $row['groupid']; ?>,<?php echo $row['userid']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_gu font-button"><i class="bi bi-trash"></i></a>
                  </td>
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

    <section>
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add Groups</h5>
            <!-- General Form Elements -->
            <form method="post" action="">
              <?php
                // Retrieve the 'user_id' from the URL parameter
                $userid = $_GET['user_id'];

                // Perform a SQL query to fetch data from 'user' table where 'id' matches the provided 'user_id'
                $select1 ="SELECT * FROM user WHERE id='$userid'";
                $sql1 = mysqli_query($link, $select1);
                $row1 = mysqli_fetch_assoc($sql1);

                // Extract the 'form_userid' from the fetched data
                $form_id_p = $row1['form_userid'];

                // Perform another SQL query to fetch data from the 'groups' table
                $query1 = "SELECT * FROM groups";
                $result1 = mysqli_query($link, $query1);
              ?>

              <!-- Hidden input fields to store values for further processing -->
              <input type="hidden" id="users" name="users" value="<?php echo $user_id; ?>">
              <input type="hidden" name="form_id_p" id="form_id_p" value="<?= $form_id_p; ?>">
            
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Group <span class="required">*</span></label>
                <div class="col-sm-10">
                  <select multiple style="width: 100% !important;" class="form-select" id="groups[]" name="groups[]" aria-label="Default  select example" required>
                    <?php while($row1 = mysqli_fetch_array($result1)):;?>
                    <option value="<?php echo $row1['group_id'];?>"><?php echo $row1['name']; ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>         
              
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label"></label>
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary" name="btn-add-userug">Save Changes </button>
                </div>
              </div>

            </form><!-- End General Form Elements -->
          </div>
        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>

  <!-- search selected option -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

  <script>
    $(document).ready(function () {
    //change selectboxes to selectize mode to be searchable
      $("select").select2();
    });
  </script>