<?php
header('Content-Type: application/json');

// 1. Connection and Dependencies
include '../database/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Personal Details
    $user = $_POST['user'];
    $staffid = $_POST['staff_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $ic_passport_f1 = $_POST['id_number'];
    $address_f1 = $link -> real_escape_string($_POST['address']);
    $hphome_f1 = $_POST['home_no'];
    $hp_f1 = $_POST['hp_no'];
    $emailp_f1 = $_POST['email_personal'];
    $emailc_f1 = $_POST['email_company'];
    $gender_f1 = $_POST['gender'];
    $age_f1 = $_POST['age'];
    $dob_f1 = $_POST['dob'];
    $nationality_f1 = $_POST['nationality'];
    $pob_f1 = $link -> real_escape_string($_POST['pob']);
    // $race_f1 = $_POST['race'];
    // $religion_f1 = $_POST['religion'];
    $status_f1 = $_POST['marital_status'];
    $vehicle_no_f1 = $_POST['vehicle_no'];
    // $vehicle_type_f1 = $_POST['vehicle_type'];
    $hwd_f1 = $_POST['home_work_distance'];
    $today = date("d/m/Y");

    // Dependant
    $sn_f1 = $link -> real_escape_string($_POST['spouse_name']);
    $sin_f1 = $link -> real_escape_string($_POST['spouse_ic']);
    $noc_f1 = $link -> real_escape_string($_POST['num_children']);

    // Education
    $cl_f1 = $link -> real_escape_string($_POST['edu_level']);
    $fos_f1 = $link -> real_escape_string($_POST['edu_field']);
    $school_f1 = $link -> real_escape_string($_POST['edu_school']);

    // Emergency Contact
    $contact_name_f1 = $link -> real_escape_string($_POST['emergency_name']);
    $contact_number_f1 = $_POST['emergency_phone'];
    // $relationship_f1 = $_POST['emergency_relation_select'];

    // Bank Details
    $bank_f1 = $_POST['bank_holder_name'];
    // $acc_name_f1 = $_POST['bank_name'];
    $acc_no_f1 = $_POST['bank_acc_no'];

    // EPF Fund Details
    $epf_name_f1 = $_POST['epf_account_name'];
    $epf_num_f1 = $_POST['epf_member_no'];

    // SOCSO Details
    $socso_name_f1 = $_POST['socso_account_name'];
    $socso_num_f1 = $_POST['socso_member_no'];

    // Tax Details
    $tax_name_f1 = $_POST['tax_account_name'];
    $tax_num_f1 = $_POST['tax_file_no'];

    // PTB Data
    $ptb_year = $_POST['ptb_year'] ?? date("Y");
    $gross_salary = $_POST['ptb_gross_salary'] ?? 0;
    $total_epf = $_POST['ptb_total_epf'] ?? 0;
    $total_pcb = $_POST['ptb_total_pcb'] ?? 0;
    $total_zakat = $_POST['ptb_total_zakat'] ?? 0;

    // Form 2: Asset Details & Sign-off
    $datesignoff_f2 = $_POST['asset_date'] ?? date("Y-m-d");
    $designation_f2  = $_POST['asset_designation'] ?? '';
    $department_f2   = $_POST['asset_department'] ?? '';
    $asset_f2        = $_POST['asset_name_item'] ?? '';
    $assetno_f2      = $_POST['asset_no'] ?? '';
    $model_f2        = $_POST['asset_model'] ?? '';
    $serial_f2       = $_POST['asset_serial'] ?? '';
    $brand_f2        = $_POST['asset_brand'] ?? '';
    $processor_f2    = $_POST['asset_processor'] ?? '';
    $os_f2           = $_POST['asset_os'] ?? '';
    $hd_space_f2     = $_POST['asset_hdd'] ?? '';
    $memory_f2       = $_POST['asset_ram'] ?? '';
    $software_f2     = $_POST['asset_software'] ?? '';
    $tnu_f2          = $_POST['asset_tools'] ?? ''; // Tools & Utilities
    $remarks_f2      = $_POST['asset_remarks'] ?? '';
    $domain_user_f2  = $_POST['asset_domain_user'] ?? '';
    $lan_mac_id_f2   = $_POST['asset_lan_mac'] ?? '';
    $wifi_mac_id_f2  = $_POST['asset_wifi_mac'] ?? '';

    // Handle Checkbox Array for 'others_f2'
    $others_arr      = $_POST['asset_others'] ?? [];
    $others_f2       = implode(", ", $others_arr);

    $signature_f2 = $_POST['signature_f2'] ?? '';
    $received_date_f2 = $_POST['received_date_f2'] ?? '';

    // Capture Race
    $race_input = $_POST['race'] ?? '';
    $race_f1 = ($race_input === 'others' && !empty($_POST['other_race'])) 
               ? $_POST['other_race'] 
               : $race_input;

    // Capture Religion
    $religion_input = $_POST['religion'] ?? '';
    $religion_f1 = ($religion_input === 'others' && !empty($_POST['other_religion'])) 
                   ? $_POST['other_religion'] 
                   : $religion_input;

    // Capture Vehicle Type
    $vehicle_raw = $_POST['vehicle_type'] ?? '';
    $vehicle_other = $_POST['other_vehicle_type'] ?? '';

    $vehicle_type_f1 = ($vehicle_raw === 'others' && !empty($vehicle_other)) 
                    ? $link->real_escape_string($vehicle_other) 
                   : $link->real_escape_string($vehicle_raw);

    // Capture Relationship
    $relationship_input = $_POST['emergency_relation_select'] ?? '';
    $relationship_f1 = ($relationship_input === 'others' && !empty($_POST['other_emergency_relation'])) 
                   ? $_POST['other_emergency_relation'] 
                   : $relationship_input;

    // Capture Bank
    $bank_input = $_POST['bank_name'] ?? '';
    $acc_name_f1 = ($bank_input === 'others' && !empty($_POST['other_bank'])) 
                   ? $_POST['other_bank'] 
                   : $bank_input;

    

    // Start Transaction
    mysqli_begin_transaction($link);

    try {
        // --- STAGE 1: Check Staff ID Duplicates ---
        $check_stmt = mysqli_prepare($link, "SELECT staffid_f1 FROM form_1 WHERE staffid_f1 = ? LIMIT 1");
        mysqli_stmt_bind_param($check_stmt, "s", $staffid);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            throw new Exception("Staff ID $staffid is already registered.");
        }
        mysqli_stmt_close($check_stmt);

        // --- STAGE 2: Insert into form_1 ---
        $sql1 = "INSERT INTO form_1 (
            user_id_f1,
            staffid_f1,
            firstname_f1,
            lastname_f1,
            ic_passport_f1,
            address_f1,
            hphome_f1,
            hp_f1,
            emailp_f1,
            emailc_f1,
            gender_f1,
            age_f1,
            dob_f1,
            nationality_f1,
            pob_f1,
            race_f1,
            religion_f1,
            status_f1,
            vehicle_no_f1,
            vehicle_type_f1,
            hwd_f1,
            sn_f1,
            sin_f1,
            noc_f1,
            cl_f1,
            fos_f1,
            school_f1,
            contact_name_f1,
            contact_number_f1,
            relationship_f1,
            bank_f1,
            acc_name_f1,
            acc_no_f1,
            epf_name_f1,
            epf_num_f1,
            socso_name_f1,
            socso_num_f1,
            tax_name_f1,
            tax_num_f1
        ) VALUES (
        ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
        )";
        $stmt1 = mysqli_prepare($link, $sql1);

        mysqli_stmt_bind_param(
            $stmt1,
            "issssssssssssssssssssssssssssssssssssss",

            $user,
            $staffid,
            $first_name,
            $last_name,
            $ic_passport_f1,
            $address_f1,
            $hphome_f1,
            $hp_f1,
            $emailp_f1,
            $emailc_f1,
            $gender_f1,
            $age_f1,
            $dob_f1,
            $nationality_f1,
            $pob_f1,
            $race_f1,   // <--- Updated value used here
            $religion_f1, // <--- Updated value used here
            $status_f1,
            $vehicle_no_f1,
            $vehicle_type_f1, // <--- Updated value used here
            $hwd_f1,
            $sn_f1,
            $sin_f1,
            $noc_f1,
            $cl_f1,
            $fos_f1,
            $school_f1,
            $contact_name_f1,
            $contact_number_f1,
            $relationship_f1, // <--- Updated value used here
            $bank_f1,
            $acc_name_f1, // <--- Updated value used here
            $acc_no_f1, 
            $epf_name_f1,
            $epf_num_f1,
            $socso_name_f1,
            $socso_num_f1,
            $tax_name_f1,
            $tax_num_f1
        );

        if (!mysqli_stmt_execute($stmt1)) {
            throw new Exception("Failed to save Form 1.");
        }

        // --- STAGE 2.5: Handle Multiple Certificate Uploads ---
        if (!empty($_FILES['edu_cert_file']['name'][0])) {
            $upload_dir = "../uploads/certificates/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
            $files = $_FILES['edu_cert_file'];

            // Prepare the statement for the education_certificate table shown in image_7290b9.png
            $sql_cert = "INSERT INTO education_certificate (user_id_c, certificate, uploaded_on, status) VALUES (?, ?, NOW(), 1)";
            $stmt_cert = mysqli_prepare($link, $sql_cert);

            foreach ($files['name'] as $key => $val) {
                $file_name = basename($files['name'][$key]);
                $file_tmp  = $files['tmp_name'][$key];
                $file_size = $files['size'][$key];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Validate extension and size (2MB)
                if (in_array($ext, $allowed_types) && $file_size <= 2097152) {
                    // Create a unique filename to prevent overwriting
                    $new_filename = "cert_" . $user . "_" . time() . "_" . $key . "." . $ext;
                    $target_file = $upload_dir . $new_filename;

                    if (move_uploaded_file($file_tmp, $target_file)) {
                        // Bind and Execute for each file
                        mysqli_stmt_bind_param($stmt_cert, "is", $user, $new_filename);
                        if (!mysqli_stmt_execute($stmt_cert)) {
                            throw new Exception("Failed to record certificate: " . $file_name);
                        }
                    }
                } else {
                    throw new Exception("File $file_name is invalid (Check size or format).");
                }
            }
            mysqli_stmt_close($stmt_cert);
        }

        // --- STAGE 3: Insert into form_ptb ---
        $sql_ptb = "INSERT INTO form_ptb (form_ptb_userid, ptb_year, Total_gross_taxable_salary, Total_EPF, Total_PCB, Total_Zakat_Paid) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_ptb = mysqli_prepare($link, $sql_ptb);
        mysqli_stmt_bind_param($stmt_ptb, "isdddd", $user, $ptb_year, $gross_salary, $total_epf, $total_pcb, $total_zakat);
        if (!mysqli_stmt_execute($stmt_ptb)) throw new Exception("Failed to save PTB data.");

        // --- STAGE 4: Insert into form_2 (Minimized) ---
        $sql2 = "INSERT INTO form_2 (
            user_id_f2, 
            datesignoff_f2, 
            designation_f2, 
            department_f2, 
            asset_f2, 
            assetno_f2, 
            model_f2, 
            serial_f2, 
            brand_f2, 
            processor_f2, 
            os_f2, 
            hd_space_f2, 
            memory_f2, 
            software_f2, 
            tnu_f2, 
            others_f2, 
            remarks_f2, 
            domain_user_f2, 
            lan_mac_id_f2, 
            wifi_mac_id_f2
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt2 = mysqli_prepare($link, $sql2);

        mysqli_stmt_bind_param($stmt2, "isssssssssssssssssss", 
            $user, 
            $datesignoff_f2, 
            $designation_f2, 
            $department_f2, 
            $asset_f2, 
            $assetno_f2, 
            $model_f2, 
            $serial_f2, 
            $brand_f2, 
            $processor_f2, 
            $os_f2, 
            $hd_space_f2, 
            $memory_f2, 
            $software_f2, 
            $tnu_f2, 
            $others_f2, 
            $remarks_f2, 
            $domain_user_f2, 
            $lan_mac_id_f2, 
            $wifi_mac_id_f2
        );

        if (!mysqli_stmt_execute($stmt2)) {
            throw new Exception("Failed to save Form 2: " . mysqli_stmt_error($stmt2));
        }

        mysqli_stmt_close($stmt2);

        // --- STAGE 5: Finalize ---
        // 1. Update existing registration status
        mysqli_query($link, "UPDATE register SET status_reg = '2' WHERE user_id = '$user'");

        // 2. Insert into form_submit table
        // status_submit = 1 (Waiting for Approval)
        $insert_submit = "INSERT INTO form_submit (user_id_f4, status_check) VALUES ('$user', 1)";
        mysqli_query($link, $insert_submit);

        // 3. Commit the transaction
        mysqli_commit($link);

        echo json_encode([
            "status" => "success", 
            "message" => "Thank you for your submission! Your details have been recorded. You will receive an email with your USERNAME and PASSWORD once your account is approved."
        ]);
        exit;

    } catch (Exception $e) {
        mysqli_rollback($link);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}