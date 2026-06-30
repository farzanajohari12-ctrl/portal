<?php
    include('../header.php');
    include ('../');
    include('../sidebar.php');
    include_once '../database/db.php';


    //update status user
    if(isset($_GET["idU"]) && isset($_GET['status'])){

     
      $idU = $_GET['idU'];
      $status = $_GET['status'];

      $query_run = mysqli_query($link, "UPDATE `user` SET `role` = '$status' WHERE `id` = '$idU'") or die(mysqli_error());

      if($query_run){
          $_SESSION['status'] = "Data Saved Successfully";
          $_SESSION['status_code'] = "success";
          // header("location: user.php");
          // die();

      }else{
          $_SESSION['status'] = "Data Failed!";
          $_SESSION['status_code'] = "error";
          // header("location: user.php");

      }
  }

?>
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Fronix Sdn Bhd</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Staff</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
       <!-- user list -->
       <div class="col-12">
              <div class="card recent-sales overflow-auto">

                <div class="card-body">
                  <h5 class="card-title">List of Staff</span></h5>

                  <table id="myT" class="table datatable">
                    <thead>
                      <tr>
                       
                        <th scope="col">#</th>
                        <th scope="col">Username</th>
                        <th scope="col">Full Name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Email</th>
                        <!-- <th scope="col">Status</th> -->
                        <th scope="col">Form List</th>
                        <th scope="col">Action</th>
                        <!-- <th>Permission</th> -->
						
                      </tr>
                    </thead>
                    <tbody>
                      <?php

                        $result = mysqli_query($link, "SELECT * FROM user WHERE role = '2' AND companyidd = '1'");
                        $count = 0;

                       
                        while($rowu = mysqli_fetch_array($result)){
                          $array_inserted = array();
                            $count++;
                          
                      ?>
                      <tr>
                        <!-- <td style="font-size: 0px;"><?php echo $rowu['id'] ?></td> -->
                        <td scope="row"><?php echo $count; ?></td>
                        <td><?php echo $rowu['username'] ?></td>
                        <td><?php echo $rowu['name'] ?> <?php echo $rowu['lastname'] ?></td>
                        <td><?php echo $rowu['address'] ?><br>
                        <?php echo $rowu['city'] ?> <br> <?php echo $rowu['zip'] ?> <?php echo $rowu['state'] ?><br>
                        <?php echo $rowu['country'] ?>
                        </td>
                        <td><?php echo $rowu['phone'] ?></td>
                        <td><?php echo $rowu['email'] ?></td>
                        <td>
                          <ol>
                              <li style="font-size: 15px; line-height: 1.5em;"><a href="">Personal Details Form</a></li>
                              <li style="font-size: 15px; line-height: 1.5em;"><a href="">Asset Sign Off Form</a></li>
                              <li style="font-size: 15px; line-height: 1.5em;"><a href="">Asset Sign Off Aggrement Form</a></li>
                              <li style="font-size: 15px; line-height: 1.5em;"><a href="">Asset Sign Off Approval Form</a></li>
                          </ol>  
                        </td>
                      
                        <!-- <td>
                        <?php
                                if($rowu['status'] == 1){
                                  echo '<p class="badge rounded-pill bg-success"><a style="color: white;" href="status.php?id='.$rowu['id'].'&status=0">Active</a></p>';
                                     
                                }else{
                                 
                                  echo '<p class="badge rounded-pill bg-danger"><a style="color: white;" href="status.php?id='.$rowu['id'].'&status=1">Inactive</a></p>';
                                    
                                }
                            ?>
                        </td>
                        <td> -->
                          <!-- <a class="btn btn-success" title="edit" data-bs-toggle="modal" data-bs-target="#basicModal<?php echo $rowu['id'] ?>" href="#"><i class="bi bi-pencil-square"></i></a> -->
                          
                          <!-- <input type="hidden" class="delete_id_value_user" value="<?php echo $rowu['id']; ?>">
                          <a href="javascript:void(0)" title="delete" onClick="deleteusers(<?php echo $rowu['id']; ?>)" type="button" class="btn btn-danger delete_btn_ajax_user"><i class="bi bi-trash"></i></a> -->

                          <!-- <a href="product.php?user_id=<?php echo $rowu['id'] ?>" class="btn btn-primary" title="add applications">+Applications</a> -->

                        </td>
                        <!-- <td>
                        <select onchange="status_update(this.options[this.selectedIndex].value,'<?php echo $rowu['id'] ?>')" id="change" name="change" class="form-select status">
                          <?php 
                              if($rowu['role'] == "1"){
                              ?>
                                  <option value="<?php echo $rowu['role'] ?>">Admin</option>
                                  <option value="2">User</option>
                                 
                              <?php
                              } else if($rowu['role'] == "2"){
                                ?>
                                    <option value="<?php echo $rowu['role'] ?>">User</option>
                                    <option value="1">Admin</option>
                                  
                                <?php
                                } 
                          ?>
                        </select>
                        </td> -->
                        
                      
                      </tr>
                      <!-- <?php include('user-update-modal.php'); ?> -->

                      <?php
                        }
                        ?>
                      
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->
    </section>



  </main><!-- End #main -->

<?php
    include('../footer.php');
?>

