<?php
    // Include database connection, header file
    require_once "../database/db.php";
    include 'header-login.php';

    // Create new user (public register)
    $reg_err = "";

    $today = date("d/m/Y"); 
    $msg = "";
    $user = $_GET['user'];

    // Databse : form_2
    if(isset($_POST['submit_form_2'])){
        $user = $_POST['user'];
        $datesignoff_f2 = $_POST['datesignoff_f2'];

        // General details
        $designation_f2 = $link -> real_escape_string($_POST['designation_f2']);
        $department_f2 = $link -> real_escape_string($_POST['department_f2']);

        // Assets details
        $asset_f2 = $link -> real_escape_string($_POST['asset_f2']);
        $assetno_f2 = $link -> real_escape_string($_POST['assetno_f2']);
        $model_f2 = $link -> real_escape_string($_POST['model_f2']);
        $serial_f2 = $link -> real_escape_string($_POST['serial_f2']);
        $brand_f2 = $link -> real_escape_string($_POST['brand_f2']);
        $processor_f2 = $link -> real_escape_string($_POST['processor_f2']);
        $os_f2 = $link -> real_escape_string($_POST['os_f2']);
        $hd_space_f2 = $link -> real_escape_string($_POST['hd_space_f2']);
        $memory_f2 = $link -> real_escape_string($_POST['memory_f2']);
        $software_f2 = $link -> real_escape_string($_POST['software_f2']);
        $tnu_f2 = $link -> real_escape_string($_POST['tnu_f2']);
        $remarks_f2 = $link -> real_escape_string($_POST['remarks_f2']);

        // Checkbox list asset
        $assetlists = $_POST['assetlists'];
        $chk ="";

        // settings
        $domain_user_f2 = $_POST['domain_user_f2'];
        $lan_mac_id_f2 = $_POST['lan_mac_id_f2'];
        $wifi_mac_id_f2 = $_POST['wifi_mac_id_f2'];

        if(!empty($os_f2)){

            $checkuserid = "SELECT * FROM form_2 WHERE user_id_f2='$user' LIMIT 1";
            $res_u = mysqli_query($link, $checkuserid);
            if(mysqli_num_rows($res_u) > 0){

                $query_run = mysqli_query($link, "UPDATE `form_2` SET `last_update_f2` = '$today', `datesignoff_f2` = '$datesignoff_f2', `designation_f2` = '$designation_f2', `department_f2` = '$department_f2', `asset_f2` = '$asset_f2', `assetno_f2` = '$assetno_f2', `model_f2` = '$model_f2', `serial_f2` = '$serial_f2', `brand_f2` = '$brand_f2', `processor_f2` = '$processor_f2', `os_f2` = '$os_f2', `hd_space_f2` = '$hd_space_f2', `memory_f2` = '$memory_f2', `software_f2` = '$software_f2', `tnu_f2` = '$tnu_f2', `others_f2` = '$others_f2', `remarks_f2` = '$remarks_f2', `domain_user_f2` = '$domain_user_f2', `lan_mac_id_f2` = '$lan_mac_id_f2', `wifi_mac_id_f2` = '$wifi_mac_id_f2', `permission_f2` = '0' WHERE `user_id_f2` = '$user'") or die(mysqli_error());

                if($query_run){

                    $sql = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a = '$user'");
                    $array_inserted = array();
                    while($datainserted = mysqli_fetch_array($sql))
                    {
                        $array_inserted[] = $datainserted['other_asset'];
                    }

                    // Delete code
                    foreach($array_inserted as $k1=>$v1)
                    {
                        if(!in_array($v1,$assetlists))
                        {  
                            $sqlD = mysqli_query($link, "DELETE FROM form_2_asset WHERE user_id_f2a = '$user' AND other_asset = '$v1' ");
                        }
                    }

                    foreach($assetlists as $productitems){
                        $chk .= $productitems." , ";
            
                        $sql11 = "INSERT INTO form_2_asset (user_id_f2a, other_asset) VALUES ('$user', '$productitems')";
                        $query_run = mysqli_query($link, $sql11) or die(mysqli_error($link));

                        $update_f2_others_col = mysqli_query($link, "UPDATE form_2 SET others_f2 = '$chk' WHERE user_id_f2 = '$user'");

                    
                    }
        
                    $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Asset sign off form saved successfully! Proceed to the next page.   <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                
        
                }else{
                    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Saved ! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                
                }


            }else{
                $sql = "INSERT INTO form_2 (last_update_f2, user_id_f2, datesignoff_f2, designation_f2, department_f2, asset_f2, assetno_f2, model_f2, serial_f2, brand_f2, processor_f2, os_f2, hd_space_f2, memory_f2, software_f2, tnu_f2, others_f2, remarks_f2, domain_user_f2, lan_mac_id_f2, wifi_mac_id_f2, permission_f2) VALUES ('$today', '$user', '$datesignoff_f2', '$designation_f2', '$department_f2', '$asset_f2', '$assetno_f2', '$model_f2', '$serial_f2', '$brand_f2', '$processor_f2', '$os_f2', '$hd_space_f2', '$memory_f2', '$software_f2', '$tnu_f2', '1', '$remarks_f2', '$domain_user_f2', '$lan_mac_id_f2', '$wifi_mac_id_f2', '0')";

                $query_sql = mysqli_query($link, $sql);

                if($query_sql){

                    $sql = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a = '$user'");
                    $array_inserted = array();
                    while($datainserted = mysqli_fetch_array($sql))
                    {
                        $array_inserted[] = $datainserted['other_asset'];
                    }

                   // Delete code
                    foreach($array_inserted as $k1=>$v1)
                    {
                        if(!in_array($v1,$assetlists))
                        {  
                            $sqlD = mysqli_query($link, "DELETE FROM form_2_asset WHERE user_id_f2a = '$user' AND other_asset = '$v1' ");
                        }
                    }

                    foreach($assetlists as $productitems){
                        $chk .= $productitems." , ";
            
                        $sql11 = "INSERT INTO form_2_asset (user_id_f2a, other_asset) VALUES ('$user', '$productitems')";
                        $query_run = mysqli_query($link, $sql11) or die(mysqli_error($link));

                        $update_f2_others_col = mysqli_query($link, "UPDATE form_2 SET others_f2 = '$chk' WHERE user_id_f2 = '$user'");

                    
                    }
                    $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'> Asset sign off form saved successfully! Proceed to the next page.  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                
        
                }else{
                    
                    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Failed Insert Data! <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                
                }


            }

           
        }
        


       

    }
