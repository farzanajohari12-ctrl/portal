<?php

    // Get user ID from the session
    $id = $_SESSION["id"];

    // Get today's date in the format "d/m/Y"
    $today = date("d/m/Y");
   
    // Build SQL query to select user information based on ID and status
    $sql ="SELECT * FROM user WHERE id='".$id."' AND status='1'";
    
    // Execute the SQL query using mysqli_query
    $res = mysqli_query($link, $sql);

    // Fetch the first row of the result set as an associative array
    $row=mysqli_fetch_array($res);

    // Get the user role from the fetched row
    $role = $row["role"];

?>