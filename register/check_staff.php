<?php
// /var/www/html/portal.intralogyc/register/check_staff.php

// 1. Absolute path to db connection to avoid path errors
include __DIR__ . '/../database/db.php';

if (isset($_POST['staff_id'])) {
    $staff_id = trim($_POST['staff_id']);
    
    // Check against the staffid_f1 column in form_1
    $stmt = mysqli_prepare($link, "SELECT staffid_f1 FROM form_1 WHERE staffid_f1 = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $staff_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "exists";
    } else {
        echo "available";
    }
    
    mysqli_stmt_close($stmt);
}
exit(); // Ensure no extra HTML is appended