<?php
    // Including the database connection file
    include_once 'database/db.php';

    // Retrieving the user ID from the session
    $user = $_SESSION['form_userid'];

    // Getting the current date in the format 'd/m/Y'
    $today = date("d/m/Y");

    // Updating the 'notification' table based on user ID and title
    $query_run = mysqli_query($link, "UPDATE `notification` SET `status` = '1', `date_clear` = '$today' WHERE user_id_form='$user' AND title='2'") or die(mysqli_error());

    // Checking if the update operation was successful
    if($query_run){
        // Redirecting to the 'index.php' page after successful update
        header('Location: index.php');
    }

    
?>