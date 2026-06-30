<?php
    // Include header, database connection file
    require_once "../database/db.php";
    include 'header-login.php';

    // Some variables
    $user = $_GET['user'];
    $msg = "";
    $msg_err_input = "";
    $today = date("d/m/Y"); 
    $msg_del_file = "";

    // Perform a MySQL query to select all fields from the 'form_1' table where 'user_id_f1' matches the specified user
    $query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
    $data=mysqli_fetch_array($query);   // Fetch the first row of the result set as an associative array

    // Extract 'firstname_f1' and 'lastname_f1' from the fetched data
    $data_firstname = $data['firstname_f1'];
    $data_lastname = $data['lastname_f1'];
    $fullname = $data_firstname . ' ' . $data_lastname; // Concatenate 'firstname_f1' and 'lastname_f1' to create the full name

    // Database: form_ptb
    // Check if the form with name 'submit_form_ptb' has been submitted
    if(isset($_POST['submit_form_ptb'])){

        // Retrieve form data from POST request
        $user = $_POST['user'];
        $ptb_year = $_POST['ptb_year'];
        $Total_gross_taxable_salary = $_POST['Total_gross_taxable_salary'];
        $Total_EPF = $_POST['Total_EPF'];
        $Total_PCB = $_POST['Total_PCB'];
        $Total_Zakat_Paid = $_POST['Total_Zakat_Paid'];

        // Check if the user already exists in the 'form_ptb' table
        $checkuserid = "SELECT * FROM form_ptb WHERE form_ptb_userid='$user' LIMIT 1";
        $res_u = mysqli_query($link, $checkuserid);

        // If the user exists, update their data; otherwise, insert a new record
        if(mysqli_num_rows($res_u) > 0){

            // Update existing record in the 'form_ptb' table
            $query_run = mysqli_query($link, "UPDATE `form_ptb` SET `ptb_year` = '$ptb_year', `Total_gross_taxable_salary` = '$Total_gross_taxable_salary', `Total_EPF` = '$Total_EPF', `Total_PCB` = '$Total_PCB', `Total_Zakat_Paid` = '$Total_Zakat_Paid' WHERE `form_ptb_userid` = '$user'") or die(mysqli_error());

            // Check if the update was successful and set a corresponding message
            if($query_run){

                $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>PTB form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                
            }else{
                $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            }

        }else{
            // Insert a new record into the 'form_ptb' table
            $sql_st = "INSERT INTO form_ptb (form_ptb_userid, ptb_year, Total_gross_taxable_salary, Total_EPF, Total_PCB, Total_Zakat_Paid) VALUES ('$user', '$ptb_year', '$Total_gross_taxable_salary', '$Total_EPF', '$Total_PCB', '$Total_Zakat_Paid')";
            $query_sql_st = mysqli_query($link, $sql_st);

            // Check if the insert was successful and set a corresponding message
            if($query_sql_st){
                $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>PTB form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            
            }else{
                $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            }

        }
    }

?>

                                <div class="card">
                                    <div class="card-body card-register">
                                        <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">PTB Form</h5>
                                        <h6 style="color: red;">**Please save or skip this form if it is not necessary before proceeding to the next form.</h6><br>
                                    </div>

                                    <form id="form" class="mb-3" action="" method="POST" enctype='multipart/form-data'>

                                        <?php
                                            // Select data from 'form_ptb' table based on 'form_ptb_userid'
                                            $select_form_1 ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                            $sql2 = mysqli_query($link, $select_form_1);    // Execute the SQL query
                                            $row = mysqli_fetch_assoc($sql2);   // Fetch the first row of the result set as an associative array
                                        ?>

                                        <?php echo $msg; ?>
                                            
                                        <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >
                                    
                                        <div class="row mb-3">
                                            <label for="staffid" class="col-sm-2 form-label">Year</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" value="<?php echo $row['ptb_year']; ?>" placeholder="0000" id="ptb_year" name="ptb_year">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="ic/passport" class="col-sm-2 form-label">Employee Name </label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" placeholder="Employee Name" value="<?php echo $fullname; ?>" id="ptb_employee_name" name="ptb_employee_name" readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="dob" class="col-sm-2 form-label">EPF Number</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" id="epf_num_f1" value="<?php echo $data['epf_num_f1']; ?>" name="epf_num_f1" readonly>
                                            </div>
                                        </div>

                                        <br><br>
                                        <h6><strong><u>From Jan till the last drawn salary</u></strong></h6>
                                        <br>

                                        <div class="row mb-3">
                                            <label for="staffid" class="col-sm-5 form-label">Total gross taxable salary/remuneration received: </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" value="<?php echo $row['Total_gross_taxable_salary']; ?>" id="Total_gross_taxable_salary" name="Total_gross_taxable_salary">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="ic/passport" class="col-sm-5 form-label">Total EPF (Employee’s portion) Contributed: </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" value="<?php echo $row['Total_EPF']; ?>" id="Total_EPF" name="Total_EPF">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="dob" class="col-sm-5 form-label">Total PCB deducted: </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" id="Total_PCB" value="<?php echo $row['Total_PCB']; ?>" name="Total_PCB">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="dob" class="col-sm-5 form-label">Total Zakat Paid (if any): </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" id="Total_Zakat_Paid" value="<?php echo $row['Total_Zakat_Paid']; ?>" name="Total_Zakat_Paid">
                                            </div>
                                        </div>

                                        <br><br>

                                        <a href="personal_detail.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Previous</a>

                                        <button type="submit" name="submit_form_ptb" class="btn btn-primary btn_reg_new">Save/Skip</button>

                                        <?php
                                            $sqlcheckf1 = "SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                            $resultcheckf1 = mysqli_query($link, $sqlcheckf1);

                                            if(mysqli_num_rows($resultcheckf1) > 0){
                                                ?>
                                                    <a href="asset_sign_off_form.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Next</a>
                                                <?php
                                            }
                                        ?>
                                        
                                    </form>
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