<?php
    // Include header, sidebar, define file
    include('header.php');
    include('sidebar.php');
    include 'define.php'; 

    // Check if the user is logged in, if not then redirect him to login page
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
      header("location: login.php");
      exit;
    }

    // Include database connection file
    require_once "database/db.php";

    $id = $_SESSION['id'];
    $msg = "";
    $msg_err_input = "";
    $msg_del_file = "";
    $user = $_GET['user'];  // Get the user ID from the URL
    $today = date("d/m/Y");

    // Submit PTB form 
    if(isset($_POST['submit_form_ptb'])){

        $user = $_POST['user']; // Get the user ID from the form
        $ptb_year = $_POST['ptb_year'];
        $Total_gross_taxable_salary = $_POST['Total_gross_taxable_salary'];
        $Total_EPF = $_POST['Total_EPF'];
        $Total_PCB = $_POST['Total_PCB'];
        $Total_Zakat_Paid = $_POST['Total_Zakat_Paid'];
    
        // Check if the required fields are not empty
        if(!empty($ptb_year) || !empty($Total_gross_taxable_salary) || !empty($Total_EPF) || !empty($Total_PCB) || !empty($Total_Zakat_Paid)){
    
            // Check if the user already has a record in the form_ptb table
            $checkuserid = "SELECT * FROM form_ptb WHERE form_ptb_userid='$user' LIMIT 1";
            $res_u = mysqli_query($link, $checkuserid);
            if(mysqli_num_rows($res_u) > 0){
                $query_run = mysqli_query($link, "UPDATE `form_ptb` SET `ptb_year` = '$ptb_year', `Total_gross_taxable_salary` = '$Total_gross_taxable_salary', `Total_EPF` = '$Total_EPF', `Total_PCB` = '$Total_PCB', `Total_Zakat_Paid` = '$Total_Zakat_Paid' WHERE `form_ptb_userid` = '$user'") or die(mysqli_error());
                // User record exists, perform an update
                if($query_run){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                }else{
                    $_SESSION['status'] = "Failed update !";
                    $_SESSION['status_code'] = "error";
                }
    
            }else{  // User record doesn't exist, perform an insert
                $sql_st = "INSERT INTO form_ptb (form_ptb_userid, ptb_year, Total_gross_taxable_salary, Total_EPF, Total_PCB, Total_Zakat_Paid) VALUES ('$user', '$ptb_year', '$Total_gross_taxable_salary', '$Total_EPF', '$Total_PCB', '$Total_Zakat_Paid')";
                $query_sql_st = mysqli_query($link, $sql_st);
    
                if($query_sql_st){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                }else{
                    $_SESSION['status'] = "Failed update !";
                    $_SESSION['status_code'] = "error";
                }
            }   
        }
    }

