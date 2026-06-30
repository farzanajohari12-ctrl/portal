<?php
  // Include the header, sidebar, database connection file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';
	
  // Set the domain URL variable
	$domainURL = "https://sso.nfcc.gov.my/";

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
        // Retrieve the user_id from the URL parameter
        $user_id = $_GET['user_id'];

        // Fetch data from the database using a JOIN operation
        $sql = mysqli_query($link, "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE id='$user_id'");
        $row = mysqli_fetch_array($sql);

      ?>
      <!-- Display the staff ID from the fetched database row as the page title -->
      <h1><?php echo $row['staffid_f1'] ?></h1>
      <nav>
        <!-- Breadcrumb navigation -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active"><a href="user.php">User</a></li>
          <li class="breadcrumb-item active">Applications</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- Application list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">List Applications</span></h5>
            <?php
              // Retrieve the user_id from the URL parameter
              $userid = $_GET['user_id'];
              // Execute a SQL query to fetch data from the user_product table based on the user ID
              $sql = mysqli_query($link, "SELECT * FROM user_product WHERE userid = '$userid'");
              $row = mysqli_fetch_array($sql);
            ?>
            <!-- Hidden input field within an HTML form -->
            <input type="hidden" name="userss" id="userss" value="<?= $userid; ?>">
    
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th></th>
                  <th scope="col">Applications</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Retrieve the user_id from the URL parameter
                  $userid = $_GET['user_id'];

                  // Execute a SQL query to fetch data from the user_product and product tables based on user ID
                  $listp = mysqli_query($link, "SELECT * FROM user_product JOIN product ON user_product.product_id=product.p_id WHERE userid='$userid' AND product_id IS NOT NULL GROUP BY product_id");
                  $count = 0; // Initialize a count variable

                  // Check if there are rows in the result set
                  if(mysqli_num_rows($listp) > 0){
                    // Loop through the result set and fetch each row
                    while($row = mysqli_fetch_array($listp)){
                      $count++; // Increment the count variable
                      $img = "/img/" . $row['p_img']; // Construct the image path based on the fetched row data
                    
                ?>
                <tr>
                  <th scope="row"><?php echo $count; ?></th>
                  <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="max-width: 60px;"></td>
                  <td><?php echo $row['p_name'] ?></td>
                  <td>
                    <input type="hidden" class="delete_id_value_p" value="<?php echo $row['up_id']; ?>">
                    <a href="javascript:void(0)" onClick="deleteproductuser(<?php echo $row['product_id']; ?>,<?php echo $row['userid']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_p"><i class="bi bi-trash"></i></a>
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
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Applications</h5>
              <!-- General Form Elements -->
              <form method="post" action="process.php">

                <?php
                  // Retrieve the user_id from the URL parameter
                  $userid = $_GET['user_id'];

                  // Query to fetch data from the user table based on user ID
                  $select1 ="SELECT * FROM user WHERE id='$userid'";
                  $sql1 = mysqli_query($link, $select1);
                  $row1 = mysqli_fetch_assoc($sql1);   // Fetch a row of data from the result set

                  $form_id_p = $row1['form_userid'];  // Extract the form_userid from the fetched row

                  // Query to fetch data from the user_product table based on user ID
                  $sql = mysqli_query($link, "SELECT * FROM user_product WHERE userid = '$userid'");
				 
                  // Initialize an array to store product IDs
                  $array_inserted = array();

                  // Loop through the result set and fetch each row
                  while($datainserted = mysqli_fetch_array($sql))
                  {
                    // Add product_id to the array
                    $array_inserted[] = $datainserted['product_id'];
                  }
                ?>

                <input type="hidden" name="userss" id="userss" value="<?= $userid; ?>">
                <input type="hidden" name="form_id_p" id="form_id_p" value="<?= $form_id_p; ?>">

                <div class="row mb-3">
                  <legend class="col-sm-2 col-form-label">Application <span class="required">*</span></legend>
                  <div class="col-sm-10">
                    <div class="form-check">
                    <?php
                      // Query to fetch all products from the product table
                      $product_query = "SELECT * FROM product";
                      $query_run = mysqli_query($link, $product_query);

                      if(mysqli_num_rows($query_run) > 0){
                        // Loop through each product and generate a checkbox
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

                <!-- Submit button -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" value="save_changes" name="btn-add-product-new">Save Changes </button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->
            </div>
          </div>
        </div>
      </div>
    </section>
  

  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>