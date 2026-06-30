<?php
include '../database/db.php';

if (isset($_POST['submit_status'])) {

    /* ===============================
       1. GET FORM DATA
    =============================== */

    $user_id  = mysqli_real_escape_string($link, $_POST['user_id']);
    $status   = mysqli_real_escape_string($link, $_POST['status_check']);
    $new_user = mysqli_real_escape_string($link, $_POST['admin_username']);
    $fname    = mysqli_real_escape_string($link, $_POST['fname']);
    $lname    = mysqli_real_escape_string($link, $_POST['lname']);
    $email    = mysqli_real_escape_string($link, $_POST['email']);
    $phone    = mysqli_real_escape_string($link, $_POST['phone']);
    $address  = mysqli_real_escape_string($link, $_POST['address']);

    $cid = isset($_POST['company_id']) ? (int)$_POST['company_id'] : 0;

    $date_now = date('Y-m-d H:i:s');


    /* ===============================
       2. UPDATE FORM STATUS
    =============================== */

    $updateSql = "
        UPDATE form_submit 
        SET status_check = '$status',
            date_approved = '$date_now'
        WHERE user_id_f4 = '$user_id'
    ";

    mysqli_query($link, $updateSql);


    /* ===============================
       3. DELETE EXISTING USER (IMPORTANT)
    =============================== */

    mysqli_query(
        $link,
        "DELETE FROM user WHERE form_userid = '$user_id'"
    );


    /* ===============================
       4. APPROVE USER → INSERT NEW
    =============================== */

    if ($status == '2') {

        $defaultPassword = "F$b1l$b@123";
        $pass = password_hash($defaultPassword, PASSWORD_DEFAULT);

        $insertSql = "
            INSERT INTO user (
                username,
                password,
                name,
                lastname,
                address,
                phone,
                email,
                role,
                status,
                date_approved,
                form_userid,
                companyidd,
                user_status
            ) VALUES (
                '$new_user',
                '$pass',
                '$fname',
                '$lname',
                '$address',
                '$phone',
                '$email',
                2,
                '1',
                '$date_now',
                '$user_id',
                $cid,
                'Active'
            )
        ";

        if (mysqli_query($link, $insertSql)) {
            header("Location: ../awaiting-approval?msg=approved");
            exit;
        } else {
            echo "Error: " . mysqli_error($link);
            exit;
        }
    }


    /* ===============================
       5. REJECT USER → DO NOTHING OR LOG
    =============================== */

    else {

        // optional: keep record as inactive log OR skip insert

        mysqli_query($link, "
            UPDATE user_log SET status='Inactive'
            WHERE form_userid = '$user_id'
        ");

        header("Location: ../awaiting-approval?msg=rejected");
        exit;
    }
}
?>