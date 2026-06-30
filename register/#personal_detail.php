<?php

    // Include database connection, header file
    require_once "../database/db.php";
    include 'header-login.php';

    // Initialized some variables
    $user = $_GET['user'];
    $msg = "";
    $msg_err_input = "";
    $today = date("d/m/Y"); 
    $msg_del_file = "";

    // Database: form_1
    if(isset($_POST['submit_form_1'])){

        // User details
        $user = $_POST['user'];
        $company = $_POST['company'];
        $staffid_f1 = $_POST['staffid_f1'];
        $firstname_f1 = $link -> real_escape_string($_POST['firstname_f1']);
        $lastname_f1 = $link -> real_escape_string($_POST['lastname_f1']);
        $ic_passport_f1 = $_POST['ic_passport_f1'];
        $address_f1 = $link -> real_escape_string($_POST['address_f1']);
        $hphome_f1 = $_POST['hphome_f1'];
        $hp_f1 = $_POST['hp_f1'];
        $emailp_f1 = $_POST['emailp_f1'];
        $emailc_f1 = $_POST['emailc_f1'];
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

        // dependant
        $sn_f1 = $link -> real_escape_string($_POST['sn_f1']);
        $sin_f1 = $link -> real_escape_string($_POST['sin_f1']);
        $noc_f1 = $link -> real_escape_string($_POST['noc_f1']);

        // education
        $cl_f1 = $link -> real_escape_string($_POST['cl_f1']);
        $fos_f1 = $link -> real_escape_string($_POST['fos_f1']);
        $school_f1 = $link -> real_escape_string($_POST['school_f1']);

        // emergency contact
        $contact_name_f1 = $link -> real_escape_string($_POST['contact_name_f1']);
        $contact_number_f1 = $_POST['contact_number_f1'];
        $relationship_f1 = $_POST['relationship_f1'];
        $other_relationship_f1 = $link -> real_escape_string($_POST['other_relationship_f1']);
    
        //Bank details
        $bank_f1 = $_POST['bank_f1'];
        $acc_name_f1 = $_POST['acc_name_f1'];
        $acc_no_f1 = $_POST['acc_no_f1'];

        //epf fund details
        $epf_name_f1 = $_POST['epf_name_f1'];
        $epf_num_f1 = $_POST['epf_num_f1'];

        //socso details
        $socso_name_f1 = $_POST['socso_name_f1'];
        $socso_num_f1 = $_POST['socso_num_f1'];

        //tax details
        $tax_name_f1 = $_POST['tax_name_f1'];
        $tax_num_f1 = $_POST['tax_num_f1'];

        // Count total files
        $totalfiles = count($_FILES['file']['name']);

        if(!empty($nationality_f1) || !empty($gender_f1) || !empty($race_f1) || !empty($religion_f1) || !empty($status_f1) || !empty($cl_f1) || !empty($relationship_f1) || !empty($bank_f1)){

            // Looping over all files
            for ($i = 0; $i < $totalfiles; $i++) {
                $filename = $_FILES['file']['name'][$i];
                $fileSize = $_FILES["file"]["size"][$i]; // Get the file size in bytes
            
                // Define a maximum file size (in bytes)
                $maxFileSize = 10485760; // For example, 10 MB (10 * 1024 * 1024 bytes)
            
                // Check if the file size exceeds the maximum allowed size
                if ($fileSize <= $maxFileSize) {
                    if (move_uploaded_file($_FILES["file"]["tmp_name"][$i], '../certificate_upload/' . $filename)) {
                        // Image db insert sql
                        $insert = "INSERT INTO education_certificate(user_id_c, certificate, uploaded_on, status) VALUES ('$user', '$filename', NOW(), 1)";
                        if (mysqli_query($link, $insert)) {
                            $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Personal particular form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                        } else {
                            echo 'Error: ' . mysqli_error($link);
                        }
                    } else {
                        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Please upload your certificate! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                    }
                } else {
                    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>File size exceeds the maximum allowed size (10 MB). Please upload a smaller file. <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                }
            }
            
            $checkuserid = "SELECT * FROM form_1 WHERE user_id_f1='$user' LIMIT 1";
            $res_u = mysqli_query($link, $checkuserid);

            if(mysqli_num_rows($res_u) > 0){

                // Record with the given user_id_f1 exists, so update it
                $query_run = mysqli_query($link, "UPDATE `form_1` SET `last_update` = '$today', `staffid_f1` = '$staffid_f1', `firstname_f1` = '$firstname_f1', `lastname_f1` = '$lastname_f1', `ic_passport_f1` = '$ic_passport_f1', `address_f1` = '$address_f1', `hphome_f1` = '$hphome_f1', `hp_f1` = '$hp_f1', `emailp_f1` = '$emailp_f1', `emailc_f1` = '$emailc_f1', `gender_f1` = '$gender_f1', `age_f1` = '$age_f1', `dob_f1` = '$dob_f1', `nationality_f1` = '$nationality_f1', `pob_f1` = '$pob_f1', `race_f1` = '$race_f1', `religion_f1` = '$religion_f1', other_religion_f1 = '$other_religion_f1', `status_f1` = '$status_f1', `vehicle_no_f1` = '$vehicle_no_f1', `vehicle_type_f1` = '$vehicle_type_f1', `hwd_f1` = '$hwd_f1', `sn_f1` = '$sn_f1', `sin_f1` = '$sin_f1', `noc_f1` = '$noc_f1', `cl_f1` = '$cl_f1', `fos_f1` = '$fos_f1', `school_f1` = '$school_f1', `contact_name_f1` = '$contact_name_f1', `contact_number_f1` = '$contact_number_f1', `relationship_f1` = '$relationship_f1', `other_relationship_f1` = '$other_relationship_f1', `bank_f1` = '$bank_f1', `acc_name_f1` = '$acc_name_f1', `acc_no_f1` = '$acc_no_f1', `epf_name_f1` = '$epf_name_f1', `epf_num_f1` = '$epf_num_f1', `socso_name_f1` = '$socso_name_f1', `socso_num_f1` = '$socso_num_f1', `tax_name_f1` = '$tax_name_f1', `tax_num_f1` = '$tax_num_f1', `permission_f1` = '0' WHERE `user_id_f1` = '$user'") or die(mysqli_error());

                if($query_run){

                    $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Personal particular form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";

                    
                }else{
                    
                    // header("location: personal_detail.php?user={$user}");
                    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                }

            }else{
                // Record with the given user_id_f1 does not exist, so insert a new record

            // Check if a record with the same staffid_f1 exists in form_1
            $checkStaffIdForm1 = "SELECT * FROM form_1 WHERE staffid_f1='$staffid_f1' LIMIT 1";
            $resStaffIdForm1 = mysqli_query($link, $checkStaffIdForm1);

            // Check if a record with the same staffid_f1 exists in other forms (modify as needed)
                $checkStaffIdOtherForm = "SELECT * FROM form_1 WHERE staffid_f1='$staffid_f1' LIMIT 1";
                $resStaffIdOtherForm = mysqli_query($link, $checkStaffIdOtherForm);

                if (mysqli_num_rows($resStaffIdForm1) > 0 || mysqli_num_rows($resStaffIdOtherForm) > 0) {
                    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Staff ID already exists! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                } else {
                    // Insert a new record
                    $sql_st = "INSERT INTO form_1 (user_id_f1, last_update, staffid_f1, firstname_f1, lastname_f1, ic_passport_f1, address_f1, hphome_f1, hp_f1, emailp_f1, emailc_f1, gender_f1, age_f1, dob_f1, nationality_f1, pob_f1, race_f1, religion_f1, other_religion_f1, status_f1, vehicle_no_f1, vehicle_type_f1, hwd_f1, sn_f1, sin_f1, noc_f1, cl_f1, fos_f1, school_f1, contact_name_f1, contact_number_f1, relationship_f1, other_relationship_f1, bank_f1, acc_name_f1, acc_no_f1, epf_name_f1, epf_num_f1, socso_name_f1, socso_num_f1, tax_name_f1, tax_num_f1, permission_f1) VALUES ('$user', '$today', '$staffid_f1', '$firstname_f1', '$lastname_f1', '$ic_passport_f1', '$address_f1', '$hphome_f1', '$hp_f1', '$emailp_f1', '$emailc_f1', '$gender_f1', '$age_f1', '$dob_f1', '$nationality_f1', '$pob_f1', '$race_f1', '$religion_f1', '$other_religion_f1','$status_f1', '$vehicle_no_f1', '$vehicle_type_f1', '$hwd_f1', '$sn_f1', '$sin_f1', '$noc_f1', '$cl_f1', '$fos_f1', '$school_f1', '$contact_name_f1', '$contact_number_f1', '$relationship_f1', '$other_relationship_f1', '$bank_f1', '$acc_name_f1', '$acc_no_f1', '$epf_name_f1', '$epf_num_f1', '$socso_name_f1', '$socso_num_f1', '$tax_name_f1', '$tax_num_f1', '0')";
                    $query_sql_st = mysqli_query($link, $sql_st);


                    if($query_sql_st){
                        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Personal particular form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                    
                    }else{
                    
                        // header("location: personal_detail.php?user={$user}");
                        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed update ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                    }
                }


            }
            
        }


    

        

    }
