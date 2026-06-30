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

    // Include database configuration file
    require_once "database/db.php";

    // Get user ID from session
    $id = $_SESSION['id'];
    $msg = "";
    $msg_err_input = "";
    $msg_del_file = "";
    $today = date("d/m/Y"); // Get current date
    $user = $_GET['user'];  // Get user ID from URL parameter

    // Check if the form is submitted
    if(isset($_POST['submit_form_1'])){
        // Retrieve form data
        $user = $_POST['user'];
        $company = $_POST['company'];
        $staffid_f1 = $_POST['staffid_f1'];
        $firstname_f1 = $link -> real_escape_string($_POST['firstname_f1']);
        $lastname_f1 = $link -> real_escape_string($_POST['lastname_f1']);
        $ic_passport_f1 = $_POST['ic_passport_f1'];
        $address_f1 = $link -> real_escape_string($_POST['address_f1']);
        $address_f1_nric = $link -> real_escape_string($_POST['address_f1_nric']);
        $hphome_f1 = $_POST['hphome_f1'];
        $hp_f1 = $_POST['hp_f1'];
        $emailp_f1 = $link -> real_escape_string($_POST['emailp_f1']);
        $emailc_f1 = $link -> real_escape_string($_POST['emailc_f1']);
        $gender_f1 = $_POST['gender_f1'];
        $age_f1 = $_POST['age_f1'];
        $dob_f1 = $_POST['dob_f1'];
        $nationality_f1 = $_POST['nationality_f1'];
        $pob_f1 = $link -> real_escape_string($_POST['pob_f1']);
        $race_f1 = $_POST['race_f1'];
        $religion_f1 = $_POST['religion_f1'];
        $other_religion_f1 = $link -> real_escape_string($_POST['other_religion_f1']);
        $status_f1 = $_POST['status_f1'];
        $vehicle_no_f1 = $_POST['vehicle_no_f1'];
        $vehicle_type_f1 = $_POST['vehicle_type_f1'];
        $hwd_f1 = $_POST['hwd_f1'];
    
        // Dependant
        $sn_f1 = $link -> real_escape_string($_POST['sn_f1']);
        $sin_f1 = $link -> real_escape_string($_POST['sin_f1']);
        $noc_f1 = $link -> real_escape_string($_POST['noc_f1']);
    
        // Education
        $cl_f1 = $link -> real_escape_string($_POST['cl_f1']);
        $fos_f1 = $link -> real_escape_string($_POST['fos_f1']);
        $school_f1 = $link -> real_escape_string($_POST['school_f1']);
    
        // Emergency contact
        $contact_name_f1 = $_POST['contact_name_f1'];
        $contact_number_f1 = $_POST['contact_number_f1'];
        $relationship_f1 = $_POST['relationship_f1'];
        $other_relationship_f1 = $link -> real_escape_string($_POST['other_relationship_f1']);
    
        //Bank details
        $bank_f1 = $_POST['bank_f1'];
        $acc_name_f1 = $_POST['acc_name_f1'];
        $acc_no_f1 = $_POST['acc_no_f1'];
    
        // Epf fund details
        $epf_name_f1 = $_POST['epf_name_f1'];
        $epf_num_f1 = $_POST['epf_num_f1'];
    
        // Socso details
        $socso_name_f1 = $_POST['socso_name_f1'];
        $socso_num_f1 = $_POST['socso_num_f1'];
    
        // Tax details
        $tax_name_f1 = $_POST['tax_name_f1'];
        $tax_num_f1 = $_POST['tax_num_f1'];
    
        // Count total files
        $totalfiles = count($_FILES['file']['name']);
        $filename = $_FILES['file']['name'][$i];
        // the physical file on a temporary uploads directory on the server
        $file = $_FILES['file']['tmp_name'];
        $size = $_FILES['file']['size'];

        // get the file extension
        $extension = pathinfo($filename, PATHINFO_EXTENSION);

        if(!empty($nationality_f1) || !empty($gender_f1) || !empty($race_f1) || !empty($religion_f1) || !empty($status_f1) || !empty($cl_f1) || !empty($relationship_f1) || !empty($bank_f1)){

            // Looping over all files
            for($i=0;$i<$totalfiles;$i++){
                $filename = $_FILES['file']['name'][$i];

                // Upload files and store in database
                if(move_uploaded_file($_FILES["file"]["tmp_name"][$i],'certificate_upload/'.$filename))
                {
                    // Image db insert sql
                    $insert = "INSERT into education_certificate(user_id_c, certificate,uploaded_on,status) values('$user', '$filename',now(),1)";

                    // Check if the query is successful
                    if(mysqli_query($link, $insert)){
                        
                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                        
                    }
                    else{
                        echo 'Error: '.mysqli_error($link);
                    }

                    
                }else{

                    $_SESSION['status'] = "Please upload your certificate !";
                    $_SESSION['status_code'] = "error";
                   
                } 
            } 

            // Check if the user ID exists in the form_1 table
            $checkuserid = "SELECT * FROM form_1 WHERE user_id_f1='$user' LIMIT 1";
            $res_u = mysqli_query($link, $checkuserid);
            if(mysqli_num_rows($res_u) > 0){
        
                // Check if the staff ID exists in the form_1 table
                $checkstaffid = "SELECT * FROM form_1 WHERE staffid_f1='$staffid_f1' LIMIT 1";
                $res_s = mysqli_query($link, $checkstaffid);
                if(mysqli_num_rows($res_s) > 0){
        
                    // Update form_1 and user tables if staff ID exists
                    $query_run = mysqli_query($link, "UPDATE form_1 t1 JOIN user t2 ON (t1.user_id_f1=t2.form_userid) SET t1.last_update = '$today', t1.firstname_f1 = '$firstname_f1', t1.lastname_f1 = '$lastname_f1', t1.ic_passport_f1 = '$ic_passport_f1', t1.address_f1 = '$address_f1', t1.address_f1_nric = '$address_f1_nric', t1.hphome_f1 = '$hphome_f1', t1.hp_f1 = '$hp_f1', t1.emailp_f1 = '$emailp_f1', t1.emailc_f1 = '$emailc_f1', t1.gender_f1 = '$gender_f1', t1.age_f1 = '$age_f1', t1.dob_f1 = '$dob_f1', t1.nationality_f1 = '$nationality_f1', t1.pob_f1 = '$pob_f1', t1.race_f1 = '$race_f1', t1.religion_f1 = '$religion_f1', t1.other_religion_f1 = '$other_religion_f1', t1.status_f1 = '$status_f1', t1.vehicle_no_f1 = '$vehicle_no_f1', t1.vehicle_type_f1 = '$vehicle_type_f1', t1.hwd_f1 = '$hwd_f1', t1.sn_f1 = '$sn_f1', t1.sin_f1 = '$sin_f1', t1.noc_f1 = '$noc_f1', t1.cl_f1 = '$cl_f1', t1.fos_f1 = '$fos_f1', t1.school_f1 = '$school_f1', t1.contact_name_f1 = '$contact_name_f1', t1.contact_number_f1 = '$contact_number_f1', t1.relationship_f1 = '$relationship_f1', t1.other_relationship_f1 = '$other_relationship_f1', t1.bank_f1 = '$bank_f1', t1.acc_name_f1 = '$acc_name_f1', t1.acc_no_f1 = '$acc_no_f1', t1.epf_name_f1 = '$epf_name_f1', t1.epf_num_f1 = '$epf_num_f1', t1.socso_name_f1 = '$socso_name_f1', t1.socso_num_f1 = '$socso_num_f1', t1.tax_name_f1 = '$tax_name_f1', t1.tax_num_f1 = '$tax_num_f1', t2.name = '$firstname_f1', t2.lastname = '$lastname_f1',  t2.address = '$address_f1', t2.phone = '$hp_f1',  t2.email = '$emailc_f1' WHERE t1.user_id_f1 = '$user'");
        
                    if($query_run){
                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                    }else{
                        $_SESSION['status'] = "Failed update !";
                        $_SESSION['status_code'] = "error";
                    }
        
                }else{
                    // Update form_1 and user tables if staff ID does not exist
                    $query_run = mysqli_query($link, "UPDATE form_1 t1 JOIN user t2 ON (t1.user_id_f1=t2.form_userid) SET t1.last_update = '$today', t1.staffid_f1 = '$staffid_f1', t1.firstname_f1 = '$firstname_f1', t1.lastname_f1 = '$lastname_f1', t1.ic_passport_f1 = '$ic_passport_f1', t1.address_f1 = '$address_f1', t1.address_f1_nric = '$address_f1_nric', t1.hphome_f1 = '$hphome_f1', t1.hp_f1 = '$hp_f1', t1.emailp_f1 = '$emailp_f1', t1.emailc_f1 = '$emailc_f1', t1.gender_f1 = '$gender_f1', t1.age_f1 = '$age_f1', t1.dob_f1 = '$dob_f1', t1.nationality_f1 = '$nationality_f1', t1.pob_f1 = '$pob_f1', t1.race_f1 = '$race_f1', t1.religion_f1 = '$religion_f1', t1.other_religion_f1 = '$other_religion_f1', t1.status_f1 = '$status_f1', t1.vehicle_no_f1 = '$vehicle_no_f1', t1.vehicle_type_f1 = '$vehicle_type_f1', t1.hwd_f1 = '$hwd_f1', t1.sn_f1 = '$sn_f1', t1.sin_f1 = '$sin_f1', t1.noc_f1 = '$noc_f1', t1.cl_f1 = '$cl_f1', t1.fos_f1 = '$fos_f1', t1.school_f1 = '$school_f1', t1.contact_name_f1 = '$contact_name_f1', t1.contact_number_f1 = '$contact_number_f1', t1.relationship_f1 = '$relationship_f1', t1.other_relationship_f1 = '$other_relationship_f1', t1.bank_f1 = '$bank_f1', t1.acc_name_f1 = '$acc_name_f1', t1.acc_no_f1 = '$acc_no_f1', t1.epf_name_f1 = '$epf_name_f1', t1.epf_num_f1 = '$epf_num_f1', t1.socso_name_f1 = '$socso_name_f1', t1.socso_num_f1 = '$socso_num_f1', t1.tax_name_f1 = '$tax_name_f1', t1.tax_num_f1 = '$tax_num_f1', t2.name = '$firstname_f1', t2.lastname = '$lastname_f1',  t2.address = '$address_f1', t2.phone = '$hp_f1',  t2.email = '$emailc_f1' WHERE t1.user_id_f1 = '$user'");
                
                    if($query_run){
                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                    }else{
                        $_SESSION['status'] = "Failed update !";
                        $_SESSION['status_code'] = "error";
                    }
        
                }
        
        
            }
        }
    
    }