?>

  <main id="main" class="main">
    <!-- Start Page title -->
    <div class="pagetitle">
      <h1>PTB Form</h1>
        <?php
            if($role == "1"){ // Admin
                ?>
                <nav>
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
                    <li class="breadcrumb-item active">PTB Form</li>
                    </ol>
                </nav>
                <?php
            }else{  // Other user
                ?>
                <nav>
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
                    <li class="breadcrumb-item active">PTB Form</li>
                    </ol>
                </nav>
                <?php
            }
        ?>
    </div><!-- End Page Title -->

    <?php
        // Select data from the form_ptb table where form_ptb_userid matches the user ID
        $select_form_ptb_permission ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";

        // Execute the SQL query
        $sql1_permission = mysqli_query($link, $select_form_ptb_permission);

        // Fetch the associative array of the result
        $row1_permission = mysqli_fetch_assoc($sql1_permission);
    ?>

    <?php
        if($role == "1"){   // Admin
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        <?php // Check if the user's role is "1"
                            if($role == "1"){ 
                                // Select data from the form_ptb table where form_ptb_userid matches the user ID
                                $select_form_ptb ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                $sql1 = mysqli_query($link, $select_form_ptb);
                                $row1 = mysqli_fetch_assoc($sql1);
                        ?>
                            <!-- Display a label and a switch (checkbox) -->
                            <label class="form-check-label">Allow edited form</label>
                            <div class="form-check form-switch">
                                <!-- Set the checkbox state based on the ptbform_permission value -->
                                <input class="form-check-input" <?php if($row1['ptbform_permission']=='1') {echo "checked";}?> onclick="toggleformptb(<?php echo $row1['form_ptb_userid']; ?>, <?php echo $row1['ptbform_permission']; ?>)" type="checkbox" role="switch" id="check">
                            </div>
                        <?php
                            }
                        ?>

                        <div class="card">
                            <div class="card-body pt-3">
                                <?php
                                    // Get the user ID from the URL
                                    $user = $_GET['user'];

                                    // Select data from the user table where form_userid matches the user ID
                                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                                    $sql2 = mysqli_query($link, $select);
                                    $row2222qq = mysqli_fetch_assoc($sql2);
                        
                                    // Check the value of the companyidd column
                                    if($row2222qq['companyidd'] == "1"){
                                        ?>
                                            <!-- Display a link for printing the PTB form (Fronix version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }else{
                                        ?>
                                            <!-- Display a link for printing the PTB form (Intralogyc version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }
                                ?>

                                <form id="form" class="mb-3" action="" method="POST" enctype='multipart/form-data'>
                                    <?php
                                        // Fetch data from the form_ptb table for the specified user
                                        $select_form_1 ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                        $sql2 = mysqli_query($link, $select_form_1);
                                        $row = mysqli_fetch_assoc($sql2);
                                    ?>

                                    <?php echo $msg; ?>
                                    <!-- Hidden input to store the user ID -->
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <!-- Input for PTB year -->
                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Year</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['ptb_year']; ?>" placeholder="0000" id="ptb_year" name="ptb_year">
                                        </div>
                                    </div>

                                    <?php
                                        // Select data from the form_1 table where user_id_f1 matches the user ID
                                        $query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
                                        $data=mysqli_fetch_array($query);
                                        
                                        // Extract first and last names from the fetched data
                                        $data_firstname = $data['firstname_f1'];
                                        $data_lastname = $data['lastname_f1'];

                                        // Combine first and last names to form the full name
                                        $fullname = $data_firstname . ' ' . $data_lastname;
                                    ?>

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

                                    <!-- Save Changes button -->
                                    <div class="row mb-3">
                                        <label for="" class="col-sm-5 form-label"></label>
                                        <div class="col-sm-7">
                                            <button type="submit" name="submit_form_ptb" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <?php
        }else if($row1_permission['ptbform_permission'] == "1"){ // Allow edit permission
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body pt-3">
                                <?php
                                    // Get the user ID from the URL
                                    $user = $_GET['user'];

                                    // Select data from the user table where form_userid matches the user ID
                                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                                    $sql2 = mysqli_query($link, $select);
                                    $row2222qq = mysqli_fetch_assoc($sql2);
                        
                                    // Check the value of the companyidd column
                                    if($row2222qq['companyidd'] == "1"){
                                        ?>
                                            <!-- Display a link for printing the PTB form (Fronix version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }else{
                                        ?>
                                            <!-- Display a link for printing the PTB form (Intralogyc version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }
                                ?>

                                <form id="form" class="mb-3" action="" method="POST" enctype='multipart/form-data'>
                                    <?php
                                        // Select data from the form_ptb table where form_ptb_userid matches the user ID
                                        $select_form_1 ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                        $sql2 = mysqli_query($link, $select_form_1);
                                        $row = mysqli_fetch_assoc($sql2);
                                    ?>

                                    <?php echo $msg; ?>
                                        
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Year</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['ptb_year']; ?>" placeholder="0000" id="ptb_year" name="ptb_year">
                                        </div>
                                    </div>

                                    <?php
                                        // Select data from the form_1 table where user_id_f1 matches the user ID
                                        $query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
                                        $data=mysqli_fetch_array($query);
                                        
                                        // Extract first name and last name from the fetched data
                                        $data_firstname = $data['firstname_f1'];
                                        $data_lastname = $data['lastname_f1'];

                                        // Concatenate first name and last name to form the full name
                                        $fullname = $data_firstname . ' ' . $data_lastname;
                                    ?>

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
                                    <div class="row mb-3">
                                        <label for="" class="col-sm-5 form-label"></label>
                                        <div class="col-sm-7">
                                            <button type="submit" name="submit_form_ptb" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <?php
        }else if($row1_permission['ptbform_permission'] == "0" || $row1_permission['permission_f1'] == NULL){
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body pt-3">
                                <?php
                                    // Get the user ID from the URL
                                    $user = $_GET['user'];

                                    // Select data from the user table where form_userid matches the user ID
                                    $select = "SELECT * FROM user WHERE form_userid = '$user'";
                                    $sql2 = mysqli_query($link, $select);
                                    $row2222qq = mysqli_fetch_assoc($sql2);
                        
                                    // Check the value of the companyidd column
                                    if($row2222qq['companyidd'] == "1"){
                                        ?>
                                            <!-- Display a link for printing the PTB form (Fronix version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }else{
                                        ?>
                                            <!-- Display a link for printing the PTB form (Intralogyc version) -->
                                            <div align="right">
                                                <a href="print/ptb_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                            </div>
                                        <?php
                                    }
                                ?>

                                <form id="form" class="mb-3" action="" method="POST" enctype='multipart/form-data'>

                                    <?php
                                        // Select data from the form_ptb table where form_ptb_userid matches the user ID
                                        $select_form_1 ="SELECT * FROM form_ptb WHERE form_ptb_userid='$user'";
                                        $sql2 = mysqli_query($link, $select_form_1);
                                        $row = mysqli_fetch_assoc($sql2);
                                    ?>

                                    <?php echo $msg; ?>
                                        
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Year</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['ptb_year']; ?>" placeholder="0000" id="ptb_year" name="ptb_year" readonly>
                                        </div>
                                    </div>

                                    <?php
                                        // Select data from the form_1 table where user_id_f1 matches the user ID
                                        $query=mysqli_query($link,"SELECT * FROM form_1 WHERE user_id_f1 = '$user'");
                                        $data=mysqli_fetch_array($query);
                                        
                                        // Extract first name and last name from the fetched data
                                        $data_firstname = $data['firstname_f1'];
                                        $data_lastname = $data['lastname_f1'];

                                        // Concatenate first name and last name to form the full name
                                        $fullname = $data_firstname . ' ' . $data_lastname;
                                    ?>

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
                                            <input type="text" class="form-control" value="<?php echo $row['Total_gross_taxable_salary']; ?>" id="Total_gross_taxable_salary" name="Total_gross_taxable_salary" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-5 form-label">Total EPF (Employee’s portion) Contributed: </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" value="<?php echo $row['Total_EPF']; ?>" id="Total_EPF" name="Total_EPF" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="dob" class="col-sm-5 form-label">Total PCB deducted: </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" id="Total_PCB" value="<?php echo $row['Total_PCB']; ?>" name="Total_PCB" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="dob" class="col-sm-5 form-label">Total Zakat Paid (if any): </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" id="Total_Zakat_Paid" value="<?php echo $row['Total_Zakat_Paid']; ?>" name="Total_Zakat_Paid" readonly>
                                        </div>
                                    </div>

                                    <br><br>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
    ?>
    
  </main><!-- End #main -->

<?php
    // Include footer file
    include('footer.php');
?>