<?php
    include '../database/db.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_setting'])) {
        
        // 1. Validate file exists
        if (!isset($_FILES['uploadfile']) || $_FILES['uploadfile']['error'] !== UPLOAD_ERR_OK) {
            die("Upload failed with error code: " . $_FILES['uploadfile']['error']);
        }

        $key = $_POST['setting_key'];
        $file = $_FILES['uploadfile'];
        
        $subfolder = ($key == 'favicon') ? 'img/favicon' : 'img/logo';
        $uploadDir = "/var/www/html/portal.intralogyc/uploads/" . $subfolder . "/";

        // 2. Ensure Directory Exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true); 
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = $key . "_" . time() . "." . $ext;
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // 3. Ensure $link exists
            if (!isset($link)) {
                die("Database connection variable '\$link' not found. Check db.php");
            }

            $stmt = $link->prepare("UPDATE settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?");
            $stmt->bind_param("ss", $newFileName, $key);
            
            if ($stmt->execute()) {
                header("Location: ../theme?msg=updated");
                exit(); // Always exit after a header redirect
            } else {
                die("Database Error: " . $stmt->error);
            }
        } else {
            die("Could not move file to: " . $targetPath . ". Check folder permissions.");
        }
    }
?>