?>

                <div class="card">
                    <div class="card-body card-register">

                        <div class="pt-4 pb-2">
                            <h5 class="card-title text-center pb-0 fs-4">Asset Sign Off Form</h5>
                            <h6 style="color: red;">
  **Please make sure you submit all required forms. Incomplete submissions will not be processed. Thank you.
</h6><br>
                        </div>
                        <br>

                        <form id="userForm" class="mb-3" action="#" method="POST">

                            <?php echo $msg; ?>

                            <?php
                                // Get the 'user' parameter from the URL or form data
                                $user = $_GET['user'];

                                // Select data from 'form_1' table for the specified user
                                $select_form_1 ="SELECT * FROM form_1 WHERE user_id_f1='$user'";
                                $sql1 = mysqli_query($link, $select_form_1);
                                $row = mysqli_fetch_assoc($sql1);
                                
                                // Select data from 'form_2' table for the specified user
                                $select_form_2 ="SELECT * FROM form_2 WHERE user_id_f2='$user'";
                                $sql2 = mysqli_query($link, $select_form_2);
                                $row2 = mysqli_fetch_assoc($sql2);
                            ?>

                            <input type="hidden" class="form-control" value="<?php echo $_GET['user']; ?>" id="user" name="user" required>
                           
                            <div class="form-group row">
                                <label for="date" class="col-sm-2 col-form-label">Date <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="date" class="form-control" id="datesignoff_f2" value="<?php echo $row2['datesignoff_f2'];?>" name="datesignoff_f2" required>
                                </div>
                            </div>

                            <hr>
                            <h6><b>GENERAL DETAILS</b></h6>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">Employee</label>
                                <div class="col-sm-5">
                                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="First Name" value="<?php echo $row['firstname_f1']?>" class="form-control" id="firstname_f1" name="firstname_f1" readonly>
                                </div>
                                <div class="col-sm-5">
                                    <input type="text" pattern="[a-zA-Z\s]+" placeholder="Last Name" value="<?php echo $row['lastname_f1']?>" class="form-control" id="lastname_f1" name="lastname_f1" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="date" class="col-sm-2 col-form-label">Staff ID</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="staffid_f1" value="<?php echo $row['staffid_f1']; ?>" name="staffid_f1" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">IC Number</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="ic_no_emp_f2" placeholder="000000-00-0000" value="<?php echo $row['ic_passport_f1']?>" name="ic_no_emp_f2" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">Contact Number</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" pattern="^(\+?6?01)[0-46-9]-*[0-9]{7,8}$" id="phoneemp_f2" value="<?php echo $row['hp_f1']?>" name="phoneemp_f2" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">Email</label>
                                <div class="col-sm-10">
                                    <input type="email" class="form-control" value="<?php echo $row['emailc_f1']?>" id="email_f2" name='email_f2' readonly>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">Designation <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" value="<?php echo $row2['designation_f2']?>" name="designation_f2" id="designation_f2" name="designation_f2" style="text-transform: capitalize;" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="firstname" class="col-sm-2 form-label">Department <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="department_f2" name="department_f2" value="<?php echo $row2['department_f2']?>" style="text-transform: capitalize;" required>
                                </div>
                            </div>

                            <hr>
                            <h6><b>ASSETS DETAILS</b></h6>
                            <div>
                                <div class="row  mb-3">
                                    <label for="employee" class="col-sm-2 form-label">Asset Name <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="asset_f2" name="asset_f2" style="text-transform: capitalize;" value="<?php echo $row2['asset_f2']?>" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <label for="employee" class="col-sm-2 form-label">Asset No.# <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="assetno_f2" name="assetno_f2" value="<?php echo $row2['assetno_f2']?>" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <label for="phone" class="col-sm-2 form-label">Model <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="model_f2" name="model_f2" value="<?php echo $row2['model_f2']?>" style="text-transform: capitalize;" required>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="row  mb-3">
                                    <label for="ic_no" class="col-sm-2 form-label">Serial No.# <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="serial_f2" name="serial_f2" value="<?php echo $row2['serial_f2']?>" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <label for="designation" class="col-sm-2 form-label">Brand <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="brand_f2" name="brand_f2" value="<?php echo $row2['brand_f2']?>" style="text-transform: capitalize;" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="row  mb-3">
                                    <label for="department" class="col-sm-2 form-label">Processor <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="processor_f2" name="processor_f2" value="<?php echo $row2['processor_f2']?>" style="text-transform: capitalize;" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <label for="email" class="col-sm-2 form-label">OS <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <select class="form-select" id="os_f2" name="os_f2" required>             
                                            <?php
                                                if($row2['os_f2'] == "Mac OS")
                                                {
                                                    ?>
                                                    <option value="<?php echo $row2['os_f2'] ?>">Mac OS</option>
                                                    <option value="Windows 10">Windows 10</option>
                                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                                    <option value="Windows 11">Windows 11</option>
                                                    <option value="Linux">Linux</option>

                                                    <?php
                                                }else if($row2['os_f2'] == "Windows 10"){
                                                    ?>
                                                    <option value="<?php echo $row2['os_f2'] ?>">Windows 10</option>
                                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                                    <option value="Mac OS">Mac OS</option>
                                                    <option value="Windows 11">Windows 11</option>
                                                    <option value="Linux">Linux</option>

                                                    <?php
                                                }else if($row2['os_f2'] == "Windows 11"){
                                                    ?>
                                                    <option value="<?php echo $row2['os_f2'] ?>">Windows 11</option>
                                                    <option value="Mac OS">Mac OS</option>
                                                    <option value="Windows 10">Windows 10</option>
                                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                                    <option value="Linux">Linux</option>

                                                    <?php
                                                }else if($row2['os_f2'] == "Linux"){
                                                    ?>
                                                    <option value="<?php echo $row2['os_f2'] ?>">Linux</option>
                                                    <option value="Mac OS">Mac OS</option>
                                                    <option value="Windows 10">Windows 10</option>
                                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                                    <option value="Windows 11">Windows 11</option>

                                                    <?php
                                                }else if($row2['os_f2'] == "Windows 10 Pro"){
                                                    ?>
                                                    <option value="<?php echo $row2['os_f2'] ?>">Windows 10 Pro</option>
                                                    <option value="Windows 10">Windows 10</option>
                                                    <option value="Mac OS">Mac OS</option>
                                                    <option value="Windows 11">Windows 11</option>
                                                    <option value="Linux">Linux</option>

                                                    <?php
                                                }else{
                                                    ?>
                                                    <option disabled selected value="">Choose..</option>
                                                    <option value="Mac OS">Mac OS</option>
                                                    <option value="Windows 10">Windows 10</option>
                                                    <option value="Windows 10 Pro">Windows 10 Pro</option>
                                                    <option value="Windows 11">Windows 11</option>
                                                    <option value="Linux">Linux</option>
                                                    <?php
                                                }
                                            ?> 
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="row  mb-3">
                                    <label for="department" class="col-sm-2 form-label">HDD Space (GB) <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="hd_space_f2" name="hd_space_f2" value="<?php echo $row2['hd_space_f2']?>" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <label for="email" class="col-sm-2 form-label">Memory (GB) <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="memory_f2" name='memory_f2' value="<?php echo $row2['memory_f2']?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="row  mb-3">
                                    <label for="email" class="col-sm-2 form-label">Software's <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="software_f2" name='software_f2' value="<?php echo $row2['software_f2']?>" style="text-transform: capitalize;" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="row  mb-3">
                                    <label for="email" class="col-sm-2 form-label">Tools & Utilities <span class="required">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="tnu_f2" name='tnu_f2' value="<?php echo $row2['tnu_f2']?>" style="text-transform: capitalize;" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">

                                <?php
                                    // Get the 'user' parameter from the URL or form data
                                    $user = $_GET['user'];

                                    // Select data from 'form_2_asset' table for the specified user
                                    $sqll_form_asset = mysqli_query($link, "SELECT * FROM form_2_asset WHERE user_id_f2a  = '$user'");

                                    // Initialize an array to store the values of 'other_asset'
                                    $array_inserted = array();

                                    // Loop through the result set and populate the array
                                    while($datainserted = mysqli_fetch_array($sqll_form_asset))
                                    {
                                        $array_inserted[] = $datainserted['other_asset'];
                                    }

                                ?>

                                <input type="hidden" name="userss" id="userss" value="<?= $user; ?>">


                                <div class="row mb-3">
                                    <label for="department" class="col-sm-2 form-label">Others</label>
                                    <div class="col-sm-10">
                                        <div class="form-check">
                                            <?php
                                                // Select all records from 'company_asset' table
                                                $asset = "SELECT * FROM company_asset";
                                                $q = mysqli_query($link, $asset);

                                                // Check if there are records in the result set
                                                if(mysqli_num_rows($q) > 0){
                                                    // Loop through each record
                                                    foreach($q as $assets){
                                                        // Check if the asset is in the $array_inserted array
                                                        if(in_array($assets['asset_name'],$array_inserted)){
                                                            $style = "checked='checked'";
                                                        }else{
                                                            $style = "";
                                                        }
                                                    ?>
                                                    <!-- Generate checkboxes with asset names -->
                                                    <input class="form-check-input" <?php echo $style; ?> type="checkbox" name="assetlists[]" value="<?= $assets['asset_name']; ?>" /> <?= $assets['asset_name']; ?> <br/>   
                                                    <?php

                                                    }
                                                }else{
                                                    echo "No record found";
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="row  mb-3">
                                    <label for="email" class="col-sm-2 form-label">Remarks</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="remarks_f2" name='remarks_f2' value="<?php echo $row2['remarks_f2']?>" style="text-transform: capitalize;">
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <h6><b>SETTINGS</b></h6>

                            <div>
                                <div class="row  mb-3">
                                <label for="employee" class="col-sm-2 form-label">Domain User <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="domain_user_f2" name="domain_user_f2" value="<?php echo $row2['domain_user_f2']?>" required>
                                </div>
                            </div>

                            <div class="row  mb-3">
                                <label for="phone" class="col-sm-2 form-label">LAN MAC ID <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" placeholder="00-00-00-00-00-00" id="lan_mac_id_f2" name="lan_mac_id_f2" value="<?php echo $row2['lan_mac_id_f2']?>" required>
                                </div>
                            </div>

                            <div class="row  mb-3">
                                <label for="phone" class="col-sm-2 form-label">WIFI MAC ID <span class="required">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" placeholder="00-00-00-00-00-00" title="Should be of the format 00-00-00-00-00-00" pattern="^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$" maxlength="17" id="wifi_mac_id_f2" name="wifi_mac_id_f2" value="<?php echo $row2['wifi_mac_id_f2']?>" required>
                                </div>
                            </div>

                            <br>

                            <a href="PTB_form.php?user=<?php echo $user; ?>"  class="btn btn-secondary btn_reg_new">Previous</a>
                            <button type="submit" name="submit_form_2" class="btn btn-primary btn_reg_new">Save</button>
                            <?php
                                $sqlcheckf1 = "SELECT * FROM form_2 WHERE user_id_f2='$user'";
                                $resultcheckf1 = mysqli_query($link, $sqlcheckf1);

                                if(mysqli_num_rows($resultcheckf1) > 0){
                                    ?>
                                    <a href="asset_sign_off_agreement.php?user=<?php echo $user; ?>" class="btn btn-secondary btn_reg_new">Next</a>
                                    <?php
                                }
                            ?>
                        

                        </form>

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

    <!-- checkboxes agg -->
    <script>

        $(".answer").hide();
        $(".question").click(function() {
            if($(this).is(":checked")) {
                $(".answer").show();
            } else {
                $(".answer").hide();
            }
        });

    </script>


    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha256-pasqAKBDmFT4eHoN2ndd6lN370kFiGUFyTiUHWhU7k8=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
    <script>
        $(document).ready(() => {
            var canvasDiv = document.getElementById('canvasDiv');
            var canvas = document.createElement('canvas');
            canvas.setAttribute('id', 'canvas');
            canvasDiv.appendChild(canvas);
            $("#canvas").attr('height', $("#canvasDiv").outerHeight());
            $("#canvas").attr('width', $("#canvasDiv").width());
            if (typeof G_vmlCanvasManager != 'undefined') {
                canvas = G_vmlCanvasManager.initElement(canvas);
            }
            
            context = canvas.getContext("2d");
            $('#canvas').mousedown(function(e) {
                var offset = $(this).offset()
                var mouseX = e.pageX - this.offsetLeft;
                var mouseY = e.pageY - this.offsetTop;

                paint = true;
                addClick(e.pageX - offset.left, e.pageY - offset.top);
                redraw();
            });

            $('#canvas').mousemove(function(e) {
                if (paint) {
                    var offset = $(this).offset()
                    //addClick(e.pageX - this.offsetLeft, e.pageY - this.offsetTop, true);
                    addClick(e.pageX - offset.left, e.pageY - offset.top, true);
                    console.log(e.pageX, offset.left, e.pageY, offset.top);
                    redraw();
                }
            });

            $('#canvas').mouseup(function(e) {
                paint = false;
            });

            $('#canvas').mouseleave(function(e) {
                paint = false;
            });

            var clickX = new Array();
            var clickY = new Array();
            var clickDrag = new Array();
            var paint;

            function addClick(x, y, dragging) {
                clickX.push(x);
                clickY.push(y);
                clickDrag.push(dragging);
            }

            $("#reset-btn").click(function() {
                context.clearRect(0, 0, window.innerWidth, window.innerWidth);
                clickX = [];
                clickY = [];
                clickDrag = [];
            });

            $(document).on('click', '#btn-save', function() {
                var mycanvas = document.getElementById('canvas');
                var img = mycanvas.toDataURL("image/png");
                anchor = $("#signature");
                anchor.val(img);
                $("#signatureform").submit();
            });

            var drawing = false;
            var mousePos = {
                x: 0,
                y: 0
            };
            var lastPos = mousePos;

            canvas.addEventListener("touchstart", function(e) {
                mousePos = getTouchPos(canvas, e);
                var touch = e.touches[0];
                var mouseEvent = new MouseEvent("mousedown", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvas.dispatchEvent(mouseEvent);
            }, false);


            canvas.addEventListener("touchend", function(e) {
                var mouseEvent = new MouseEvent("mouseup", {});
                canvas.dispatchEvent(mouseEvent);
            }, false);


            canvas.addEventListener("touchmove", function(e) {

                var touch = e.touches[0];
                var offset = $('#canvas').offset();
                var mouseEvent = new MouseEvent("mousemove", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvas.dispatchEvent(mouseEvent);
            }, false);



            // Get the position of a touch relative to the canvas
            function getTouchPos(canvasDiv, touchEvent) {
                var rect = canvasDiv.getBoundingClientRect();
                return {
                    x: touchEvent.touches[0].clientX - rect.left,
                    y: touchEvent.touches[0].clientY - rect.top
                };
            }


            var elem = document.getElementById("canvas");

            var defaultPrevent = function(e) {
                e.preventDefault();
            }
            elem.addEventListener("touchstart", defaultPrevent);
            elem.addEventListener("touchmove", defaultPrevent);


            function redraw() {
                //
                lastPos = mousePos;
                for (var i = 0; i < clickX.length; i++) {
                    context.beginPath();
                    if (clickDrag[i] && i) {
                        context.moveTo(clickX[i - 1], clickY[i - 1]);
                    } else {
                        context.moveTo(clickX[i] - 1, clickY[i]);
                    }
                    context.lineTo(clickX[i], clickY[i]);
                    context.closePath();
                    context.stroke();
                }
            }
        })

    </script>



</body>

</html>