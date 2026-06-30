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

    <!-- Start Page Title -->
    <div class="pagetitle">
      <?php
        // Retrieve the group_id from the URL parameter
        $groupid = $_GET['group_id'];
        // Execute a SQL query to fetch data from the groups table based on the group ID
        $sql = mysqli_query($link, "SELECT * FROM groups WHERE group_id = '$groupid'");
        // Fetch a row of data from the result set
        $row = mysqli_fetch_array($sql);
      ?>

      <!-- Display the group name as the page title -->
      <h1><?php echo $row['name'] ?></h1>

      <nav>
        <!-- Breadcrumb navigation -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active"><a href="group-product.php">List of Group</a></li>
          <li class="breadcrumb-item active">Application</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- List of application -->
    <section>
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">Application</span></h5>
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th></th>
                  <th scope="col">Application</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php

                  // Retrieve the group_id from the URL parameter
                  $groupid = $_GET['group_id'];

                  // Execute a SQL query to fetch data from the group_product and product tables based on group ID
                  $result = mysqli_query($link, "SELECT * FROM group_product JOIN product ON group_product.product=product.p_id WHERE groupid='$groupid' AND product IS NOT NULL GROUP BY product");
                  $count = 0; // Initialize a count variable

                  // Check if there are rows in the result set
                  if(mysqli_num_rows($result) > 0){
                  // Loop through the result set and fetch each row
                  while($rowu = mysqli_fetch_array($result)){
                      $count++; // Increment the count variable
                      $img = "./img/" . $rowu['p_img']; // Construct the image path based on the fetched row data
                    
                ?>
                  <tr>
                    <th scope="row"><?php echo $count; ?></th>
                    <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="max-width: 60px;"></td>
                    <td><?php echo $rowu['p_name'] ?></td>
                    <td>
                      <input type="hidden" class="delete_id_value_group_p" value="<?php echo $rowu['ug_id']; ?>">
                      <a href="javascript:void(0)" onClick="deleteproductGroup(<?php echo $rowu['product']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_group_p"><i class="bi bi-trash"></i></a>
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

    <section class="section">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add Application</h5>

            <!-- General Form Elements -->
            <form method="post" action="process.php">
              <?php
                // Retrieve the group_id from the URL parameter
                $groupid = $_GET['group_id'];

                // Execute a SQL query to fetch data from the group_product table based on the group ID
                $sql = mysqli_query($link, "SELECT * FROM group_product WHERE groupid = '$groupid'");

                // Initialize an array to store product IDs
                $array_inserted = array();

                // Loop through the result set and fetch each row
                while($datainserted = mysqli_fetch_array($sql))
                {
                  // Add product_id to the array
                  $array_inserted[] = $datainserted['product'];
                }

              ?>

              <!-- Hidden input field within an HTML form to store the group ID -->
              <input type="hidden" name="groupidss" id="groupidss" value="<?= $groupid; ?>">

              <div class="row mb-3">
                <legend class="col-sm-2 col-form-label">Application <span class="required">*</span></legend>
                <div class="col-sm-10">
                  <div class="form-check">
                    <?php
                      // Query to fetch all products from the product table
                      $product_query = "SELECT * FROM product";
                      $query_run = mysqli_query($link, $product_query);

                      // Loop through each product and generate a checkbox
                      if(mysqli_num_rows($query_run) > 0){
                        foreach($query_run as $product){
                          // Check if the product is in the array_inserted
                          if(in_array($product['p_id'],$array_inserted))
                          {
                            $style = "checked='checked'";
                          }
                          else
                          {
                            $style = "";
                          }
                          ?>
                            <!-- Generate a checkbox for each product -->
                            <input class="form-check-input" <?php echo $style; ?> type="checkbox" name="productlists[]" value="<?= $product['p_id']; ?>" /> <?= $product['p_name']; ?> <br/>
                          
                          <?php
                        }
                      }else{
                        echo "No record found";
                      }
                    ?>
                  </div>
                </div>
              </div>

              <!-- Submit button -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label"></label>
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary" name="btn-add-product-group">Save Changes </button>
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