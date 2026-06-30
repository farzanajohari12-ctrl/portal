<?php
// 1. Connection and Dependencies
include '../database/db.php'; 

if (isset($_POST['id']) && isset($_POST['image'])) {
    
    $unique_id = $_POST['id']; 
    $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
    $img = $_POST['image'];
    
    // 2. Process Image
    $img = str_replace('data:image/png;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    $data = base64_decode($img);
    
    // 3. Define Filename
    $fileName = "sig_" . $user_id . "_" . $unique_id . ".png";
    $folderPath = "../uploads/sigs/";
    $fileFullPath = $folderPath . $fileName;
    
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    if (file_put_contents($fileFullPath, $data)) {
        
        $status = 1; 
        $date_sign = date("Y-m-d H:i:s");

        /* 4. UPSERT LOGIC (Insert or Update)
           We use 'user_id_s' to check for existence. 
           If it exists, we update the filename and the date.
        */
        $sql = "INSERT INTO signature (signature_name, user_id_s, status, date_sign) 
                VALUES (?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                signature_name = VALUES(signature_name), 
                date_sign = VALUES(date_sign),
                status = VALUES(status)";

        $stmt = mysqli_prepare($link, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssis", $fileName, $user_id, $status, $date_sign);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "success";
            } else {
                echo "Database Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "SQL Error: " . mysqli_error($link);
        }
    } else {
        echo "Write Error";
    }
}
?>