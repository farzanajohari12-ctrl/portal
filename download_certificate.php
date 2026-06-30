<?php

if(!empty($_GET['file'])){
    // Sanitize the filename to prevent directory traversal attacks
    $filename = basename($_GET['file']);

    // Construct the full file path
    $filepath = 'certificate_upload/' . $filename;

    if(!empty($filename) && file_exists($filepath)){
        // Set headers for file download
        header("Cache-Control: public");
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/zip");
        header("Content-Transfer-Emcoding: binary");

        // Read and output the file contents
        readfile($filepath);
        exit;
    }else{
        // Handle the case when the file doesn't exist
        echo "<script>
            alert('This File Does not exists.');
            window.location.href='personal_details_form.php?user={$user}'
            </script>";
    }
    
}else {
    // Provide a message or redirect if the 'file' parameter is not present
    echo "<script>
        alert('File parameter is missing.');
        window.location.href='personal_details_form.php?user={$user}';
        </script>";
}

?>