?>

  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
        <h1>Personal Details Form</h1>
        <?php
            if($role == "1"){
                ?>
                <nav>
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
                    <li class="breadcrumb-item active">Personal Details</li>
                    </ol>
                </nav>
                <?php
            }else{
                ?>
                <nav>
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Details</a></li>
                    <li class="breadcrumb-item active">Personal Details</li>
                    </ol>
                </nav>

                <?php
            }
        ?>
    </div><!-- End Page Title -->
   
    <?php
        // Selecting all fields from the 'form_1' table where the 'user_id_f1' column matches the value of the variable $user
        $select_form_1_permission ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
        $sql1_permission = mysqli_query($link, $select_form_1_permission);  // Executing the SQL query
        $row1_permission = mysqli_fetch_assoc($sql1_permission);    // Fetching the result as an associative array
    ?>
    <?php
        // Allow edited form for admin
        if($role == "1"){
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        
                        <?php 
                            // Check if the user role is equal to "1"
                            if($role == "1"){
                                // Selecting all fields
                                $select_form_1 ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                // Executing the SQL query
                                $sql1 = mysqli_query($link, $select_form_1);
                                $row1 = mysqli_fetch_assoc($sql1);
                        ?>
                            <!-- Displaying a label for the form -->
                            <label class="form-check-label">Allow edited form</label>

                            <!-- Creating a form switch with a checkbox -->
                            <div class="form-check form-switch">
                                <!-- Displaying the checkbox with its checked state based on the 'permission_f1' value -->
                                <input class="form-check-input" <?php if($row1['permission_f1']=='1') {echo "checked";}?> onclick="toggleform1(<?php echo $row1['user_id_f1']; ?>, <?php echo $row1['permission_f1']; ?>)" type="checkbox" role="switch" id="check">
                                
                            </div>
                        <?php
                            }
                        ?>

                        <div class="card">
                            <div class="card-body pt-3">
                                <!-- Profile Edit Form -->
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <?php
                                        // Get the 'user' parameter from the URL
                                        $id = $_GET['user'];
                                        
                                        // Construct a query to select data
                                        $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                                        $results = mysqli_query($link, $sqls);  // Execute the query using the database connectio
                        
                                        // Check if there are any rows in the result set
                                        if(mysqli_num_rows($results) > 0){
                                            // Loop through each row in the result set
                                            while($row = mysqli_fetch_assoc($results)){
                                        
                                    ?>
                                    <!-- Displaying the content of the $msg variable -->
                                    <?php echo $msg; ?>

                                    <!-- Creating a hidden input field with the value from the 'user' parameter in the URL -->
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <?php
                                        // Retrieving the 'user' parameter from the URL
                                        $user = $_GET['user'];
                                        // Constructing an SQL query
                                        $select = "SELECT * FROM user WHERE form_userid = '$user'";
                                        // Executing the SQL query 
                                        $sql2 = mysqli_query($link, $select);
                                        // Fetching the result
                                        $row2222qq = mysqli_fetch_assoc($sql2);
                    

                                        // Checking the value of 'companyidd' in the fetched row
                                        if($row2222qq['companyidd'] == "1"){
                                            // Displaying a link to print a specific form based on the 'companyidd' value
                                            ?>
                                                <div align="right">
                                                        
                                                    <a href="print/personal_detail_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }else{
                                            // Displaying a link to print a different form based on the 'companyidd' value
                                            ?>
                                                <div align="right">
                                                    <a href="print/personal_detail_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }
                                    ?>
                                    
                                    <!-- Heading for Personal Details section -->
                                    <h6><b>PERSONAL DETAILS</b></h6>
                                    <!-- Input field for Staff ID -->
                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Staff ID <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control checking_staff_id" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['staffid_f1']; ?>" placeholder="FSB0001" id="staffid_f1" name="staffid_f1" required>
                                            <span class="error_staff_id" style="color: red;"></span>
                                        </div>
                                    </div>

                                    <!-- Input field for full name -->
                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Full Name <span class="required">*</span></label>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" required>
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for IC -->
                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">IC / Passport <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for address -->
                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label"> Current Address <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1" class="form-control" name="address_f1" cols="50" rows="3" style="text-transform: capitalize;" ><?php echo $row['address_f1']; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Input field for address per ic -->
                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label">Address (NRIC) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1_nric" class="form-control" name="address_f1_nric" cols="50" rows="3" style="text-transform: capitalize;" ><?php echo $row['address_f1_nric']; ?></textarea>
                                        </div>
                                    </div>


                                    <!-- Input field for contact number -->
                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Contact Numbers</label>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" id="hphome_f1" value="<?php echo $row['hphome_f1']; ?>" name="hphome_f1" placeholder="(HOME#)">
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="hp_f1" value="<?php echo $row['hp_f1']; ?>" name="hp_f1" placeholder="(HP#)" required>
                                        </div>
                                    </div>

                                    <!-- Input field for email address -->
                                    <div class="row mb-3">
                                        <label for="emailp" class="col-sm-2 form-label">Email Address (Personal) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailp_f1']; ?>" id="emailp_f1" name="emailp_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for email address (company) -->
                                    <div class="row mb-3">
                                        <label for="emailc" class="col-sm-2 form-label">Email Address (Company) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for gender -->
                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">Gender <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-control sform" id="gender_f1" name="gender_f1" required>             
                                            
                                                <?php
                                                    if($row['gender_f1'] == "Male")
                                                    {
                                                        ?>
                                                        <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['gender_f1'] == "Female"){
                                                        ?>
                                                        <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                        <option value="Male">Male</option>
                                                        <option value="Other">Other</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="Female">Female</option>
                                                            <option value="Male">Male</option>
                                                            <option value="Other">Other</option>
                                                        <?php
                                                    }
                                                ?>
                                        
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for DOB -->
                                    <div class="row mb-3">
                                        <label for="dob" class="col-sm-2 form-label">DOB <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" id="dob_f1" value="<?php echo $row['dob_f1']; ?>" onkeyup="getAgeVal(0)" onblur="getAgeVal(0);" name="dob_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for age -->
                                    <div class="row mb-3">
                                        <label for="age" class="col-sm-2 form-label">Age <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" patern="[0-9]" id="age_f1" value="<?php echo $row['age_f1']; ?>" name="age_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for nationality -->
                                    <div class="row mb-3">
                                        <label for="nationality" class="col-sm-2 form-label">Nationality <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="nationality_f1" name="nationality_f1" class="form-select" required>
                                                <option selected value="0" disabled>Choose..</option>
                                                <?php
                                                    $tprojectcm ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                                    $sqlprojectcm = mysqli_query($link, $tprojectcm);
                                                    $rowprojectpmm = mysqli_fetch_assoc($sqlprojectcm);

                                                    $querymm = "SELECT * FROM nationality";
                                                    $resultmm = mysqli_query($link, $querymm);  
                                                ?>

                                                <?php foreach($resultmm as $rowsm):?>
                                                <option value="<?php echo $rowsm['name_n']; ?>"<?php if($rowsm['name_n'] == $rowprojectpmm['nationality_f1']) echo 'selected="selected"'; ?>>
                                                <?php echo $rowsm['name_n']; ?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for place of birth -->
                                    <div class="row mb-3">
                                        <label for="pob" class="col-sm-2 form-label">Place of Birth <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="pob_f1" style="text-transform: capitalize;" value="<?php echo $row['pob_f1']; ?>" name="pob_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for race -->
                                    <div class="row mb-3">
                                        <label for="race" class="col-sm-2 form-label">Race <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="race_f1" name="race_f1" class="form-select" required>
                                                <?php
                                                    if($row['race_f1'] == "Chinese")
                                                    {
                                                        ?>
                                                        <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                        <option value="Indian">Indian</option>
                                                        <option value="Malay">Malay</option>
                                                        <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Indian"){
                                                        ?>
                                                        <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                        <option value="Chinese">Chinese</option>
                                                        <option value="Malay">Malay</option>
                                                        <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Malay"){
                                                        ?>
                                                        <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                        <option value="Chinese">Chinese</option>
                                                        <option value="Indian">Indian</option>
                                                        <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Other"){
                                                        ?>
                                                        <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                        <option value="Chinese">Chinese</option>
                                                        <option value="Indian">Indian</option>
                                                        <option value="Malay">Malay</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option selected disabled value="">Choose..</option>
                                                            <option value="Chinese">Chinese</option>
                                                            <option value="Indian">Indian</option>
                                                            <option value="Malay">Malay</option>
                                                            <option value="Other">Other</option>
                                                        <?php
                                                    }
                                                ?>
                                            
                                            
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for religion -->
                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Religion <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="religion_f1" name="religion_f1" class="form-select" required>
                                                <option selected disabled value="">Choose..</option>
                                                <option value="Buddhist" <?php echo ($row['religion_f1'] === 'Buddhist') ? 'selected' : ''; ?>>Buddhist</option>
                                                <option value="Christian" <?php echo ($row['religion_f1'] === 'Christian') ? 'selected' : ''; ?>>Christian</option>
                                                <option value="Islam" <?php echo ($row['religion_f1'] === 'Islam') ? 'selected' : ''; ?>>Islam</option>
                                                <option value="Hindu" <?php echo ($row['religion_f1'] === 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                                                <option value="Other" <?php echo ($row['religion_f1'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>

                                            <div id="other_religion_input" <?php echo ($row['religion_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input class="form-control" type="text" name="other_religion_f1" placeholder="Enter your religion" value="<?php echo ($row['religion_f1'] === 'Other') ? $row['other_religion_f1'] : ''; ?>">
                                            </div>

                                        
                                        </div>
                                    </div>

                                    <!-- Input field for marital status -->
                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Marital Status <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-select" id="status_f1" name="status_f1" required>    
                                                <?php
                                                    if($row['status_f1'] == "Married")
                                                    {
                                                        ?>
                                                        <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                        <option value="Single">Single</option>
                                                        <option value="Divorced">Divorced</option>
                                                        <option value="Widow">Widow</option>
                                                        <?php
                                                    }else if($row['status_f1'] == "Single"){
                                                        ?>
                                                        <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                        <option value="Married">Married</option>
                                                        <option value="Divorced">Divorced</option>
                                                        <option value="Widow">Widow</option>

                                                        <?php
                                                    }else if($row['status_f1'] == "Divorced"){
                                                        ?>
                                                        <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                        <option value="Married">Married</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Widow">Widow</option>

                                                        <?php
                                                    }else if($row['status_f1'] == "Widow"){
                                                        ?>
                                                        <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                        <option value="Married">Married</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Divorced">Divorced</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="Married">Married</option>
                                                            <option value="Single">Single</option>
                                                            <option value="Divorced">Divorced</option>
                                                            <option value="Widow">Widow</option>
                                                        <?php
                                                    }
                                                ?> 
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for vehicle no -->
                                    <div class="row mb-3">
                                        <label for="vehicle-no" class="col-sm-2 form-label">Vehicle No</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['vehicle_no_f1']; ?>" id="vehicle_no_f1"  name="vehicle_no_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for vehicle type -->
                                    <div class="row mb-3">
                                        <label for="vehicle_type" class="col-sm-2 form-label">Vehicle Type</label>
                                        <div class="col-sm-10">
                                            
                                            <select style="width: 100% !important;" class="form-select" id="vehicle_type_f1" name="vehicle_type_f1">  
                                                <?php
                                                    if($row['vehicle_type_f1'] == "Car")
                                                    {
                                                        ?>
                                                        <option value="<?php echo $row['vehicle_type_f1'] ?>"><?php echo $row['vehicle_type_f1'] ?></option>
                                                        <option value="Motorcycle">Motorcycle</option>

                                                        <?php
                                                    }else if($row['vehicle_type_f1'] == "Motorcycle"){
                                                        ?>
                                                        <option value="<?php echo $row['vehicle_type_f1'] ?>"><?php echo $row['vehicle_type_f1'] ?></option>
                                                        <option value="Car">Car</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected>Choose..</option>
                                                            <option value="Car">Car</option>
                                                            <option value="Motorcycle">Motorcycle</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for home work distance -->
                                    <div class="row mb-3">
                                        <label for="hwd" class="col-sm-2 form-label">Home-Work Distance (km) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['hwd_f1']; ?>" id="hwd_f1" name="hwd_f1" required>
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for Dependant section -->
                                    <h6><b>DEPENDANT</b></h6>
                                    <!-- Input field for spouse name -->
                                    <div class="row mb-3">
                                        <label for="sn"  class="col-sm-2 form-label">Spouse Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['sn_f1']; ?>" class="form-control" id="sn_f1" name="sn_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for spouse id -->
                                    <div class="row mb-3">
                                        <label for="sin"  class="col-sm-2 form-label">Spouse Identification No.</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['sin_f1']; ?>" id="sin_f1" name="sin_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for number of children -->
                                    <div class="row mb-3">
                                        <label for="noc"  class="col-sm-2 form-label">Number Of Children </label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" value="<?php echo $row['noc_f1']; ?>" id="noc_f1" name="noc_f1">
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for Education section -->
                                    <h6><b>EDUCATION</b></h6>
                                    <!-- Input field for certificate level -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Certificate Level <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-select" id="cl_f1" name="cl_f1" required>  
                                                <?php
                                                    if($row['cl_f1'] == "SPM")
                                                    {
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                        <option value="Diploma">Diploma</option>
                                                        <option value="Degree">Degree</option>
                                                        <option value="Master">Master</option>
                                                        <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Diploma"){
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                        <option value="SPM">SPM</option>
                                                        <option value="Degree">Degree</option>
                                                        <option value="Master">Master</option>
                                                        <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Degree"){
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                        <option value="SPM">SPM</option>
                                                        <option value="Diploma">Diploma</option>
                                                        <option value="Master">Master</option>
                                                        <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Master"){
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                        <option value="SPM">SPM</option>
                                                        <option value="Diploma">Diploma</option>
                                                        <option value="Degree">Degree</option>
                                                        <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "PHD"){
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                        <option value="SPM">SPM</option>
                                                        <option value="Diploma">Diploma</option>
                                                        <option value="Degree">Degree</option>
                                                        <option value="Master">Master</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                        <option disabled selected value="">Choose..</option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="Master">Master</option>
                                                            <option value="PHD">PHD</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for field of study -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Field Of Study <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['fos_f1']; ?>" style="text-transform: capitalize;" id="fos_f1" name="fos_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for school/college -->
                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">School / College <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['school_f1']; ?>" id="school_f1" name="school_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for upload education certificate -->
                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Upload Education Certificate </label>
                                        <div class="col-sm-10">
                                            <!-- File input for uploading certificates, with the ability to select multiple files -->
                                            <input type="file" class="form-control" id="file" name="file[]" multiple>
                                            <br>

                                            <?php
                                                // Get the 'user' parameter from the URL
                                                $user = $_GET['user'];
                                                // Selecting education certificates related to the user
                                                $select_file = "SELECT * FROM education_certificate WHERE user_id_c = '$user'";
                                                $query_file = mysqli_query($link, $select_file);

                                                // Loop through each certificate information
                                                while($info=mysqli_fetch_array($query_file)){
                                                    $img_file = $info['certificate'];
                                                    ?>
                                                    <!-- Displaying each certificate information with delete and download options -->
                                                    <ul>
                                                        <li style="font-size: 13px; line-height: 0.5em;"><?php echo $img_file; ?> [<input type="hidden" data-id="delete_id_value_file_upload" class="delete_id_value_file_upload" value="<?php echo $row['c_id']; ?>"><a href="javascript:void(0)" type="button" title="delete" 
                                                        class="deleteFileUpload" data-id="<?php echo $info['ec_id']; ?>"><i style="color: red; " title="delete" class="bi bi-trash"></i></a>] [<a href="download_certificate.php?file=<?php echo $info['certificate']; ?>"><i title="download" class="bi bi-download"></i></a>]</li>
                                                    </ul> 

                                                    <?php
                                                
                                                }
                                            ?>
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for Emergency contact section -->
                                    <h6><b>EMERGENCY CONTACT</b></h6>
                                    <!-- Input field for contact name -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Contact Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['contact_name_f1']; ?>" class="form-control" id="contact_name_f1" name="contact_name_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for contact number -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Contact Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['contact_number_f1']; ?>" id="contact_number_f1" name="contact_number_f1" required>
                                        </div>
                                    </div>
                                    
                                    <!-- Input field for relationship -->
                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Relationship <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="relationship_f1" name="relationship_f1" class="form-select" required>
                                                <option selected disabled value="">Choose..</option>
                                                <option value="Father" <?php echo ($row['relationship_f1'] === 'Father') ? 'selected' : ''; ?>>Father</option>
                                                <option value="Mother" <?php echo ($row['relationship_f1'] === 'Mother') ? 'selected' : ''; ?>>Mother</option>
                                                <option value="Sibling" <?php echo ($row['relationship_f1'] === 'Sibling') ? 'selected' : ''; ?>>Sibling</option>
                                                <option value="Spouse" <?php echo ($row['relationship_f1'] === 'Spouse') ? 'selected' : ''; ?>>Spouse</option>
                                                <option value="Other" <?php echo ($row['relationship_f1'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>

                                            <div id="other_relationship_input" <?php echo ($row['relationship_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input class="form-control" type="text" name="other_relationship_f1" placeholder="Enter your relationship" value="<?php echo ($row['relationship_f1'] === 'Other') ? $row['other_relationship_f1'] : ''; ?>">
                                            </div>
                                    
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for Bank details section -->
                                    <h6><b>BANK DETAILS</b></h6>
                                    <!-- Input field for name of bank -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Name of Bank <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                    
                                            <select style="width: 100% !important;" class="form-select" id="bank_f1" name="bank_f1" required>   
                                                <?php
                                                    if($row['bank_f1'])
                                                    {
                                                        ?>
                                                        <!-- <option disabled selected>Choose..</option> -->
                                                        <option selected value="<?php echo $row['bank_f1'] ?>"><?php echo $row['bank_f1'] ?></option>
                                                        <option value="Affin Bank">Affin Bank</option>
                                                        <option value="Affin Islamic Bank">Affin Islamic Bank</option>
                                                        <option value="Alliance Bank">Alliance Bank</option>
                                                        <option value="Alliance Islamic Bank">Alliance Islamic Bank</option>
                                                        <option value="AmBank Berhad">AmBank Berhad</option>
                                                        <option value="Bank Islam Malaysia Berhad">Bank Islam Malaysia Berhad</option>
                                                        <option value="Bank Muamalat Malaysia Berhad">Bank Muamalat Malaysia Berhad</option>
                                                        <option value="Bank Negara Malaysia">Bank Negara Malaysia</option>
                                                        <option value="Bank Rakyat">Bank Rakyat</option>
                                                        <option value="Bank Simpanan Nasional">Bank Simpanan Nasional</option>
                                                        <option value="CIMB Bank">CIMB Bank</option>
                                                        <option value="CIMB Islamic Bank">CIMB Islamic Bank</option>
                                                        <option value="Hong Leong Bank">Hong Leong Bank</option>
                                                        <option value="Hong Leong Islamic Bank">Hong Leong Islamic Bank</option>
                                                        <option value="Malayan Banking Berhad">Malayan Banking Berhad</option>
                                                        <option value="OCBC Bank">OCBC Bank</option>
                                                        <option value="Public Bankk">Public Bank</option>
                                                        <option value="RHB Islamic Bank">RHB Islamic Bank</option>
                                                        <option value="United Overseas Bank">United Overseas Bank</option>

                                                        <?php
                                                    }else {
                                                        ?>
                                                        <option disabled selected value="">Choose..</option>
                                                        <option value="Affin Bank">Affin Bank</option>
                                                        <option value="Affin Islamic Bank">Affin Islamic Bank</option>
                                                        <option value="Alliance Bank">Alliance Bank</option>
                                                        <option value="Alliance Islamic Bank">Alliance Islamic Bank</option>
                                                        <option value="AmBank Berhad">AmBank Berhad</option>
                                                        <option value="Bank Islam Malaysia Berhad">Bank Islam Malaysia Berhad</option>
                                                        <option value="Bank Muamalat Malaysia Berhad">Bank Muamalat Malaysia Berhad</option>
                                                        <option value="Bank Negara Malaysia">Bank Negara Malaysia</option>
                                                        <option value="Bank Rakyat">Bank Rakyat</option>
                                                        <option value="Bank Simpanan Nasional">Bank Simpanan Nasional</option>
                                                        <option value="CIMB Bank">CIMB Bank</option>
                                                        <option value="CIMB Islamic Bank">CIMB Islamic Bank</option>
                                                        <option value="Hong Leong Bank">Hong Leong Bank</option>
                                                        <option value="Hong Leong Islamic Bank">Hong Leong Islamic Bank</option>
                                                        <option value="Malayan Banking Berhad">Malayan Banking Berhad</option>
                                                        <option value="OCBC Bank">OCBC Bank</option>
                                                        <option value="Public Bankk">Public Bank</option>
                                                        <option value="RHB Islamic Bank">RHB Islamic Bank</option>
                                                        <option value="United Overseas Bank">United Overseas Bank</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Input field for account name -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Account Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['acc_name_f1']; ?>" id="acc_name_f1" name="acc_name_f1" required>
                                        </div>
                                    </div>

                                    <!-- Input field for account number -->
                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Account Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['acc_no_f1']; ?>" pattern="[0-9]{,30}" id="acc_no_f1" name="acc_no_f1" required>
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for EPF fund details section -->
                                    <h6><b>EPF FUND DETAILS</b></h6>

                                    <!-- Input field for account name -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['epf_name_f1']; ?>" id="epf_name_f1" name="epf_name_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for member number -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['epf_num_f1']; ?>" id="epf_num_f1" name="epf_num_f1">
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <!-- Heading for SOCSO details section -->
                                    <h6><b>SOCSO DETAILS</b></h6>
                                    <!-- Input field for account name -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['socso_name_f1']; ?>" id="socso_name_f1" name="socso_name_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for member number -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['socso_num_f1']; ?>"  id="socso_num_f1" name="socso_num_f1">
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- Heading for Income tax details section -->
                                    <h6><b>INCOME TAX DETAILS</b></h6>
                                    <!-- Input field for account name -->
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['tax_name_f1']; ?>" id="tax_name_f1" name="tax_name_f1">
                                        </div>
                                    </div>

                                    <!-- Input field for tax file number -->
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Tax File Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['tax_num_f1']; ?>" id="tax_num_f1" name="tax_num_f1">
                                        </div>
                                    </div>

                                    <!-- Button submit form -->
                                    <div class="row mb-3">
                                        <label for="" class="col-sm-2 form-label"></label>
                                        <div class="col-sm-10">
                                            <button type="submit" name="submit_form_1" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>

                                    <?php
                                            }
                                        }
                                    ?>

                                        

                                </form><!-- End Profile Edit Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <?php
            
        }else if($row1_permission['permission_f1'] == '1'){ // If permission allowed to edit
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body pt-3">
                                <!-- Profile Edit Form -->
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <?php
                                        // Get the 'user' parameter from the URL using GET method
                                        $id = $_GET['user'];
                                        
                                        // Formulate SQL query to retrieve data from 'user' and 'form_1' tables
                                        $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                                        $results = mysqli_query($link, $sqls);  // Execute the SQL query

                                        // Check if there are rows returned from the query
                                        if(mysqli_num_rows($results) > 0){
                                            // Iterate through the result set
                                            while($row = mysqli_fetch_assoc($results)){
                                        
                                    ?>

                                    <!-- Display the content of the $msg variable, if it exists -->
                                    <?php echo $msg; ?>

                                    <!-- Create a hidden input field with the 'user' parameter from the URL -->
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <?php
                                        // Get the 'user' parameter from the URL using GET method
                                        $user = $_GET['user'];

                                        // Formulate SQL query to retrieve data from 'user' table based on the 'user' parameter
                                        $select = "SELECT * FROM user WHERE form_userid = '$user'";

                                        // Execute the SQL query
                                        $sql2 = mysqli_query($link, $select);

                                        // Fetch the associative array representing the fetched row from the result set
                                        $row2222qq = mysqli_fetch_assoc($sql2);
                
                                        // Check if the 'companyidd' value in the fetched row is equal to "1"
                                        if($row2222qq['companyidd'] == "1"){
                                            ?>
                                                <!-- If 'companyidd' is "1", display a link to print personal details form for Fronix -->
                                                <div align="right">
                                                    <a href="print/personal_detail_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }else{
                                            ?>
                                                <!-- If 'companyidd' is not "1", display a link to print personal details form for Intralogyc -->
                                                <div align="right">
                                                    <a href="print/personal_detail_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }
                                    ?>
                                
                                    <h6><b>PERSONAL DETAILS</b></h6>
                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Staff ID <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control checking_staff_id" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['staffid_f1']; ?>" placeholder="FSB0001" id="staffid_f1" name="staffid_f1" required>
                                            <span class="error_staff_id" style="color: red;"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Full Name <span class="required">*</span></label>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" required>
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">IC / Passport <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label">Current Address <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1" class="form-control" name="address_f1" cols="50" rows="3" style="text-transform: capitalize;"><?php echo $row['address_f1']; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Input field for address per ic -->
                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label">Address (NRIC) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1_nric" class="form-control" name="address_f1_nric" cols="50" rows="3" style="text-transform: capitalize;" ><?php echo $row['address_f1_nric']; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Contact Numbers</label>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" id="hphome_f1" value="<?php echo $row['hphome_f1']; ?>" name="hphome_f1" placeholder="(HOME#)">
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="hp_f1" value="<?php echo $row['hp_f1']; ?>" name="hp_f1" placeholder="(HP#)" required>
                                        </div>
                                    </div>


                                    <div class="row mb-3">
                                        <label for="emailp" class="col-sm-2 form-label">Email Address (Personal) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailp_f1']; ?>" id="emailp_f1" name="emailp_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="emailc" class="col-sm-2 form-label">Email Address (Company) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">Gender <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-control sform" id="gender_f1" name="gender_f1" required>             
                                                <?php
                                                    if($row['gender_f1'] == "Male")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                            <option value="Female">Female</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['gender_f1'] == "Female"){
                                                        ?>
                                                            <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                            <option value="Male">Male</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="Female">Female</option>
                                                            <option value="Male">Male</option>
                                                            <option value="Other">Other</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="dob" class="col-sm-2 form-label">DOB <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" id="dob_f1" value="<?php echo $row['dob_f1']; ?>" onkeyup="getAgeVal(0)" onblur="getAgeVal(0);" name="dob_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="age" class="col-sm-2 form-label">Age <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" patern="[0-9]" id="age_f1" value="<?php echo $row['age_f1']; ?>" name="age_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="nationality" class="col-sm-2 form-label">Nationality <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <!-- Dropdown for selecting nationality with custom styles and required attribute -->
                                            <select style="width: 100% !important;" id="nationality_f1" name="nationality_f1" class="form-select" required>
                                                <option selected value="0" disabled>Choose..</option>   <!-- Default option with disabled attribute -->
                                                <?php
                                                    // SQL query to fetch data from 'form_1' table based on 'user' ID
                                                    $tprojectcm ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                                    $sqlprojectcm = mysqli_query($link, $tprojectcm);
                                                    $rowprojectpmm = mysqli_fetch_assoc($sqlprojectcm); // Fetch the row from the result set

                                                    // SQL query to fetch all nationalities
                                                    $querymm = "SELECT * FROM nationality";
                                                    $resultmm = mysqli_query($link, $querymm);  
                                                ?>

                                                <!-- Loop through each nationality and create an option in the dropdown -->
                                                <?php foreach($resultmm as $rowsm):?>

                                                    <option value="<?php echo $rowsm['name_n']; ?>"<?php if($rowsm['name_n'] == $rowprojectpmm['nationality_f1']) echo 'selected="selected"'; ?>>
                                                    <?php echo $rowsm['name_n']; ?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="pob" class="col-sm-2 form-label">Place of Birth <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="pob_f1" style="text-transform: capitalize;" value="<?php echo $row['pob_f1']; ?>" name="pob_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="race" class="col-sm-2 form-label">Race <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="race_f1" name="race_f1" class="form-select" required>
                                                <?php
                                                    if($row['race_f1'] == "Chinese")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                            <option value="Indian">Indian</option>
                                                            <option value="Malay">Malay</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Indian"){
                                                        ?>
                                                            <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                            <option value="Chinese">Chinese</option>
                                                            <option value="Malay">Malay</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Malay"){
                                                        ?>
                                                            <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                            <option value="Chinese">Chinese</option>
                                                            <option value="Indian">Indian</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['race_f1'] == "Other"){
                                                        ?>
                                                            <option value="<?php echo $row['race_f1'] ?>"><?php echo $row['race_f1'] ?></option>
                                                            <option value="Chinese">Chinese</option>
                                                            <option value="Indian">Indian</option>
                                                            <option value="Malay">Malay</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option selected disabled value="">Choose..</option>
                                                            <option value="Chinese">Chinese</option>
                                                            <option value="Indian">Indian</option>
                                                            <option value="Malay">Malay</option>
                                                            <option value="Other">Other</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Religion <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="religion_f1" name="religion_f1" class="form-select" required>
                                                <option selected disabled value="">Choose..</option>
                                                <option value="Buddhist" <?php echo ($row['religion_f1'] === 'Buddhist') ? 'selected' : ''; ?>>Buddhist</option>
                                                <option value="Christian" <?php echo ($row['religion_f1'] === 'Christian') ? 'selected' : ''; ?>>Christian</option>
                                                <option value="Islam" <?php echo ($row['religion_f1'] === 'Islam') ? 'selected' : ''; ?>>Islam</option>
                                                <option value="Hindu" <?php echo ($row['religion_f1'] === 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                                                <option value="Other" <?php echo ($row['religion_f1'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>

                                            <div id="other_religion_input" <?php echo ($row['religion_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input class="form-control" type="text" name="other_religion_f1" placeholder="Enter your religion" value="<?php echo ($row['religion_f1'] === 'Other') ? $row['other_religion_f1'] : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Marital Status <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-select" id="status_f1" name="status_f1" required>    
                                                <?php
                                                    if($row['status_f1'] == "Married")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                            <option value="Single">Single</option>
                                                            <option value="Divorced">Divorced</option>
                                                            <option value="Widow">Widow</option>
                                                        <?php
                                                    }else if($row['status_f1'] == "Single"){
                                                        ?>
                                                            <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                            <option value="Married">Married</option>
                                                            <option value="Divorced">Divorced</option>
                                                            <option value="Widow">Widow</option>

                                                        <?php
                                                    }else if($row['status_f1'] == "Divorced"){
                                                        ?>
                                                            <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                            <option value="Married">Married</option>
                                                            <option value="Single">Single</option>
                                                            <option value="Widow">Widow</option>

                                                        <?php
                                                    }else if($row['status_f1'] == "Widow"){
                                                        ?>
                                                            <option value="<?php echo $row['status_f1'] ?>"><?php echo $row['status_f1'] ?></option>
                                                            <option value="Married">Married</option>
                                                            <option value="Single">Single</option>
                                                            <option value="Divorced">Divorced</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="Married">Married</option>
                                                            <option value="Single">Single</option>
                                                            <option value="Divorced">Divorced</option>
                                                            <option value="Widow">Widow</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="vehicle-no" class="col-sm-2 form-label">Vehicle No</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['vehicle_no_f1']; ?>" id="vehicle_no_f1"  name="vehicle_no_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="vehicle_type" class="col-sm-2 form-label">Vehicle Type</label>
                                        <div class="col-sm-10">
                                            
                                            <select style="width: 100% !important;" class="form-select" id="vehicle_type_f1" name="vehicle_type_f1">  
                                                <?php
                                                    if($row['vehicle_type_f1'] == "Car")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['vehicle_type_f1'] ?>"><?php echo $row['vehicle_type_f1'] ?></option>
                                                            <option value="Motorcycle">Motorcycle</option>

                                                        <?php
                                                    }else if($row['vehicle_type_f1'] == "Motorcycle"){
                                                        ?>
                                                            <option value="<?php echo $row['vehicle_type_f1'] ?>"><?php echo $row['vehicle_type_f1'] ?></option>
                                                            <option value="Car">Car</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected>Choose..</option>
                                                            <option value="Car">Car</option>
                                                            <option value="Motorcycle">Motorcycle</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="hwd" class="col-sm-2 form-label">Home-Work Distance (km) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['hwd_f1']; ?>" id="hwd_f1" name="hwd_f1" required>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>DEPENDANT</b></h6>

                                    <div class="row mb-3">
                                        <label for="sn"  class="col-sm-2 form-label">Spouse Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['sn_f1']; ?>" class="form-control" id="sn_f1" name="sn_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="sin"  class="col-sm-2 form-label">Spouse Identification No.</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['sin_f1']; ?>" id="sin_f1" name="sin_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="noc"  class="col-sm-2 form-label">Number Of Children </label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" value="<?php echo $row['noc_f1']; ?>" id="noc_f1" name="noc_f1">
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EDUCATION</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Certificate Level <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-select" id="cl_f1" name="cl_f1" required>  
                                                <?php
                                                    if($row['cl_f1'] == "SPM")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="Master">Master</option>
                                                            <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Diploma"){
                                                        ?>
                                                        <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="Master">Master</option>
                                                            <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Degree"){
                                                        ?>
                                                            <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Master">Master</option>
                                                            <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "Master"){
                                                        ?>
                                                            <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="PHD">PHD</option>

                                                        <?php
                                                    }else if($row['cl_f1'] == "PHD"){
                                                        ?>
                                                            <option value="<?php echo $row['cl_f1'] ?>"><?php echo $row['cl_f1'] ?></option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="Master">Master</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="SPM">SPM</option>
                                                            <option value="Diploma">Diploma</option>
                                                            <option value="Degree">Degree</option>
                                                            <option value="Master">Master</option>
                                                            <option value="PHD">PHD</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Field Of Study <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['fos_f1']; ?>" style="text-transform: capitalize;" id="fos_f1" name="fos_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">School / College <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['school_f1']; ?>" id="school_f1" name="school_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Upload Education Certificate </label>
                                        <div class="col-sm-10">
                                            <!-- Input for uploading files with multiple attribute -->
                                            <input type="file" class="form-control" id="file" name="file[]" multiple>
                                            <br>
                                            <?php
                                                // Get the 'user' parameter from the URL using GET method
                                                $user = $_GET['user'];

                                                // SQL query to select education certificates for the given user
                                                $select_file = "SELECT * FROM education_certificate WHERE user_id_c = '$user'";

                                                // Execute the SQL query
                                                $query_file = mysqli_query($link, $select_file);

                                                // Iterate through each education certificate
                                                while($info=mysqli_fetch_array($query_file)){
                                                    $img_file = $info['certificate'];
                                                    ?>
                                                    <!-- Display each education certificate with delete and download options -->
                                                    <ul>

                                                        <li style="font-size: 13px; line-height: 0.5em;"><?php echo $img_file; ?> [<input type="hidden" data-id="delete_id_value_file_upload" class="delete_id_value_file_upload" value="<?php echo $row['c_id']; ?>"><a href="javascript:void(0)" type="button" title="delete" 
                                                        class="deleteFileUpload" data-id="<?php echo $info['ec_id']; ?>"><i style="color: red; " title="delete" class="bi bi-trash"></i></a>] [<a href="download_certificate.php?file=<?php echo $info['certificate']; ?>"><i title="download" class="bi bi-download"></i></a>]</li>
                                                    </ul> 

                                                    <?php
                                                
                                                }
                                            ?>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EMERGENCY CONTACT</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Contact Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['contact_name_f1']; ?>" class="form-control" id="contact_name_f1" name="contact_name_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Contact Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['contact_number_f1']; ?>" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="contact_number_f1" name="contact_number_f1" required>
                                        </div>
                                    </div>
                                
                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Relationship <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" id="relationship_f1" name="relationship_f1" class="form-select" required>
                                                <option selected disabled value="">Choose..</option>
                                                <option value="Father" <?php echo ($row['relationship_f1'] === 'Father') ? 'selected' : ''; ?>>Father</option>
                                                <option value="Mother" <?php echo ($row['relationship_f1'] === 'Mother') ? 'selected' : ''; ?>>Mother</option>
                                                <option value="Sibling" <?php echo ($row['relationship_f1'] === 'Sibling') ? 'selected' : ''; ?>>Sibling</option>
                                                <option value="Spouse" <?php echo ($row['relationship_f1'] === 'Spouse') ? 'selected' : ''; ?>>Spouse</option>
                                                <option value="Other" <?php echo ($row['relationship_f1'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>

                                            <div id="other_relationship_input" <?php echo ($row['relationship_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input class="form-control" type="text" name="other_relationship_f1" placeholder="Enter your relationship" value="<?php echo ($row['relationship_f1'] === 'Other') ? $row['other_relationship_f1'] : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>BANK DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Name of Bank <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                    
                                            <select style="width: 100% !important;" class="form-select" id="bank_f1" name="bank_f1" required>   
                                                <?php
                                                    if($row['bank_f1'])
                                                    {
                                                        ?>
                                                        <!-- <option disabled selected>Choose..</option> -->
                                                        <option selected value="<?php echo $row['bank_f1'] ?>"><?php echo $row['bank_f1'] ?></option>
                                                        <option value="Affin Bank">Affin Bank</option>
                                                        <option value="Affin Islamic Bank">Affin Islamic Bank</option>
                                                        <option value="Alliance Bank">Alliance Bank</option>
                                                        <option value="Alliance Islamic Bank">Alliance Islamic Bank</option>
                                                        <option value="AmBank Berhad">AmBank Berhad</option>
                                                        <option value="Bank Islam Malaysia Berhad">Bank Islam Malaysia Berhad</option>
                                                        <option value="Bank Muamalat Malaysia Berhad">Bank Muamalat Malaysia Berhad</option>
                                                        <option value="Bank Negara Malaysia">Bank Negara Malaysia</option>
                                                        <option value="Bank Rakyat">Bank Rakyat</option>
                                                        <option value="Bank Simpanan Nasional">Bank Simpanan Nasional</option>
                                                        <option value="CIMB Bank">CIMB Bank</option>
                                                        <option value="CIMB Islamic Bank">CIMB Islamic Bank</option>
                                                        <option value="Hong Leong Bank">Hong Leong Bank</option>
                                                        <option value="Hong Leong Islamic Bank">Hong Leong Islamic Bank</option>
                                                    <option value="Malayan Banking Berhad">Malayan Banking Berhad</option>
                                                        <option value="OCBC Bank">OCBC Bank</option>
                                                        <option value="Public Bankk">Public Bank</option>
                                                        <option value="RHB Islamic Bank">RHB Islamic Bank</option>
                                                        <option value="United Overseas Bank">United Overseas Bank</option>

                                                        <?php
                                                    }else {
                                                        ?>
                                                        <option disabled selected value="">Choose..</option>
                                                        <option value="Affin Bank">Affin Bank</option>
                                                        <option value="Affin Islamic Bank">Affin Islamic Bank</option>
                                                        <option value="Alliance Bank">Alliance Bank</option>
                                                        <option value="Alliance Islamic Bank">Alliance Islamic Bank</option>
                                                        <option value="AmBank Berhad">AmBank Berhad</option>
                                                        <option value="Bank Islam Malaysia Berhad">Bank Islam Malaysia Berhad</option>
                                                        <option value="Bank Muamalat Malaysia Berhad">Bank Muamalat Malaysia Berhad</option>
                                                        <option value="Bank Negara Malaysia">Bank Negara Malaysia</option>
                                                        <option value="Bank Rakyat">Bank Rakyat</option>
                                                        <option value="Bank Simpanan Nasional">Bank Simpanan Nasional</option>
                                                        <option value="CIMB Bank">CIMB Bank</option>
                                                        <option value="CIMB Islamic Bank">CIMB Islamic Bank</option>
                                                        <option value="Hong Leong Bank">Hong Leong Bank</option>
                                                        <option value="Hong Leong Islamic Bank">Hong Leong Islamic Bank</option>
                                                    <option value="Malayan Banking Berhad">Malayan Banking Berhad</option>
                                                        <option value="OCBC Bank">OCBC Bank</option>
                                                        <option value="Public Bankk">Public Bank</option>
                                                        <option value="RHB Islamic Bank">RHB Islamic Bank</option>
                                                        <option value="United Overseas Bank">United Overseas Bank</option>
                                                        <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Account Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['acc_name_f1']; ?>" id="acc_name_f1" name="acc_name_f1" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Account Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['acc_no_f1']; ?>" pattern="[0-9]{,30}" id="acc_no_f1" name="acc_no_f1" required>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EPF FUND DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['epf_name_f1']; ?>" id="epf_name_f1" name="epf_name_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['epf_num_f1']; ?>" id="epf_num_f1" name="epf_num_f1">
                                        </div>
                                    </div>

                                        
                                    <hr>
                                    <h6><b>SOCSO DETAILS</b></h6>
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['socso_name_f1']; ?>" id="socso_name_f1" name="socso_name_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['socso_num_f1']; ?>"  id="socso_num_f1" name="socso_num_f1">
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>INCOME TAX DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['tax_name_f1']; ?>" id="tax_name_f1" name="tax_name_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Tax File Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['tax_num_f1']; ?>" id="tax_num_f1" name="tax_num_f1">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="" class="col-sm-2 form-label"></label>
                                        <div class="col-sm-10">
                                            <button type="submit" name="submit_form_1" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>

                                    <?php
                                            }
                                        }   
                                    ?>

                                    

                                </form><!-- End Profile Edit Form -->

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }else if($row1_permission['permission_f1'] == '0'){
            ?>
            <section class="section profile">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body pt-3">
                                <!-- Profile Edit Form -->
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <?php
                                        $id = $_GET['user'];
                                        
                                        $sqls = "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 WHERE form_userid='$id'";
                                        $results = mysqli_query($link, $sqls);
                                        if(mysqli_num_rows($results) > 0){
                                        while($row = mysqli_fetch_assoc($results)){   
                                    ?>

                                    <?php echo $msg; ?>
                                    <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                    <?php
                                        $user = $_GET['user'];
                                        $select = "SELECT * FROM user WHERE form_userid = '$user'";
                                        $sql2 = mysqli_query($link, $select);
                                        $row2222qq = mysqli_fetch_assoc($sql2);
                    
                                        if($row2222qq['companyidd'] == "1"){
                                            ?>
                                                <div align="right">
                                                    <a href="print/personal_detail_form_fronix.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }else{
                                            ?>
                                                <div align="right">
                                                    <a href="print/personal_detail_form_intralogyc.php?user=<?php echo $_GET['user']; ?>" target="_blank"><p class="bi bi-printer"> [Print]</p></a>
                                                </div>
                                            <?php
                                        }
                                    ?>
                                    
                                    <h6><b>PERSONAL DETAILS</b></h6>
                                

                                    <div class="row mb-3">
                                        <label for="staffid" class="col-sm-2 form-label">Staff ID <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control checking_staff_id" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['staffid_f1']; ?>" placeholder="FSB0001" id="staffid_f1" name="staffid_f1" readonly>
                                            <span class="error_staff_id" style="color: red;"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Full Name <span class="required">*</span></label>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" onkeyup="this.value = this.value.toUpperCase();" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">IC / Passport <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label">Current Address <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1" class="form-control" name="address_f1" cols="50" rows="3" style="text-transform: capitalize;" readonly><?php echo $row['address_f1']; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Input field for address per ic -->
                                    <div class="row mb-3">
                                        <label for="address" class="col-sm-2 form-label">Address (NRIC) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <textarea id="address_f1_nric" class="form-control" name="address_f1_nric" cols="50" rows="3" style="text-transform: capitalize;" readonly><?php echo $row['address_f1_nric']; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="firstname" class="col-sm-2 form-label">Contact Numbers</label>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" id="hphome_f1" value="<?php echo $row['hphome_f1']; ?>" name="hphome_f1" placeholder="(HOME#)" readonly>
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="tel" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="hp_f1" value="<?php echo $row['hp_f1']; ?>" name="hp_f1" placeholder="(HP#)" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="emailp" class="col-sm-2 form-label">Email Address (Personal) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailp_f1']; ?>" id="emailp_f1" name="emailp_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="emailc" class="col-sm-2 form-label">Email Address (Company) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="ic/passport" class="col-sm-2 form-label">Gender <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <select style="width: 100% !important;" class="form-control sform" id="gender_f1" name="gender_f1" readonly>             
                                                
                                                <?php
                                                    if($row['gender_f1'] == "Male")
                                                    {
                                                        ?>
                                                            <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                            <option value="Female">Female</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else if($row['gender_f1'] == "Female"){
                                                        ?>
                                                            <option value="<?php echo $row['gender_f1'] ?>"><?php echo $row['gender_f1'] ?></option>
                                                            <option value="Male">Male</option>
                                                            <option value="Other">Other</option>

                                                        <?php
                                                    }else{
                                                        ?>
                                                            <option disabled selected value="">Choose..</option>
                                                            <option value="Female">Female</option>
                                                            <option value="Male">Male</option>
                                                            <option value="Other">Other</option>
                                                        <?php
                                                    }
                                                ?>
                                            
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="dob" class="col-sm-2 form-label">DOB <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" id="dob_f1" value="<?php echo $row['dob_f1']; ?>" onkeyup="getAgeVal(0)" onblur="getAgeVal(0);" name="dob_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="age" class="col-sm-2 form-label">Age <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" patern="[0-9]" id="age_f1" value="<?php echo $row['age_f1']; ?>" name="age_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="nationality" class="col-sm-2 form-label">Nationality <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="nationality_f1" style="text-transform: capitalize;" value="<?php echo $row['nationality_f1']; ?>" name="nationality_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="pob" class="col-sm-2 form-label">Place of Birth <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="pob_f1" style="text-transform: capitalize;" value="<?php echo $row['pob_f1']; ?>" name="pob_f1" readonly>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <label for="race" class="col-sm-2 form-label">Race <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="race_f1" name="race_f1" value="<?php echo $row['race_f1']; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Religion <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="religion_f1" name="religion_f1" value="<?php echo $row['religion_f1']; ?>" readonly>
                                            <div id="other_religion_input" <?php echo ($row['religion_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input readonly class="form-control" type="text" name="other_religion_f1" placeholder="Enter your religion" value="<?php echo ($row['religion_f1'] === 'Other') ? $row['other_religion_f1'] : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="religion" class="col-sm-2 form-label">Marital Status <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="status_f1" name="status_f1" value="<?php echo $row['status_f1']; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="vehicle-no" class="col-sm-2 form-label">Vehicle No</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['vehicle_no_f1']; ?>" id="vehicle_no_f1"  name="vehicle_no_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="vehicle_type" class="col-sm-2 form-label">Vehicle Type</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="vehicle_type_f1" name="vehicle_type_f1" value="<?php echo $row['vehicle_type_f1']; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="hwd" class="col-sm-2 form-label">Home-Work Distance (km) <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['hwd_f1']; ?>" id="hwd_f1" name="hwd_f1" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>DEPENDANT</b></h6>

                                    <div class="row mb-3">
                                        <label for="sn"  class="col-sm-2 form-label">Spouse Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['sn_f1']; ?>" class="form-control" id="sn_f1" name="sn_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="sin"  class="col-sm-2 form-label">Spouse Identification No.</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['sin_f1']; ?>" id="sin_f1" name="sin_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="noc"  class="col-sm-2 form-label">Number Of Children </label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" value="<?php echo $row['noc_f1']; ?>" id="noc_f1" name="noc_f1" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EDUCATION</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Certificate Level <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="cl_f1" value="<?php echo $row['cl_f1']; ?>" name="cl_f1" readonly>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Field Of Study <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['fos_f1']; ?>" style="text-transform: capitalize;" id="fos_f1" name="fos_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">School / College <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['school_f1']; ?>" id="school_f1" name="school_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Education Certificate </label>
                                        <div class="col-sm-10">
                                            <br>
                                            <?php
                                                $user = $_GET['user'];
                                                $select_file = "SELECT * FROM education_certificate WHERE user_id_c = '$user'";
                                                $query_file = mysqli_query($link, $select_file);
                                                while($info=mysqli_fetch_array($query_file)){
                                                    $img_file = $info['certificate'];
                                                    ?>
                                                    <ul>

                                                        <li style="font-size: 13px; line-height: 0.5em;"><?php echo $img_file; ?> [<a href="download_certificate.php?file=<?php echo $info['certificate']; ?>"><i title="download" class="bi bi-download"></i></a>]</li>
                                                    </ul> 

                                                    <?php
                                                
                                                }
                                            ?>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EMERGENCY CONTACT</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Contact Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['contact_name_f1']; ?>" class="form-control" id="contact_name_f1" name="contact_name_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Contact Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['contact_number_f1']; ?>" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="contact_number_f1" name="contact_number_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Relationship <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['relationship_f1']; ?>" class="form-control" id="relationship_f1" name="relationship_f1" readonly>
                                            <div id="other_relationship_input" <?php echo ($row['relationship_f1'] === 'Other') ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                                                <input readonly class="form-control" type="text" name="other_relationship_f1" placeholder="Enter your relationship" value="<?php echo ($row['relationship_f1'] === 'Other') ? $row['other_relationship_f1'] : ''; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>BANK DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Name of Bank <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" pattern="[a-zA-Z\s]+" style="text-transform: capitalize;" value="<?php echo $row['bank_f1']; ?>" class="form-control" id="bank_f1" name="bank_f1" readonly>
                                    
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Account Name <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['acc_name_f1']; ?>" id="acc_name_f1" name="acc_name_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="school"  class="col-sm-2 form-label">Account Number <span class="required">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['acc_no_f1']; ?>" pattern="[0-9]{,30}" id="acc_no_f1" name="acc_no_f1" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>EPF FUND DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['epf_name_f1']; ?>" id="epf_name_f1" name="epf_name_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number </label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['epf_num_f1']; ?>" id="epf_num_f1" name="epf_num_f1" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>SOCSO DETAILS</b></h6>

                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['socso_name_f1']; ?>" id="socso_name_f1" name="socso_name_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Member Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['socso_num_f1']; ?>"  id="socso_num_f1" name="socso_num_f1" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6><b>INCOME TAX DETAILS</b></h6>
                                
                                    <div class="row mb-3">
                                        <label for="cl"  class="col-sm-2 form-label">Account Name</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" style="text-transform: capitalize;" value="<?php echo $row['tax_name_f1']; ?>" id="tax_name_f1" name="tax_name_f1" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fos"  class="col-sm-2 form-label">Tax File Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" value="<?php echo $row['tax_num_f1']; ?>" id="tax_num_f1" name="tax_num_f1" readonly>
                                        </div>
                                    </div>

                                    <?php
                                    }
                                    }
                                    ?>
                                </form><!-- End Profile Edit Form -->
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#religion_f1").change(function () {
                if ($(this).val() === "Other") {
                    $("#other_religion_input").show();
                } else {
                    $("#other_religion_input").hide();
                }
            });

            // Trigger the change event on page load
            $("#religion_f1").trigger("change");
        });
    </script>

    <script>
        $(document).ready(function () {
            $("#relationship_f1").change(function () {
                if ($(this).val() === "Other") {
                    $("#other_relationship_input").show();
                } else {
                    $("#other_relationship_input").hide();
                }
            });

            // Trigger the change event on page load
            $("#relationship_f1").trigger("change");
        });
    </script>

    <!-- check if file too big for upload certificate -->
    <script>
        // Add an event listener to the file input element
        const fileInput = document.getElementById('file');
        fileInput.addEventListener('change', function () {
            const files = this.files;
            for (let i = 0; i < files.length; i++) {
                const fileSize = files[i].size; // Size in bytes
                const maxSize = 10 * 1024 * 1024; // 10MB in bytes

                if (fileSize > maxSize) {
                    alert('File size exceeds 10MB: ' + files[i].name);
                    // Clear the file input (optional)
                    this.value = '';
                }
            }
        });
    </script>

