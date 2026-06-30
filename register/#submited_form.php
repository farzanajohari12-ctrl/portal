<?php

  // Include database connection, header file
  require_once "../database/db.php";
  include 'header-login.php';

  // create new user (public register)
  $reg_err = "";
  //  $username_err= "";
  $user = $_GET['user'];
?>

                <div class="card">
                  <div class="card-body card-register">
                    <br>

                    <h4 class="mb-2">Form Submited:</h4>
                    <p class="mb-4">1. Personal Details Form<a href="personal_detail.php?user=<?php echo $user; ?>"> [Edit]</a></p>
                    <p class="mb-4">2. PTB Form<a href="PTB_form.php?user=<?php echo $user; ?>"> [Edit]</a></p>
                    <p class="mb-4">3. Asset Sign Off Form<a href="asset_sign_off_form.php?user=<?php echo $user; ?>"> [Edit]</a></p>
                    <p class="mb-4">4. Asset Sign Off Agreement Form<a href="asset_sign_off_agreement.php?user=<?php echo $user; ?>"> [Edit]</a></p>
                    <hr>
                  
                    <p style="color: red;">**Make sure you ACKNOWLEDGE this form and have successfully submitted all forms !</p>
                    <br>
                    
                    <form id="form" class="mb-3" action="submit_register_form.php" enctype="multipart/form-data" method="POST">

                      <?php
                        // Select data from 'form_1' table based on 'user_id_f1'
                        $select_form_1 ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                        $sql1 = mysqli_query($link, $select_form_1);  // Execute the SQL query
                        $rowform1 = mysqli_fetch_assoc($sql1);  // Fetch the first row of the result set as an associative array

                        // Select data from 'register' and 'company' tables using a JOIN clause
                        // The JOIN is performed on 'company_id' in 'register' and 'c_id' in 'company' where 'user_id' matches the specified user
                        $select_register ="SELECT * FROM register JOIN company ON register.company_id=company.c_id WHERE user_id='$user'";
                        $sql111 = mysqli_query($link, $select_register);
                        $row11 = mysqli_fetch_assoc($sql111); // Fetch the first row of the result set as an associative array

                      ?>

                      <div class="mb-3">
                        <?php
                          // Retrieve user ID from the GET parameters
                          $user = $_GET['user'];

                          // Select data from 'register' table where 'user_id' matches the specified user
                          $select1 ="SELECT * FROM register WHERE user_id='$user'";
                          $sql1 = mysqli_query($link, $select1);  // Execute the SQL query
                          $row1 = mysqli_fetch_assoc($sql1);  // Fetch the first row of the result set as an associative array

                          // Check the 'company_id' in the fetched data and set the corresponding handbook file path
                          if($row1['company_id'] == "1"){
                            $fileeh = "../register/fronix HR (Employee) Group Handbook.pdf";
                          }else if($row1['company_id'] == "2"){
                            $fileeh = "../register/intralogyc HR (Employee) Group Handbook v1.pdf";
                          }else if($row1['company_id'] == "3"){
                            $fileeh = "../register/intralogyc HR (Employee) Group Handbook v1.pdf";
                          }
                            
                        ?>
                        <!-- Embed an iframe to display the handbook PDF with the specified file path -->
                        <iframe src="<?php echo $fileeh; ?>" width="100%" height="960px"></iframe>
                      
                      </div>
                      
                      <h6><b>ACKNOWLEDGMENT</b></h6>

                      <input type="checkbox" id="check" name="check" value="1" required> I have read the company <b>handbook</b> and agreed to the company <b>policies</b>. 
                      <br><br>
                      <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['firstname_f1']; ?>" id="username" name="username">
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['staffid_f1']; ?>" id="staffid_f1" name="staffid_f1">
                      <input type="hidden" class="form-control" value="$2y$10$pawbK1EEgqVzAkiRqKK/DuArI/LKYvnqtR12VRGAF42xLFvdKttki" id="password" name="password">   
                      <!-- F$b1l$b@123 -->
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['firstname_f1']; ?>" id="firstname" name="firstname">
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['lastname_f1']; ?>" id="lastname" name="lastname">
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['address_f1']; ?>" id="address" name="address">
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['hp_f1']; ?>" id="phone" name="phone">
                      <input type="hidden" class="form-control" value="<?php echo $rowform1['emailc_f1']; ?>" id="email" name="email">
                      <input type="hidden" class="form-control" value="<?php echo $row11['company_id']; ?>" id="company_id" name="company_id">
                      <input type="hidden" class="form-control" value="<?php echo $row11['c_name']; ?>" id="company" name="company">

                      <!-- Button saved -->
                      <button type="submit" name="submit_form_4" class="btn btn-primary btn_reg_new">Submit</button>

                    </form>

                  </div>
                </div>

                <div class="credits">
                  <!-- All the links in the footer should remain intact. -->
                  <!-- You can delete the links only if you purchased the pro version. -->
                  <!-- Licensing information: https://bootstrapmade.com/license/ -->
                  <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                  <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/chart.js/chart.min.js"></script>
    <script src="assets/vendor/echarts/echarts.min.js"></script>
    <script src="assets/vendor/quill/quill.min.js"></script>
    <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

  </body>

</html>