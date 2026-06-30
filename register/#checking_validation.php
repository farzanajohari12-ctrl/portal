<?php
    // Include database connection file
    require_once "../database/db.php";

    // Checking validation staff id
    if(isset($_POST['check_submit_btn'])){
        $staffid = $_POST['staff_id'];

        // Check if the staff ID already exists in the 'form_1' table
        $staffid_query = "SELECT * FROM form_1 WHERE staffid_f1='$staffid'";
        $staffid_query_run = mysqli_query($link, $staffid_query);

        // If there are rows, the staff ID already exists
        if(mysqli_num_rows($staffid_query_run) > 0){
            
            echo "Staff ID Aready Exits. Please try another !";
        }
    }

    // Checking validation staff id
    if(isset($_POST['check_submit_btn_email_personal'])){
        $emailp_id = $_POST['emailp_id'];

        // Check if the email ID already exists in the 'form_1' table
        $staffid_query = "SELECT * FROM form_1 WHERE emailp_f1='$emailp_id'";
        $staffid_query_run = mysqli_query($link, $staffid_query);

        // If there are rows, the email ID already exists
        if(mysqli_num_rows($staffid_query_run) > 0){
            
            echo "Email Aready Exits. Please try another !";
        }
    }

    // Checking validation staff id
    if(isset($_POST['check_submit_btn_email_company'])){
        $emailc_id = $_POST['emailc_id'];
    
        // Check if the email ID already exists in the 'form_1' table
        $staffid_query = "SELECT * FROM form_1 WHERE emailc_f1='$emailc_id'";
        $staffid_query_run = mysqli_query($link, $staffid_query);

        // If there are rows, the email ID already exists
        if(mysqli_num_rows($staffid_query_run) > 0){
            
            echo "Email Aready Exits. Please try another !";
        }
    }

?>