?>

                                


                                <div class="card">
                                    <div class="card-body card-register">
                                        <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Personal Particular Form</h5>
                                        <h6 style="color: red;">
                                    **Please make sure you submit all required forms. Incomplete submissions will not be processed. Thank you.
                                    </h6><br>
                                    </div>

                                    <form id="form" class="mb-3" action="" method="POST" enctype='multipart/form-data'>

                                        <?php
                                            // Retrieve information from the "form_1" table for a specific user
                                            $select_form_1 ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                            $sql2 = mysqli_query($link, $select_form_1);
                                            $row = mysqli_fetch_assoc($sql2);   // Fetch the result as an associative array
                                            
                                        ?>
                                        <!-- Display message -->
                                        <?php echo $msg; ?>
                                            
                                        <!-- Input hidden -->
                                        <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" >

                                        <h6><b>PERSONAL DETAILS</b></h6>

                                        <div class="row mb-3">
                                            <label for="staffid" class="col-sm-2 form-label">Staff ID <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control checking_staff_id" value="<?php echo $row['staffid_f1']; ?>" placeholder="FSB0001" onkeyup="this.value = this.value.toUpperCase();" id="staffid_f1" name="staffid_f1" required>
                                            <span class="error_staff_id" style="color: red;"></span>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="firstname" class="col-sm-2 form-label">Full Name <span class="required">*</span></label>
                                            <div class="col-sm-5">
                                                <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']; ?>" class="form-control" id="firstname_f1" name="firstname_f1" onkeyup="this.value = this.value.toUpperCase();" required>
                                            </div>
                                            <div class="col-sm-5">
                                                <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']; ?>" class="form-control" id="lastname_f1" name="lastname_f1" onkeyup="this.value = this.value.toUpperCase();" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="ic/passport" class="col-sm-2 form-label">IC / Passport <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" max="10" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']; ?>" id="ic_passport_f1" name="ic_passport_f1" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="address" class="col-sm-2 form-label">Address <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <textarea required id="address_f1" class="form-control" name="address_f1" rows="3" cols="50" style="text-transform: capitalize;"><?php echo $row['address_f1']; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="firstname" class="col-sm-2 form-label">Contact Numbers</label>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control"  id="hphome_f1" value="<?php echo $row['hphome_f1']; ?>" name="hphome_f1" placeholder="(HOME#)">
                                            </div>
                                            <div class="col-sm-5">
                                                <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="hp_f1" value="<?php echo $row['hp_f1']; ?>" name="hp_f1" placeholder="(HP)*" required>
                                            </div>
                                        </div>


                                        <div class="row mb-3">
                                            <label for="emailp" class="col-sm-2 form-label">Email Address (Personal) <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control checking_email_personal" value="<?php echo $row['emailp_f1']; ?>" id="emailp_f1" name="emailp_f1" required>
                                                <span class="error_emailp" style="color: red;"></span>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="emailc" class="col-sm-2 form-label">Email Address (Company) <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control checking_email_company" value="<?php echo $row['emailc_f1']; ?>" id="emailc_f1" name="emailc_f1" required>
                                                <span class="error_emailc" style="color: red;"></span>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="ic/passport" class="col-sm-2 form-label">Gender <span class="required">*</span></label>
                                            <div class="col-sm-10">
                                                <select class="form-control sform" id="gender_f1" name="gender_f1" required>             
                                                    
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
                                                <select id="nationality_f1" name="nationality_f1" class="form-select" required>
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
                                                <select class="form-select" id="cl_f1" name="cl_f1">             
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
                                            <label for="school"  class="col-sm-2 form-label">Upload Education Certificate</span></label>
                                            <div class="col-sm-10">
                                                <input type="file" class="form-control" id="file" name="file[]" multiple>
                                                <br>

                                                <?php
                                                    $user = $_GET['user'];
                                                    $select_file = "SELECT * FROM education_certificate WHERE user_id_c = '$user'";
                                                    $query_file = mysqli_query($link, $select_file);

                                                    // Loop through the results
                                                    while($info=mysqli_fetch_array($query_file)){
                                                        $img_file = $info['certificate'];
                                                        ?>
                                                        <!-- Display each certificate in an unordered list -->
                                                        <ul>
                                                            <li style="font-size: 13px; line-height: 0.5em;"><?php echo $img_file; ?></li>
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
                                        
                                                <select class="form-select" id="bank_f1" name="bank_f1" required>   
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
                                                <input type="text" class="form-control" value="<?php echo $row['socso_num_f1']; ?>" id="socso_num_f1" name="socso_num_f1">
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
                                        <br>

                                        <a href="../register.php" class="btn btn-secondary btn_reg_new">Previous</a>
                                        <button type="submit" name="submit_form_1" class="btn btn-primary btn_reg_new">Save</button>

                                        <?php
                                            $sqlcheckf1 = "SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                            $resultcheckf1 = mysqli_query($link, $sqlcheckf1);

                                            if(mysqli_num_rows($resultcheckf1) > 0){
                                                ?>
                                                <a href="PTB_form.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Next</a>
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

        <!-- calculate age -->
        <script type="text/javascript">
        function formatDate(date){
        var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');

        }

        function getAge(dateString){
        var birthdate = new Date().getTime();
        if (typeof dateString === 'undefined' || dateString === null || (String(dateString) === 'NaN')){
        // variable is undefined or null value
        birthdate = new Date().getTime();
        }
        birthdate = new Date(dateString).getTime();
        var now = new Date().getTime();
        // now find the difference between now and the birthdate
        var n = (now - birthdate)/1000;
        if (n < 604800){ // less than a week
        var day_n = Math.floor(n/86400);
        if (typeof day_n === 'undefined' || day_n === null || (String(day_n) === 'NaN')){
        // variable is undefined or null
        return '';
        }else{
        return day_n + ' day' + (day_n > 1 ? 's' : '') + ' old';
        }
        } else if (n < 2629743){ // less than a month
        var week_n = Math.floor(n/604800);
        if (typeof week_n === 'undefined' || week_n === null || (String(week_n) === 'NaN')){
        return '';
        }else{
        return week_n + ' week' + (week_n > 1 ? 's' : '') + ' old';
        }
        } else if (n < 31562417){ // less than 24 months
        var month_n = Math.floor(n/2629743);
        if (typeof month_n === 'undefined' || month_n === null || (String(month_n) === 'NaN')){
        return '';
        }else{
        return month_n + ' month' + (month_n > 1 ? 's' : '') + ' old';
        }
        }else{
        var year_n = Math.floor(n/31556926);
        if (typeof year_n === 'undefined' || year_n === null || (String(year_n) === 'NaN')){
        return year_n = '';
        }else{
        return year_n + ' year' + (year_n > 1 ? 's' : '') + ' old';
        }
        }
        }

        function getAgeVal(pid){
        var birthdate = formatDate(document.getElementById("dob_f1").value);
        var count = document.getElementById("dob_f1").value.length;
        if (count=='10'){
        var age = getAge(birthdate);
        var str = age;
        var res = str.substring(0, 1);
        if (res =='-' || res =='0'){
        document.getElementById("dob_f1").value = "";
        document.getElementById("age_f1").value = "";
        $('#dob_f1').focus();
        return false;
        }else{
        document.getElementById("age_f1").value = age;
        }
        }else{
        document.getElementById("age_f1").value = "";
        return false;
        }
        }
        </script>

        <!-- delete certificate -->
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script>
        $(document).ready(function (){
            $('.deleteFileUpload').click(function (e){
            e.preventDefault();

            // var deleteid = $(this).closest("li").find('.delete_id_value_file_upload').val();
            var deleteid = $(this).attr("data-id");
            console.log(deleteid);

            swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover this data!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
                })
                .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                    type: "POST",
                    url: "../process.php",
                    data: {
                        "delete_btn_set_certificate": 1,
                        "delete_id_ct": deleteid,
                    },
                    success: function (response) {
                        swal("Data Deleted Successfully!", {
                        icon: "success",
                        }).then((result) => {
                        location.reload();
                        });
                    }
                    });
                    
                }
                });

                
            });
        });
        </script>

        <!-- checking validation staff id -->
        <script>
            $(document).ready(function () {
                $('.checking_staff_id').keyup(function (e) {
                    // alert("works");

                    var staffId = $('.checking_staff_id').val();
                    
                    // alert(email);
                    $.ajax({
                        type: "POST",
                        url: "checking_validation.php",
                        data: {
                            "check_submit_btn": 1,
                            "staff_id": staffId,
                            // "return" : key,
                        },
                        success: function (response){
                            // alert(response);
                            $('.error_staff_id').text(response);
                        }
                    })
                });
            });
        </script>

        <!-- checking validation email -->
        <script>
            $(document).ready(function () {
                $('.checking_email_personal').keyup(function (e) {
                    // alert("works");

                    var emailp = $('.checking_email_personal').val();
                    
                    // alert(email);
                    $.ajax({
                        type: "POST",
                        url: "checking_validation.php",
                        data: {
                            "check_submit_btn_email_personal": 1,
                            "emailp_id": emailp,
                            // "return" : key,
                        },
                        success: function (response){
                            // alert(response);
                            $('.error_emailp').text(response);
                        }
                    })
                });
            });

            $(document).ready(function () {
                $('.checking_email_company').keyup(function (e) {
                    // alert("works");

                    var emailc = $('.checking_email_company').val();
                    
                    // alert(email);
                    $.ajax({
                        type: "POST",
                        url: "checking_validation.php",
                        data: {
                            "check_submit_btn_email_company": 1,
                            "emailc_id": emailc,
                            // "return" : key,
                        },
                        success: function (response){
                            // alert(response);
                            $('.error_emailc').text(response);
                        }
                    })
                });
            });
        </script>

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

    </body>

</html>