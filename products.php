<?php
  // Include header, sidebar, database conncection file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // Session data
  $id = $_SESSION["id"];

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

?>

  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>Applications</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Applications</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">Your Group</span></h5>
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Group Name</th>
                  <th scope="col">Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php

                  $listg = mysqli_query($link, "SELECT * FROM user_group JOIN groups ON user_group.groupid=groups.group_id WHERE userid='$id' GROUP BY groupid");
                  $count = 0;

                  if(mysqli_num_rows($listg) > 0){
                    // If there are rows in the result set, enter the loop
                    while($row = mysqli_fetch_array($listg)){
                      $count++; // Increment the count variable
                    
                ?>
                  <tr>
                    <th scope="row"><?php echo $count; ?></th>
                    <td><?php echo $row['name'] ?></td>
                    <td>
                      <?php 
                        // Convert the date format
                        $originalDate = $row['date'];
                        $newDate = date("d M Y", strtotime($originalDate));

                        echo $newDate;
                      ?>
                    </td>
                    <td><a href="view-product.php?group_id=<?php echo $row['groupid'] ?>" class="btn btn-primary">View Applications</a></td>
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
      <!-- Product list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <h5 class="card-title">Your Applications</span></h5>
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
                  // Execute a SQL query to fetch data from the user_group and product tables based on user ID and other conditions
                  $listg = mysqli_query($link, "SELECT * FROM user_group JOIN product ON user_group.product=product.p_id WHERE userid='$id' AND groupid='' AND product IS NOT NULL GROUP BY product");
                  
                  // Initialize a count variable
                  $count = 0;
                  
                  // Check if there are rows in the result set
                  if(mysqli_num_rows($listg) > 0){
                    // Loop through the result set and fetch each row
                    while($row = mysqli_fetch_array($listg)){
                      $count++; // Increment the count variable
                      $img = "./img/" . $row['p_img'];  // Construct the image path based on the fetched row data
                    
                ?>
                  <!-- Table row for each product -->
                  <tr>
                    <th scope="row"><?php echo $count; ?></th>
                    <!-- Display product image -->
                    <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="max-width: 60px;width: calc(100% - 50px);display: block;margin-left: auto;margin-right: auto;"></td>
                    <!-- Display product name -->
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