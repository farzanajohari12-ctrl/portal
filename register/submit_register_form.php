<?php
    // Include database connection file
    include '../database/db.php';

    // use PHPMailer\PHPMailer\PHPMailer;
    // use PHPMailer\PHPMailer\Exception;
    // use PHPMailer\PHPMailer\SMTP;
    // use PHPMailer\PHPMailer\OAuth;

    // Include PHPMailer library files
    // require 'PHPMailer/src/Exception.php';
    // require 'PHPMailer/src/PHPMailer.php';
    // require 'PHPMailer/src/SMTP.php';
    // require 'PHPMailer/src/OAuth.php';

    // $mail = new PHPMailer(true);

    // Emai setting
    // $select_smtp_email = "SELECT * FROM email_setting WHERE email_id='1'";
    // $sql1 = mysqli_query($link, $select_smtp_email);
    // $row = mysqli_fetch_assoc($sql1);

    // $smtp_server = $row['smtp_server'];
    // $smtp_username = $row['smtp_username'];
    // $smtp_password = $row['smtp_password'];
    // $smtp_secure = $row['smtp_secure'];
    // $port = $row['port'];

    // Submit registration form
    if (isset($_POST['submit_form_signup'])) {

        $c_id = $_POST['c_id'];
        $today = date("Y-m-d"); 

        if (!empty($c_id)) {
            $stmt = mysqli_prepare($link, "INSERT INTO register (company_id, date_register, status_reg) VALUES (?, ?, '1')");
            
            mysqli_stmt_bind_param($stmt, "is", $c_id, $today);
            
            if (mysqli_stmt_execute($stmt)) {
                $last_id = mysqli_insert_id($link);
                
                header("Location: /portal.intralogyc/register/form/{$last_id}");
                exit();
                
            } else {
                header("Location: /portal.intralogyc/login_nosaml");
                exit();
            }
            
            mysqli_stmt_close($stmt);
        }
    }

    // Database: form_1
    // if(isset($_POST['submit_form_1'])){

    //     $user = $_POST['user'];
    //     $company = $_POST['company'];
    //     $staffid_f1 = $_POST['staffid_f1'];
    //     $firstname_f1 = $link -> real_escape_string($_POST['firstname_f1']);
    //     $lastname_f1 = $link -> real_escape_string($_POST['lastname_f1']);
    //     $ic_passport_f1 = $_POST['ic_passport_f1'];
    //     $address_f1 = $link -> real_escape_string($_POST['address_f1']);
    //     $hphome_f1 = $_POST['hphome_f1'];
    //     $hp_f1 = $_POST['hp_f1'];
    //     $emailp_f1 = $_POST['emailp_f1'];
    //     $emailc_f1 = $_POST['emailc_f1'];
    //     $gender_f1 = $_POST['gender_f1'];
    //     $age_f1 = $_POST['age_f1'];
    //     $dob_f1 = $_POST['dob_f1'];
    //     $nationality_f1 = $_POST['nationality_f1'];
    //     $pob_f1 = $link -> real_escape_string($_POST['pob_f1']);
    //     $race_f1 = $_POST['race_f1'];
    //     $religion_f1 = $_POST['religion_f1'];
    //     $status_f1 = $_POST['status_f1'];
    //     $vehicle_no_f1 = $_POST['vehicle_no_f1'];
    //     $vehicle_type_f1 = $_POST['vehicle_type_f1'];
    //     $hwd_f1 = $_POST['hwd_f1'];

    //     // dependant
    //     $sn_f1 = $link -> real_escape_string($_POST['sn_f1']);
    //     $sin_f1 = $link -> real_escape_string($_POST['sin_f1']);
    //     $noc_f1 = $link -> real_escape_string($_POST['noc_f1']);

    //     // education
    //     $cl_f1 = $link -> real_escape_string($_POST['cl_f1']);
    //     $fos_f1 = $link -> real_escape_string($_POST['fos_f1']);
    //     $school_f1 = $link -> real_escape_string($_POST['school_f1']);

    //     // emergency contact
    //     $contact_name_f1 = $link -> real_escape_string($_POST['contact_name_f1']);
    //     $contact_number_f1 = $_POST['contact_number_f1'];
    //     $relationship_f1 = $_POST['relationship_f1'];

    //     // Bank details
    //     $bank_f1 = $_POST['bank_f1'];
    //     $acc_name_f1 = $_POST['acc_name_f1'];
    //     $acc_no_f1 = $_POST['acc_no_f1'];

    //     // epf fund details
    //     $epf_name_f1 = $_POST['epf_name_f1'];
    //     $epf_num_f1 = $_POST['epf_num_f1'];

    //     // socso details
    //     $socso_name_f1 = $_POST['socso_name_f1'];
    //     $socso_num_f1 = $_POST['socso_num_f1'];

    //     // tax details
    //     $tax_name_f1 = $_POST['tax_name_f1'];
    //     $tax_num_f1 = $_POST['tax_num_f1'];

    //     // Count total files
    //     $totalfiles = count($_FILES['file']['name']);
    //     $msg = "";

    //     $checkuserid = "SELECT * FROM form_1 WHERE user_id_f1='$user' LIMIT 1";
    //     $res_u = mysqli_query($link, $checkuserid);
    //     if(mysqli_num_rows($res_u) > 0){

    //         $query_run = mysqli_query($link, "UPDATE `form_1` SET `staffid_f1` = '$staffid_f1', `firstname_f1` = '$firstname_f1' WHERE `user_id_f1` = '$user'") or die(mysqli_error());

    //         if($query_sql){
    //             $user_idd = mysqli_insert_id($link);
                
    //             // Looping over all files
    //             for($i=0;$i<$totalfiles;$i++){
    //                 $filename = $_FILES['file']['name'][$i];
                    
    //                 // Upload files and store in database
    //                 if(move_uploaded_file($_FILES["file"]["tmp_name"][$i],'certificate_upload/'.$filename))
    //                 {
    //                     // Image db insert sql
    //                     $insert = "INSERT into education_certificate(user_id_c, certificate,uploaded_on,status) values('$user_idd', '$filename',now(),1)";
    //                     if(mysqli_query($link, $insert)){
    //                         echo "<script>
    //                         alert('Data update successfully !');
    //                         window.location.href='personal_detail.php?user={$user}'
    //                         </script>";
    //                     }
    //                     else{
    //                         echo 'Error: '.mysqli_error($link);
    //                     }

                        
    //                 }else{
    //                     echo "<script>
    //                         alert('Please upload your certificate !');
    //                         window.location.href='personal_detail.php?user={$user}'
    //                         </script>";
    //                 } 
    //             } 
    //         }else{
                
    //             header("location: personal_detail.php?user={$user}");
    //         }


    //     }else{

    //         $sql = "INSERT INTO form_1 (user_id_f1, staffid_f1, firstname_f1, lastname_f1, ic_passport_f1, address_f1, hphome_f1, hp_f1, emailp_f1, emailc_f1, gender_f1, age_f1, dob_f1, nationality_f1, pob_f1, race_f1, religion_f1, status_f1, vehicle_no_f1, vehicle_type_f1, hwd_f1, sn_f1, sin_f1, noc_f1, cl_f1, fos_f1, school_f1, contact_name_f1, contact_number_f1, relationship_f1, bank_f1, acc_name_f1, acc_no_f1, epf_name_f1, epf_num_f1, socso_name_f1, socso_num_f1, tax_name_f1, tax_num_f1) VALUES ('$user', '$staffid_f1', '$firstname_f1', '$lastname_f1', '$ic_passport_f1', '$address_f1', '$hphome_f1', '$hp_f1', '$emailp_f1', '$emailc_f1', '$gender_f1', '$age_f1', '$dob_f1', '$nationality_f1', '$pob_f1', '$race_f1', '$religion_f1', '$status_f1', '$vehicle_no_f1', '$vehicle_type_f1', '$hwd_f1', '$sn_f1', '$sin_f1', '$noc_f1', '$cl_f1', '$fos_f1', '$school_f1', '$contact_name_f1', '$contact_number_f1', '$relationship_f1', '$bank_f1', '$acc_name_f1', '$acc_no_f1', '$epf_name_f1', '$epf_num_f1', '$socso_name_f1', '$socso_num_f1', '$tax_name_f1', '$tax_num_f1')";
    //         $query_sql = mysqli_query($link, $sql);


    //         if($query_sql){
    //             $user_idd = mysqli_insert_id($link);
                
    //             // Looping over all files
    //             for($i=0;$i<$totalfiles;$i++){
    //                 $filename = $_FILES['file']['name'][$i];
                    
    //                 // Upload files and store in database
    //                 if(move_uploaded_file($_FILES["file"]["tmp_name"][$i],'certificate_upload/'.$filename))
    //                 {
    //                     // Image db insert sql
    //                     $insert = "INSERT into education_certificate(user_id_c, certificate,uploaded_on,status) values('$user_idd', '$filename',now(),1)";
    //                     if(mysqli_query($link, $insert)){
    //                         $msg = "<div class='alert alert-success'>Data inserted successfully</div>";
    //                     }
    //                     else{
    //                         echo 'Error: '.mysqli_error($link);
    //                     }

                        
    //                 }else{
    //                     echo "<script>
    //                         alert('Please upload your certificate !');
    //                         window.location.href='personal_detail.php?user={$user}'
    //                         </script>";
    //                 } 
    //             } 
    //         }else{
                
    //             header("location: personal_detail.php?user={$user}");
    //         }


    //     }
    // }
    // db: form_1
    // if (isset($_POST['submit_form_1'])) {

    //     $user = $_POST['user'];
    //     $staffid = $_POST['staff_id'];

    //     // 1. Check if Staff ID already exists in form_1
    //     $check_stmt = mysqli_prepare($link, "SELECT staffid_f1 FROM form_1 WHERE staffid_f1 = ? LIMIT 1");
    //     mysqli_stmt_bind_param($check_stmt, "s", $staffid);
    //     mysqli_stmt_execute($check_stmt);
    //     mysqli_stmt_store_result($check_stmt);

    //     if (mysqli_stmt_num_rows($check_stmt) > 0) {
    //         // Staff ID already exists
    //         echo "<script>alert('Error: Staff ID $staffid is already registered.'); window.history.back();</script>";
    //         mysqli_stmt_close($check_stmt);
    //         exit();
    //     }
    //     mysqli_stmt_close($check_stmt);

    //     // 2. Continue with data preparation
    //     $firstname = $_POST['first_name'];
    //     $lastname = $_POST['last_name'];
    //     $ic_passport = $_POST['ic_passport'];
    //     $address = $_POST['address'];
    //     $home_no = $_POST['home_no'];
    //     $hp_no = $_POST['hp_no'];
    //     $email_p = $_POST['email_personal'];
    //     $email_c = $_POST['email_company'];
    //     $gender = $_POST['gender'];
    //     $dob = $_POST['dob'];
    //     $age = $_POST['age'];
    //     $nationality = $_POST['nationality'];
    //     $race = ($_POST['race'] == 'others') ? $_POST['other_race'] : $_POST['race'];
    //     $religion = ($_POST['religion'] == 'others') ? $_POST['other_religion'] : $_POST['religion'];
    //     $marital = $_POST['marital_status'];
    //     $vehicle_no = $_POST['vehicle_no'];
    //     $vehicle_type = ($_POST['vehicle_type'] == 'others') ? $_POST['other_vehicle_type'] : $_POST['vehicle_type'];
    //     $hwd = $_POST['home_work_distance'];

    //     // Dependant, Education, etc.
    //     $sn = $_POST['sn_f1'];
    //     $sin = $_POST['sin_f1'];
    //     $noc = $_POST['noc_f1'];
    //     $cl = $_POST['cl_f1'];
    //     $fos = $_POST['fos_f1'];
    //     $school = $_POST['school_f1'];
    //     $contact_name = $_POST['contact_name_f1'];
    //     $contact_number = $_POST['contact_number_f1'];
    //     $relationship = $_POST['relationship_f1'];
    //     $bank = $_POST['bank_f1'];
    //     $acc_name = $_POST['acc_name_f1'];
    //     $acc_no = $_POST['acc_no_f1'];
    //     $epf_num = $_POST['epf_num_f1'];
    //     $socso_num = $_POST['socso_num_f1'];
    //     $tax_num = $_POST['tax_num_f1'];

    //     // 3. Insert Record
    //     $sql = "INSERT INTO form_1 (
    //                 user_id_f1, staffid_f1, firstname_f1, lastname_f1, ic_passport_f1, address_f1, 
    //                 hphome_f1, hp_f1, emailp_f1, emailc_f1, gender_f1, age_f1, dob_f1, nationality_f1, 
    //                 race_f1, religion_f1, status_f1, vehicle_no_f1, vehicle_type_f1, hwd_f1,
    //                 sn_f1, sin_f1, noc_f1, cl_f1, fos_f1, school_f1, 
    //                 contact_name_f1, contact_number_f1, relationship_f1, 
    //                 bank_f1, acc_name_f1, acc_no_f1, epf_num_f1, socso_num_f1, tax_num_f1
    //             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
    //     $stmt = mysqli_prepare($link, $sql);
    //     mysqli_stmt_bind_param($stmt, "issssssssssissssssdssssssssssssssss", 
    //         $user, $staffid, $firstname, $lastname, $ic_passport, $address, 
    //         $home_no, $hp_no, $email_p, $email_c, $gender, $age, $dob, $nationality, 
    //         $race, $religion, $marital, $vehicle_no, $vehicle_type, $hwd,
    //         $sn, $sin, $noc, $cl, $fos, $school, 
    //         $contact_name, $contact_number, $relationship, 
    //         $bank, $acc_name, $acc_no, $epf_num, $socso_num, $tax_num
    //     );

    //     if (mysqli_stmt_execute($stmt)) {
    //         // File Upload Handling
    //         if (!empty($_FILES['file']['name'][0])) {
    //             $totalfiles = count($_FILES['file']['name']);
    //             for ($i = 0; $i < $totalfiles; $i++) {
    //                 $filename = time() . "_" . $_FILES['file']['name'][$i];
    //                 if (move_uploaded_file($_FILES["file"]["tmp_name"][$i], 'certificate_upload/' . $filename)) {
    //                     $ins_file = mysqli_prepare($link, "INSERT INTO education_certificate (user_id_c, certificate, uploaded_on, status) VALUES (?, ?, NOW(), 1)");
    //                     mysqli_stmt_bind_param($ins_file, "is", $user, $filename);
    //                     mysqli_stmt_execute($ins_file);
    //                 }
    //             }
    //         }
            
    //         mysqli_query($link, "UPDATE register SET status_reg = '2' WHERE id = '$user'");

    //         header("Location: /portal.intralogyc/register/form/{$user}");
    //         exit();
    //     } else {
    //         echo "Error: " . mysqli_error($link);
    //     }
        
    //     mysqli_stmt_close($stmt);
    // }

    // Database: form_2
    // if(isset($_POST['submit_form_2'])){

    //     $user = $_POST['user'];
    //     $company = $_POST['company'];
    //     $datesignoff_f2 = $_POST['datesignoff_f2'];

    //     //general details
    //     $nameemp_f2 = $link -> real_escape_string($_POST['nameemp_f2']);
    //     $phoneemp_f2 = $_POST['phoneemp_f2'];
    //     $ic_no_emp_f2 = $_POST['ic_no_emp_f2'];
    //     $designation_f2 = $link -> real_escape_string($_POST['designation_f2']);
    //     $department_f2 = $link -> real_escape_string($_POST['department_f2']);
    //     $email_f2 = $_POST['email_f2'];

    //     //assets details
    //     $asset_f2 = $link -> real_escape_string($_POST['asset_f2']);
    //     $assetno_f2 = $link -> real_escape_string($_POST['assetno_f2']);
    //     $model_f2 = $link -> real_escape_string($_POST['model_f2']);
    //     $serial_f2 = $link -> real_escape_string($_POST['serial_f2']);
    //     $brand_f2 = $link -> real_escape_string($_POST['brand_f2']);
    //     $processor_f2 = $link -> real_escape_string($_POST['processor_f2']);
    //     $os_f2 = $link -> real_escape_string($_POST['os_f2']);
    //     $hd_space_f2 = $link -> real_escape_string($_POST['hd_space_f2']);
    //     $memory_f2 = $link -> real_escape_string($_POST['memory_f2']);
    //     $software_f2 = $link -> real_escape_string($_POST['software_f2']);
    //     $tnu_f2 = $link -> real_escape_string($_POST['tnu_f2']);
    //     $remarks_f2 = $link -> real_escape_string($_POST['remarks_f2']);

    //     //settings
    //     $domain_user_f2 = $_POST['domain_user_f2'];
    //     $lan_mac_id_f2 = $_POST['lan_mac_id_f2'];
    //     $wifi_mac_id_f2 = $_POST['wifi_mac_id_f2'];

    //     //issued by
    //     $ib_name_f2 = $link -> real_escape_string($_POST['ib_name_f2']);
    //     $ib_d_f2 = $link -> real_escape_string($_POST['ib_d_f2']);
    //     $ib_date_f2 = $_POST['ib_date_f2'];
    //     $ib_sign_f2 = $_POST['ib_sign_f2'];

    //     //approved by
    //     $ap_name_f2 = $link -> real_escape_string($_POST['ap_name_f2']);
    //     $ap_d_f2 = $link -> real_escape_string($_POST['ap_d_f2']);
    //     $ap_date_f2 = $_POST['ap_date_f2'];
    //     $ap_sign_f2 = $_POST['ap_sign_f2'];
    //     $app_remarks_f2 = $link -> real_escape_string($_POST['app_remarks_f2']);

    //     $check_other_asset = $_POST['other_asset'];
    //     $chk ="";

    //     foreach($check_other_asset as $chk1){
    //         $chk .= $chk1.",";
    //     }

    //     //acknowledgment
    //     $signature_f2 = $_POST['signature_f2'];
    //     $received_date_f2 = $_POST['received_date_f2'];

    //     $sql = "INSERT INTO form_2 (user_id_f2, datesignoff_f2, nameemp_f2, phoneemp_f2, ic_no_emp_f2, designation_f2, department_f2, email_f2, asset_f2, assetno_f2, model_f2, serial_f2, brand_f2, processor_f2, os_f2, hd_space_f2, memory_f2, software_f2, tnu_f2, others_f2, remarks_f2, domain_user_f2, lan_mac_id_f2, wifi_mac_id_f2, ib_name_f2, ib_d_f2, ib_date_f2, ib_sign_f2, ap_name_f2, ap_d_f2, ap_date_f2, ap_sign_f2, app_remarks_f2, signature_f2, received_date_f2) VALUES ('$user', '$datesignoff_f2', '$nameemp_f2', '$phoneemp_f2', '$ic_no_emp_f2', '$designation_f2', '$department_f2', '$email_f2', '$asset_f2', '$assetno_f2', '$model_f2', '$serial_f2', '$brand_f2', '$processor_f2', '$os_f2', '$hd_space_f2', '$memory_f2', '$software_f2', '$tnu_f2', '$chk', '$remarks_f2', '$domain_user_f2', '$lan_mac_id_f2', '$wifi_mac_id_f2', '$ib_name_f2', '$ib_d_f2', '$ib_date_f2', '$ib_sign_f2', '$ap_name_f2', '$ap_d_f2', '$ap_date_f2', '$ap_sign_f2', '$app_remarks_f2', '$signature_f2', '$received_date_f2')";
    //     $query_sql = mysqli_query($link, $sql);


    //     if($query_sql){
    //         echo "<script>window.location.href='asset_sign_off_agreement.php?user={$user}'</script>";

    //     }else{
    //         header("location: asset_sign_off_form.php");
    //     }

    // }

    // Database: form_3
    // if(isset($_POST['submit_form_3'])){

    //     $user = $_POST['user'];
    //     $company = $_POST['company'];
    //     $name_u_f3 = $link -> real_escape_string($_POST['name_u_f3']);
    //     $ic_no_u_f3 = $_POST['ic_no_u_f3'];
    //     $sign_u_f3 = $_POST['sign_u_f3'];
    //     $date_u_f3 = $_POST['date_u_f3'];

    //     //hr/it department
    //     $name_hr_it_f3 = $link -> real_escape_string($_POST['name_hr_it_f3']);
    //     $ic_no_hr_it_f3 = $_POST['ic_no_hr_it_f3'];
    //     $sign_hr_it_f3 = $_POST['sign_hr_it_f3'];
    //     $date_hr_it_f3 = $_POST['date_hr_it_f3'];
       
    //     $sql = "INSERT INTO form_3 (user_id_f3, name_u_f3, ic_no_u_f3, sign_u_f3, date_u_f3, name_hr_it_f3, ic_no_hr_it_f3, sign_hr_it_f3, date_hr_it_f3) VALUES ('$user', '$name_u_f3', '$ic_no_u_f3', '$sign_u_f3', '$date_u_f3', '$name_hr_it_f3', '$ic_no_hr_it_f3', '$sign_hr_it_f3', '$date_hr_it_f3')";
    //     $query_sql = mysqli_query($link, $sql);

    //     if($query_sql){
    //         echo "<script>window.location.href='asset_sign_off_approval.php?user={$user}'</script>";

    //     }else{
            
    //         header("location: asset_sign_off_approval.php");
    //     }

    // }

    // Database: form_4
    // if(isset($_POST['submit_form_4'])){

    //     $user = $_POST['user'];
    //     $check = $_POST['check'];
    //     $username = $_POST['username'];
    //     $password = $_POST['password'];
    //     $firstname = $link -> real_escape_string($_POST['firstname']);
    //     $lastname = $link -> real_escape_string($_POST['lastname']);
    //     $address = $link -> real_escape_string($_POST['address']);
    //     $phone = $_POST['phone'];
    //     $email = $_POST['email'];
    //     $company_id = $_POST['company_id'];
    //     $staffid_f1 = $_POST['staffid_f1'];
    //     $company = $_POST['company'];
    //     $today = date("d/m/Y");
    //     $fullname = $firstname . ' ' . $lastname;

    //     $verify_token = md5(rand());

    //     $sql = "INSERT INTO form_submit (user_id_f4, status_check) VALUES ('$user', '$check')";
    //     $query_sql = mysqli_query($link, $sql);

    //     $submit = "INSERT INTO user (password, name, lastname, address, phone, email, role, verify_token, status, form_userid, companyidd) VALUES ('$password', '$firstname', '$lastname', '$address', '$phone', '$email', '2', '$verify_token', '2', '$user', '$company_id')";
    //     $query_submit = mysqli_query($link, $submit);

    //     if($query_submit){

    //         $user_id = mysqli_insert_id($link);

    //         $sql_com = "INSERT INTO comment (uc_id, c_status) VALUES ('$user', 'Awaiting Approval')";
    //         $sql_runc = mysqli_query($link, $sql_com);
            
    //         if($sql_runc){
                
    //             $query_run_u = mysqli_query($link, "UPDATE `register` SET `status_reg` = '2' WHERE `user_id` = '$user'") or die(mysqli_error());

    //             try {
    //                 //Server settings
    //                 $mail->SMTPDebug = 0;                                 // Enable verbose debug output
    //                 $mail->isSMTP();                                      // Set mailer to use SMTP
    //                 $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
    //                 $mail->SMTPAuth = true;                               // Enable SMTP authentication
    //                 $mail->Username = $smtp_username;                 // SMTP username
    //                 $mail->Password = $smtp_password;                           // SMTP password
    //                 $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
    //                 $mail->Port = $port;                                   // TCP port to connect to
        
    //                 //Recipients
    //                 $mail->setFrom($smtp_username,$smtp_username);
    //                 $mail->addAddress($smtp_username); //$email
    //                 // $mail->addReplyTo($email, $name);

    //                 $select_company = "SELECT * FROM register WHERE user_id ='$user'";
    //                 $sql1 = mysqli_query($link, $select_company);
    //                 $rowcompanyproject = mysqli_fetch_assoc($sql1);
        
    //                 if($rowcompanyproject['company_id'] == "1"){

    //                     //Content
    //                     $mail->isHTML(true);                                  // Set email format to HTML
    //                     $mail->Subject =  "NEW REGISTRATION";
    //                     $mail->Body    = '<!DOCTYPE html>
    //                         <html lang="en">
    //                             <head>
    //                                 <title></title>
    //                                 <meta charset="utf-8">
    //                                 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    //                             </head>
    //                             <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
    //                                 <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                    
    //                                     <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:180px !important;height:140px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                        
    //                                     <br><br>
    //                                     New Registration
            
    //                                     <br><br>
    //                                     Staff ID: '.$staffid_f1.'<br>
    //                                     Fullname: '.$fullname.'<br>
    //                                     Company: '.$company.'<br>
    //                                     Email: '.$email.'<br>
                                        
    //                                     <br>
                                        
                                    
    //                                     Thank You for reaching us.

    //                                     <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#000;">

    //                                         FRONIX SDN BHD
            
                                    
    //                                     </div>
                                    
    //                                 </div>
        
                                    
                                
                                    
                                    
                                
    //                             </body>
    //                         </html>';
            
    //                     $mail->send();

    //                 }else if($rowcompanyproject['company'] == "2"){

    //                     //Content
    //                     $mail->isHTML(true);                                  // Set email format to HTML
    //                     $mail->Subject =  "NEW REGISTRATION";
    //                     $mail->Body    = '<!DOCTYPE html>
    //                         <html lang="en">
    //                             <head>
    //                                 <title></title>
    //                                 <meta charset="utf-8">
    //                                 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    //                             </head>
    //                             <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
    //                                 <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                    
    //                                     <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:180px !important;height:180px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                    
    //                                     <br><br>
    //                                     New Registration
            
    //                                     <br><br>
    //                                     Staff ID: '.$staffid_f1.'<br>
    //                                     Fullname: '.$fullname.'<br>
    //                                     Company: '.$company.'<br>
    //                                     Email: '.$email.'<br>
                                        
    //                                     <br>
                                        
                                    
    //                                     Thank You for reaching us.

    //                                     <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#000;">

    //                                         INTRA LOGYC SDN BHD

                                    
    //                                     </div>
                                    
    //                                 </div>
    //                             </body>
    //                         </html>';
            
    //                     $mail->send();

    //                 }
            
    //             } catch (Exception $e) {
    //                 ?>
    //                 <?php echo $mail->ErrorInfo; ?>
    //                 <?php
    //             }
                

    //                 $sql_nty = "INSERT INTO notification (title, date_submitted, staff_id, user_id_form, status) VALUES ('2', '$today', '$staffid_f1', '$user', '0')";
    //                 $run_nty = mysqli_query($link, $sql_nty);

    //             ?>
    //             <?php
    //                 echo '<script type="text/javascript">';
    //                 echo 'setTimeout(function () { swal("Thank You for submission. You will be receiving email with USERNAME and PASSWORD upon approval !", {
    //                     icon: "success",
    //                 }).then((result) => {
    //                     // location.reload();
    //                     window.location="../login.php"
    //                 });';
    //                 echo '}, 1000);
    //                 </script>';
    //             ?>

    //             <?php
    //         }else{
    //             echo '<script language="javascript" type="text/javascript"> 
    //             alert("failed saved !");
    //             window.location = "submited_form.php?user={$user}";
    //             </script>';
    //         }
    //     }else{
    //         echo "<script>window.location.href='submited_form.php?user={$user}'</script>";
    //     }
    // }
                
?>


    <!-- sweet alert JS
    ============================================ -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- editor text -->
    <!-- <script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('job_scope');
    </script> -->

    <!-- success update -->
    <?php
    if(isset($_SESSION['status']) && $_SESSION['status'] !='')
    {
        ?>

        <script>
            swal({
            text: "<?php echo $_SESSION['status']; ?>",
            icon: "<?php echo $_SESSION['status_code']; ?>",
            button: "OK",

            });
            window.setTimeout(function(){ 
                location.reload();
            } ,3000);
        </script>

        <?php unset($_SESSION['status']);
    }
    ?>
