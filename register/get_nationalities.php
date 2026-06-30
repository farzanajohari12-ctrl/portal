<?php
    // Include database linkection, header file
    require_once "../database/db.php";

    // Query to get nationalities
    $sql = "SELECT * FROM nationality ORDER BY name_n ASC";
    $result = $link->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row["name_n"].'">'.$row["name_n"].'</option>';
        }
    } else {
        echo '<option value="">No results found</option>';
    }

    $link->close();
?>