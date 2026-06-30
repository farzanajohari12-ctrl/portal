<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  // Retrieving user session ID and form_userid
  $id = $_SESSION["id"];
  $user = $_SESSION['form_userid'];

  // Query to fetch user details based on ID
  $sql ="SELECT * FROM user WHERE id='".$id."'";
  $res = mysqli_query($link, $sql);
  $row=mysqli_fetch_array($res);  // Fetching user details into $row variable
  $role = $row["role"]; // Retrieving user role from fetched details
?>

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Notification</h1>
    <nav>
      <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="awaiting-approval.php">Notification List</a></li>
        <li class="breadcrumb-item active">Notification</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <!-- Check the role of the user and display notifications accordingly -->
  <?php
    if($role=="1"){ // Display notifications for users with role 1 (assuming admin)
      ?>
        <!-- Section for Admin Notifications -->
        <section class="section">
          <div class="row">
            <div class="col-lg-12">

              <div class="card">
                <div class="card-body">
                  <!-- Clear All Button -->
                  <a href="notification-clear.php" style="position: absolute;
                  right: 12px;
                  top: 12px">Clear All</a><br>
                  
                  <!-- Table for displaying notifications -->
                  <table class="table">
                    <?php
                      // Query notifications for admins
                      $nty = mysqli_query($link, "SELECT * FROM notification WHERE status='0' AND title='2' ORDER BY nty_id DESC");
                      $count = 0;

                      if(mysqli_num_rows($nty) > 0){
                        while($row = mysqli_fetch_array($nty)){
                          $count++;

                          // Checking title to determine the type of notification
                          if($row['title'] == "2"){
                            $title = "Awaiting Approval";
                            
                          }else if($row['title'] == "1"){
                            $title = "Approved";
                          }
                        
                        
                    ?>
                    <tbody>
                      <tr>
                        <th scope="row"><?php $count; ?></th>

                        <td> 
                          <a href="status-update.php?id=<?php echo $useridform; ?>">
                            <?php
                              // Displaying notification details based on title
                              if($row['title'] == "2"){ // Awaiting Approval
                                ?>
                                <div>
                                  <h4 style="color: #000 !important;"><i class="bi bi-exclamation-circle text-warning"></i> <?php echo $title; ?></h4>
                                  <p>Staff ID: <?php echo $row['staff_id']; ?><br>
                                    Date Submitted: <?php echo $row['date_submitted']; ?></p>
                                </div>
                                <?php
                              }else if($row['title'] == "1"){ // Approved
                                ?>
                                <div>
                                    <h4 style="color: #000 !important;"><i class="bi bi-check-circle text-success"></i> <?php echo $title; ?></h4>
                                    <p>Staff ID: <?php echo $row['staff_id']; ?><br>
                                      Date Approved: <?php echo $row['date_submitted']; ?></p>
                                </div>
                                <?php
                              }
                            ?>
                          </a>
                        </td>
                        
                      </tr>

                      <?php
                        }
                      }else{
                        echo "You have 0 notifications";
                      }
                      ?>
                    </tbody>

                  </table>
                  <!-- End Table for notifications -->

                </div>
              </div>

            </div>

            
          </div>
        </section>
        <!-- End Section for Admin Notifications -->
      <?php
    }else if($role == "2"){ // Display notifications for users with role 2 (assuming user)
      ?>
        <!-- Section for User Notifications -->
        <section class="section">
          <div class="row">
            <div class="col-lg-12">

              <div class="card">
                <div class="card-body">
                  <!-- Clear All Button -->
                  <a href="notification-clear-user.php" style="position: absolute;
                  right: 12px;
                  top: 12px">Clear All</a><br>
                  
                    <!-- Table for displaying notifications -->
                    <table class="table">
                      <?php
                        // Query notifications for users
                        $nty = mysqli_query($link, "SELECT * FROM notification WHERE status='0' AND user_id_form='$user' ORDER BY nty_id DESC");
                        $count = 0;

                        if(mysqli_num_rows($nty) > 0){
                          while($row = mysqli_fetch_array($nty)){
                            $count++;

                            // Checking title to determine the type of notifica
                            if($row['title'] == "2"){
                              $title = "Awaiting Approval";
                              
                            }else if($row['title'] == "1"){
                              $title = "Approved";
                            }
                          
                          
                      ?>
                      <tbody>
                        <tr>
                          <th scope="row"><?php $count; ?></th>

                          <td> 
                            <a href="status-update.php?id=<?php echo $useridform; ?>">
                              <?php
                                // Displaying notification details based on title
                                if($row['title'] == "2"){ // Awating Approval
                                  ?>
                                  <div>
                                    <h4 style="color: #000 !important;"><i class="bi bi-exclamation-circle text-warning"></i> <?php echo $title; ?></h4>
                                    <p>Staff ID: <?php echo $row['staff_id']; ?><br>
                                      Date Submitted: <?php echo $row['date_submitted']; ?></p>
                                  </div>
                                  <?php
                                }else if($row['title'] == "1"){ // Approved
                                  ?>
                                  <div>
                                      <h4 style="color: #000 !important;"><i class="bi bi-check-circle text-success"></i> <?php echo $title; ?></h4>
                                      <p>Staff ID: <?php echo $row['staff_id']; ?><br>
                                        Date Approved: <?php echo $row['date_submitted']; ?></p>
                                  </div>
                                  <?php
                                }
                              ?>
                            </a>
                          </td>
                        </tr>

                        <?php
                            }
                          }else{
                            echo "You have 0 notifications";
                          }
                        ?>

                      </tbody>
                    </table>
                    <!-- End Table for notifications -->
                </div>
              </div>

            </div>

            
          </div>
        </section>
        <!-- End Section for User Notifications -->
      <?php
    }
  ?>
  

</main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>

