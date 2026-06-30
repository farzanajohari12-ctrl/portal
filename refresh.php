<?php
    include 'database/db.php';

    $group_id = $_GET['group_id'];
    $product = $_POST['product'];

    $checkgp = "SELECT * FROM group_product WHERE groupid='$group_id' AND product='$product'";
        $res_u = mysqli_query($link, $checkgp);
        if(mysqli_num_rows($res_u) > 0){
            foreach($group_id as $item){

                $select_p = "SELECT * FROM group_product WHERE groupid = '$item'";
                $query_select = mysqli_query($link, $select_p);
        
                while($row = mysqli_fetch_array($query_select)){
                    $productss = $row['product'];
    
                    $query = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$users', '$item', '$productss', '0')";
                    $query_run = mysqli_query($link, $query);
                    // error_reporting(E_ALL);
                    // exit();
    
                    if($query_run){
                        $_SESSION['status'] = "Data Saved Successfully";
                        $_SESSION['status_code'] = "success";
                        header("location: product-group.php?group_id={$group_id}");
            
                    }else{
                        $_SESSION['status'] = "Data Failed!";
                        $_SESSION['status_code'] = "error";
                        header("location: product-group.php?group_id={$group_id}");
            
                    }
    
                }
            
            
            }
           
           
        }else{
            
            $sql = "DELETE FROM user_group WHERE groupid='$group_id' AND product='$product'";
        
            $res=mysqli_query($link, $sql);
            header("location: product-group.php?group_id={$group_id}");
        }


?>