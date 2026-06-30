<?php
  // Include the database connection, header, sidebar, define file
  require_once 'database/db.php';
	include('header.php');
  include('sidebar.php');
	include('define.php');
	
	
  // Check if the user is logged in, if not then redirect him to login page
	if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  // Get user information
  $id = $_SESSION["id"];
  $status = $_SESSION['status'];
  $sql ="SELECT * FROM user WHERE id='".$id."' AND status='1'";
  $res = mysqli_query($link, $sql);
  $row=mysqli_fetch_array($res);
  $role = $row["role"];

  // Display sidebar based on the user's role
  if($role == "1"){
    include('sidebar.php');
  }else{
    // Handle other roles if needed
  }
	
?>

<?php
  // Display content based on the user's role
  if($role == "1"){
    ?>
      <!-- Main content for role admin -->
      <main id="main" style="background-color:#f9f9fb;" class="main">
        <section>
          <br>
          <!-- dashboard img -->
          <img src="<?php echo $dash_logo ?>" alt="img" class="img-fluid" style="width: 400px; display: block; margin-left: auto; margin-right: auto; margin-top: -30px;"/>
          
          
          <div class="pagetitle container-fluid">
            <h1>Your Applications</h1>
            <hr>
          </div><!-- End Page Title -->

          <div class="row">
            <!-- Display categories and products -->
            <?php
              $query = " select * from category WHERE c_name IS NOT NULL";
              $result = mysqli_query($link, $query);

              if(mysqli_num_rows($result) > 0){
              while ($data = mysqli_fetch_assoc($result)) {
                $c_id = $data['c_id'];
            ?>
              <div class="col-lg-12">
                <h5 style="text-align:left; margin-top:6px; margin-bottom: 6px;">
                <button class="bi bi-plus scorec round-button" size="large" data-id="<?php echo $c_id; ?>"></button> 
                <b><?php echo $data['c_name']; ?></b></h5>
              </div>

              <div class="row" id="appSection-<?php echo $c_id; ?>">
                <div class="row">
                  <?php
                    $query_run = " SELECT * from product JOIN category ON product.category_id=category.c_id WHERE category_id='$c_id'";
                    $resultss = mysqli_query($link, $query_run);

                    if(mysqli_num_rows($resultss) > 0){
                    while ($data_run = mysqli_fetch_assoc($resultss)) {

                      if($data_run['p_img']){
                        $img = "img/" . $data_run['p_img'];
                      }else{
                        $img = "img/category/default-img.png";
                      }

                  ?>
                
                  
                    <div class="col-lg-4">
                      <br>
                      <div class="card-body1">
                        
                        <div class="imgbox">
                          <div><img src="<?php echo $img; ?>" style="border-radius: 50%;" width="60px" height="60px">
                          </div>
                        </div>

                        <div class="content">
                          <a style="color: #000;" href="<?php echo $data_run['link']; ?>" target="_blank"> <h6><b><?php echo $data_run['p_name']; ?></b></h6>
                          <p style="text-align: justify; font-size: 11px;"><?php echo $data_run['description']; ?></p></a>
                        </div>
                    
                      </div>
                      <br>
                    </div>
                      
                  <?php
                      }
                    }else{
                      echo "You Don't have Any Product to Display.";
                      
                    }
                  ?>
                </div>
              </div>
              <br>

            <?php
              }
              }else{
                echo "You Don't have Any categories to Display.<br><br>";
              }
            ?>
          </div>

          <br><br><br><br><br><br><br><br><br><br><br><br><br><br>

      

        </section>
      </main><!-- End #main -->

    <?php
  }else if($role == "2"){
    ?>
      <!-- margin-left: 30px; -->
      <main id="main" style="background-color:#f9f9fb;">    
        <section>
          <br>
          <!-- dashboard img -->
          <img src="<?php echo $dash_logo ?>" alt="img" class="img-fluid" style="width: 400px; display: block; margin-left: auto; margin-right: auto; margin-top: -30px;"/>

          <div class="pagetitle">
            <h1>Your Applications</h1>
            <hr>
          </div><!-- End Page Title -->

          <div class="row">
            <!-- Display categories and products for role 2 -->
            <?php
              $query = " select * from category WHERE c_name IS NOT NULL";
              $result = mysqli_query($link, $query);

              if(mysqli_num_rows($result) > 0){
              while ($data = mysqli_fetch_assoc($result)) {
                $c_id = $data['c_id'];
            ?>
              <div class="col-lg-12">
                <h5 style="text-align:left; margin-top:6px; margin-bottom: 6px;">
                <button class="bi bi-plus scorec round-button" size="large" data-id="<?php echo $c_id; ?>"></button> 
                <b><?php echo $data['c_name']; ?></b></h5>
              </div>

              <div class="row " id="appSection-<?php echo $c_id; ?>">
                <div class="row">
                  <?php
                    $query_run = " SELECT * from product JOIN category ON product.category_id=category.c_id JOIN user_group ON user_group.product=product.p_id WHERE category_id='$c_id' AND userid='$id' GROUP BY product";
                    $resultss = mysqli_query($link, $query_run);

                    if(mysqli_num_rows($resultss) > 0){
                    while ($data_run = mysqli_fetch_assoc($resultss)) {

                    if($data_run['p_img']){
                      $img = "img/" . $data_run['p_img'];
                    }else{
                      $img = "img/category/default-img.png";
                    }

                  ?>
                  
                
                    <div class="col-lg-4">
                      <br>
                      <div class="card-body1">
                        
                        <div class="imgbox">
                          <div><img src="<?php echo $img; ?>" style="border-radius: 50%;" width="60px" height="60px">
                          </div>
                        </div>

                        <div class="content">
                          <a style="color: #000;" href="<?php echo $data_run['link']; ?>" target="_blank"> <h6><b><?php echo $data_run['p_name']; ?></b></h6>
                          <p style="text-align: justify; font-size: 11px;"><?php echo $data_run['description']; ?></p></a>
                        </div>
                    
                      </div>
                      <br>

                    </div>

                  <?php
                    }
                    }else{
                    echo "You Don't have Any Product to Display.";
                    
                    }
                  ?>
                </div>
              </div>
            

            <?php
              }
              }else{
              echo "You Don't have Any categories to Display.<br><br>";
              }
            ?>
          </div>
          <br><br><br><br><br><br><br><br><br><br><br><br><br><br>

        </section>
      </main><!-- End #main -->

    <?php
  }
?>

<?php
  // Include the footer
  include('footer.php');
?>
  
  