<?php
require_once "database/db.php";

if(isset($_POST["user_name"])){
    $query = "SELECT * FROM user WHERE username='". $_POST["username"]. "'";
    $result = mysqli_query($link, $query);
    echo mysqli_num_rows($result);
    
}
?>