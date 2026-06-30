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

    <div class="pagetitle">
      <h1>List Product</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">List Product</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- Product list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">List Product</span></h5>

            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th></th>
                  <th scope="col">Product Name</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Extract group ID from the URL parameter 'group_id'
                  $groupid = $_GET['group_id'];

                  // SQL query to select data from multiple tables (user_group, product, groups) based on group ID and user ID
                  $listg = mysqli_query($link, "SELECT * FROM user_group JOIN product ON user_group.product=product.p_id JOIN groups ON groups.group_id=user_group.groupid WHERE userid='$id' IS NOT NULL GROUP BY product");
                  $count = 0; // Initialize a counter variable

                  // Check if there are any rows in the result set
                  if(mysqli_num_rows($listg) > 0){
                    // Loop through each row in the result set
                    while($row = mysqli_fetch_array($listg)){
                      $count++;  // Increment the counter

                      // Construct the image URL based on the product's image filename
                      $img = "./img/" . $row['p_img'];
                    
                ?>
                  <tr id="<?php echo $row['p_id'] ?>">
                    <th scope="row"><?php echo $count; ?></th>
                    <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="max-width: 60px;width: calc(100% - 50px);display: block;margin-left: auto;margin-right: auto;"></td>
                    <td><?php echo $row['p_name'] ?></td>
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

  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>

