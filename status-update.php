<?php
    // Include database connection file
    include_once 'database/db.php';

    $today = date("d/m/Y");  // Get the current date

    // Check if 'id' is set in the URL
    if($_GET['id']){
        $id= $_GET['id'];

        // Update the notification table
        $query_run = mysqli_query($link, "UPDATE `notification` SET `status` = '1', `date_clear` = '$today' WHERE user_id_form='$id'") or die(mysqli_error());

        // Check if the update was successful
        if($query_run){
            // Redirect to the status.php page with the updated user ID
            header( "Location: status.php?id={$id}" );
        }
    
    }
   
    
?>