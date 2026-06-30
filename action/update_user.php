<?php
include_once '../database/db.php';
session_start();

if(isset($_POST['update_user_btn'])) {
    $id = $_POST['user_id'];
    $form_userid = $_POST['form_userid']; 
    $status = $_POST['user_status'];
    $role = $_POST['role']; // 1 for Admin, 2 for User
    $company = $_POST['company_id'];

    mysqli_begin_transaction($link);

    try {
        // Update user table
        $query1 = "UPDATE user SET 
                   role = '$role',
                   companyidd = '$company',
                   user_status = '$status'
                   WHERE id = '$id'";
        mysqli_query($link, $query1);

        // Update register table (only if form_userid exists)
        if (!empty($form_userid)) {
            $query2 = "UPDATE register SET 
                       company_id = '$company' 
                       WHERE user_id = '$form_userid'";
            mysqli_query($link, $query2);
        }

        mysqli_commit($link);

        // --- ROLE-BASED REDIRECTION LOGIC ---
        if ($role == '1') {
            header("Location: ../admin?msg=updated");
        } else {
            header("Location: ../user?msg=updated");
        }
        exit();

    } catch (Exception $e) {
        mysqli_rollback($link);
        
        // Error redirection logic
        if ($role == '1') {
            header("Location: ../admin?msg=error");
        } else {
            header("Location: ../user?msg=error");
        }
        exit();
    }
}
?>