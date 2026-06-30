<?php
    // Start the PHP session
    session_start();

    // Include the database connection file
    require_once "database/db.php";
	
    // Import necessary classes from PHPMailer library
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\OAuth;

    // Include PHPMailer library files
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/OAuth.php';

    // Create a new PHPMailer object
    $mail = new PHPMailer(true);

    // Initialize variables for email messages
    $msg_auth_sign ="";
    $msg_auth_sign_name="";
    $msg_off="";

   // Fetch email settings from the database
    $select_smtp_email = "SELECT * FROM email_setting WHERE email_id='1'";
    $sql1 = mysqli_query($link, $select_smtp_email);
    $row = mysqli_fetch_assoc($sql1);

    // Extract email settings from the fetched row
    $smtp_server = $row['smtp_server'];
    $smtp_username = $row['smtp_username'];
    $smtp_password = $row['smtp_password'];
    $smtp_secure = $row['smtp_secure'];
    $port = $row['port'];
	

    if(isset($_POST['btn-add'])){
        // Extract data from the form submission
        $gname = $link -> real_escape_string($_POST['gname']);
        $gdate = $_POST['gdate'];
        $productlists = $_POST['productlists'];

        // Check if the group name already exists in the database
        $checkname = "SELECT * FROM groups WHERE name='$gname' LIMIT 1";
        $res_u = mysqli_query($link, $checkname);

        if(mysqli_num_rows($res_u) > 0){
            // If the group name already exists, set error message and redirect
            $_SESSION['status'] = "Sorry, Group Name already Exits!";
            $_SESSION['status_code'] = "error";
            header("location: group-product.php");
        }else{
            // If the group name is unique, insert the new group into the database
            $sql = "INSERT INTO groups (name, date) VALUES ('$gname', '$gdate')";
            $query_run = mysqli_query($link, $sql);

            if($query_run){
                // If the insertion is successful, retrieve the new group ID
                $group_id = mysqli_insert_id($link);
				$_SESSION['status'] = "Data Saved Successfully !";
				$_SESSION['status_code'] = "success";
				header("location: group-product.php");

            }else{
                // If the insertion fails, set error message and redirect
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: group-product.php");
            }

        }
    
    }

    if(isset($_POST['btn-add-product'])){
        // Extract data from the form submission
        $groups = $_POST['groups'];
        $productlists = $_POST['productlists'];

        // Check if inputs are empty
        if(empty($groups) || empty($productlist)){
            echo '<script>alert("Inputs are empty");
            location="group-product.php";</script>';
        }else{

            // Loop through each product in the product list
            foreach($productlists as $productitems){
                // Insert each product into the product_group table
                $sql = "INSERT INTO product_group (product_name, group_id_P) VALUES ('$productitems', '$groups')";
                if(mysqli_query($link, $sql)){
                    // If insertion is successful, display success message and redirect
                    echo '<script>alert("New record created successfull");
                    location="group-product.php";</script>';
                }else{
                    echo "Error: " . $sql . "<br>" . mysqli_error($link);
                }
            }
        }
            
    }

    // Create new user
    if(isset($_POST['add-user'])){
		
        $staffid = $_POST['staffid'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $status = $_POST['status'];
        $role =  $_POST['role'];
        $email = $_POST['email'];
        $name = $link -> real_escape_string($_POST['name']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $tel = $_POST['tel'];
        $address = $link -> real_escape_string($_POST['address']);
        $inputCity = $_POST['inputCity'];
        $inputState = $_POST['inputState'];
        $inputZip = $_POST['inputZip'];
        $country = $_POST['country'];
        $designation_f2 = $link -> real_escape_string($_POST['designation_f2']);
        $c_id = $_POST['c_id'];
        $today = date("d/m/Y"); 
       
        $verify_token=md5(rand());

        $checkusername = "SELECT * FROM user WHERE username='$username' LIMIT 1";
        $res_u = mysqli_query($link, $checkusername);

        $checkstaffid = "SELECT * FROM form_1 WHERE staffid_f1='$staffid' LIMIT 1";
        $res_staffid = mysqli_query($link, $checkstaffid);

        $checkemail = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        $res_email = mysqli_query($link, $checkemail);

        if(mysqli_num_rows($res_u) > 0){
            $_SESSION['status'] = "Sorry, Username already Taken!";
            $_SESSION['status_code'] = "error";
           header("location: user.php");
        }else if(mysqli_num_rows($res_staffid) > 0){
            $_SESSION['status'] = "Sorry, Staff ID already Taken!";
            $_SESSION['status_code'] = "error";
           header("location: user.php");
        }else if(mysqli_num_rows($res_email) > 0){
            $_SESSION['status'] = "Sorry, Email already Taken!";
            $_SESSION['status_code'] = "error";
           header("location: user.php");
        }else{

            $sqlr = "INSERT INTO register (company_id, date_register, status_reg) VALUES ('$c_id', '$today', '1')";
            $query_sqlr = mysqli_query($link, $sqlr);

            if($query_sqlr){
                $last_id = mysqli_insert_id($link);

                $sqlf1 = "INSERT INTO form_1 (user_id_f1, staffid_f1, firstname_f1, lastname_f1, address_f1, hp_f1, emailc_f1) VALUES ('$last_id', '$staffid', '$name', '$lastname', '$address', '$tel', '$email')";
                $query_sqlf1 = mysqli_query($link, $sqlf1);

                $sqlfptb = "INSERT INTO form_ptb (form_ptb_userid) VALUES ('$last_id')";
                $query_sqlfptb = mysqli_query($link, $sqlfptb);

                $sqlf2 = "INSERT INTO form_2 (user_id_f2, designation_f2) VALUES ('$last_id', '$designation_f2')";
                $query_sqlf2 = mysqli_query($link, $sqlf2);

                $sqlf3 = "INSERT INTO form_3 (user_id_f3) VALUES ('$last_id')";
                $query_sqlf3 = mysqli_query($link, $sqlf3);

                $sqls = "INSERT INTO form_submit (user_id_f4) VALUES ('$last_id')";
                $query_sqls= mysqli_query($link, $sqls);

                $sql = "INSERT INTO user (username, password, name, lastname, address, phone, email, role, verify_token, status, date_approved, form_userid, companyidd) VALUES ('$username','$password','$name', '$lastname', '$address', '$tel', '$email', '$role', '$verify_token', '$status', '$today', '$last_id', '$c_id')";
                $query_sql = mysqli_query($link, $sql);

                $sql_com = "INSERT INTO comment (uc_id, c_status, send_email) VALUES ('$last_id', 'Approval', '1')";
                $sql_runc = mysqli_query($link, $sql_com);


                if($c_id == "2"){

                    try {
                        //Server settings
                        $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                        $mail->isSMTP();                                      // Set mailer to use SMTP
                        $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                        $mail->SMTPAuth = true;                               // Enable SMTP authentication
                        $mail->Username = $smtp_username;                 // SMTP username
                        $mail->Password = $smtp_password;                           // SMTP password
                        $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                        $mail->Port = $port;                                    // TCP port to connect to
            
                        //Recipients
                        $mail->setFrom($smtp_username, $smtp_username);
                        $mail->addAddress($email);
                        // $mail->addReplyTo($email, $name);
            
                        //Content
                        $mail->isHTML(true);                                  // Set email format to HTML
                        $mail->Subject =  "REGISTRATION";
                        $mail->Body    = '<!DOCTYPE html>
                            <html lang="en">
                                <head>
                                    <title></title>
                                    <meta charset="utf-8">
                                    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                                </head>
                                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                    
                                        <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                        <br><br>
                                        Dear '.$name.' '.$lastname.', <br><br>
                                        Your user registration apllication has been approved.
            
                                        <br><br>
                                        Username: '.$username.'<br>
                                        Password: F$b1l$b@123
                                        <br><br>
                                        
                                        You can reset your password by clicking the link below:
                                        <br>
                                        <a href="'.$domainURL.'password-change.php?token='.$verify_token.'"> Reset your password </a>
                                        <br><br>
                                        Thank you for reaching us.
                                    
                                    </div>
          
                                    
                                
                                    
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
                
                                        INTRA LOGYC SDN BHD
                            
                                    
                                    </div>
                                
                                </body>
                            </html>';
            
                        $mail->send();
                
                    } catch (Exception $e) {
                    ?>
                        <?php echo $mail->ErrorInfo; ?>
                        <?php
                    }
          
                    $_SESSION['status'] = "Email sent Successfully !";
                    $_SESSION['status_code'] = "success";
                    header( "Location: user.php" );
          
          
                }else if($c_id == "1"){
          
                    try {
                      //Server settings
                      $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                      $mail->isSMTP();                                      // Set mailer to use SMTP
                      $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                      $mail->SMTPAuth = true;                               // Enable SMTP authentication
                      $mail->Username = $smtp_username;                 // SMTP username
                      $mail->Password = $smtp_password;                           // SMTP password
                      $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                      $mail->Port = $port;                                    // TCP port to connect to
          
                      //Recipients
                      $mail->setFrom($smtp_username, $smtp_username);
                      $mail->addAddress($email);
                      // $mail->addReplyTo($email, $name);
          
                      //Content
                      $mail->isHTML(true);                                  // Set email format to HTML
                      $mail->Subject =  "REGISTRATION";
                      $mail->Body    = '<!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <title></title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            </head>
                            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                
                                    <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                    <br><br>
                                    Dear '.$name.' '.$lastname.', <br><br>
                                    Your user registration application has been approved.
        
                                    <br><br>
                                    Username: '.$username.'<br>
                                    Password: F$b1l$b@123
                                    <br><br>
                                    
                                    You can reset your password by clicking the link below:
                                    <br>
                                    <a href="'.$domainURL.'password-change.php?token='.$verify_token.'"> Reset your password </a>
                                    <br><br>
                                    Thank you for reaching us.
                                
                                </div>
        
                                
                            
                                
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                                    FRONIX SDN BHD
                        
                                
                                </div>
                            
                            </body>
                        </html>';
          
                      $mail->send();
              
                    } catch (Exception $e) {
                    ?>
                        <?php echo $mail->ErrorInfo; ?>
                        <?php
                    }
          
                    $_SESSION['status'] = "Email sent Successfully !";
                    $_SESSION['status_code'] = "success";
                    header( "Location: user.php" );
                }
                $_SESSION['status'] = "User created Successfully !";
				$_SESSION['status_code'] = "success";
				header("location: user.php");

            }else{
                $_SESSION['status'] = "Data Failed!";
				$_SESSION['status_code'] = "error";
				header("location: user.php");
            }
        }   
    }

    if(isset($_POST['btn-add-userg'])){

        $groups = $_POST['groups'];
        $users = $_POST['users'];

        foreach($groups as $item){

            $select_p = "SELECT * FROM group_product WHERE groupid = '$item'";
            $query_select = mysqli_query($link, $select_p);
    
            while($row = mysqli_fetch_array($query_select)){
                $productss = $row['product'];

                foreach($users as $item2){

                    $query = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$item2', '$item', '$productss', '0')";
                    $query_run = mysqli_query($link, $query);

                    if($query_run){
                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                        header("location: group_product.php");
            
                    }else{
                        $_SESSION['status'] = "Data Failed!";
                        $_SESSION['status_code'] = "error";
                        header("location: group_product.php");
            
                    }

                }

            }
        
        
        }

        // product in groups not exits
        foreach($groups as $item){

            foreach($users as $item2){
                $query = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$item2', '$item', NULL, '0')";
                $query_run = mysqli_query($link, $query);

                if($query_run){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: group-product.php");
        
                }else{
                    $_SESSION['status'] = "Data Failed!";
                    $_SESSION['status_code'] = "error";
                    header("location: group-product.php");
        
                }
            }
    
        }
       
        
    }

    // Add user to group
    if(isset($_POST['btn-add-userug'])){

        $groups = $_POST['groups'];
        $users = $_GET['user_id'];
  
        foreach($groups as $item){
  
            $select_p = "SELECT * FROM group_product WHERE groupid = '$item'";
            $query_select = mysqli_query($link, $select_p);
    
            while($row = mysqli_fetch_array($query_select)){
                $productss = $row['product'];
  
                $query = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$users', '$item', '$productss', '0')";
                $query_run = mysqli_query($link, $query);
  
                if($query_run){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: user-group.php");
        
                }else{
                    $_SESSION['status'] = "Data Failed!";
                    $_SESSION['status_code'] = "error";
                    header("location: user-group.php");
        
                }
  
            }
        
        
        }
  
        // product in groups not exits
        foreach($groups as $item){
  
            $query = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$users', '$item', NULL, '0')";
            $query_run = mysqli_query($link, $query);
  
            if($query_run){
                $_SESSION['status'] = "Data Saved Successfully !";
                $_SESSION['status_code'] = "success";
                header("location: user-group.php");
    
            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: user-group.php");
    
            }
    
        }
        
    
        
    }

    if(isset($_POST['btn-add-product-new'])){
        $form_id_p = $_POST['form_id_p'];
        $userss = $_POST['userss'];
        $productlists = $_POST['productlists'];
		error_reporting(E_ALL);
        if(empty($userss) || empty($productlists)){
            echo "<script>
            alert('Inputs are empty')
            window.location.replace('product.php?user_id={$userss}');
        </script>";
        }else{
			
			$sql = mysqli_query($link, "SELECT * FROM user_product WHERE userid = '$userss'");
			$array_inserted = array();
			while($datainserted = mysqli_fetch_array($sql))
			{
				$array_inserted[] = $datainserted['product_id'];
			}
			// Delete code
			foreach($array_inserted as $k1=>$v1)
			{
				if(!in_array($v1,$productlists))
				{
					$sql = mysqli_query($link, "DELETE FROM user_product WHERE userid = '$userss' AND product_id = '$v1' ");
					
					$sqlD = mysqli_query($link, "DELETE FROM user_group WHERE userid = '$userss' AND product = '$v1' ");
				}
		    }

            foreach($productlists as $productitems){
        
                $sql11 = "INSERT INTO user_product (userid, product_id, form_id_p) VALUES ('$userss', '$productitems', '$form_id_p')";
                $query_run = mysqli_query($link, $sql11) or die(mysqli_error($link));
				
				$ug_id1 = mysqli_insert_id($link);
				
				$sql11_g = "INSERT INTO user_group (userid, groupid, product, up_id1, form_id_gp) VALUES ('$userss', '0' , '$productitems', '$ug_id1', '$form_id_p')";
                $query_run_group = mysqli_query($link, $sql11_g) or die(mysqli_error($link));
            }
			
			
			if($query_run_group){
				$_SESSION['status'] = "Data Saved Successfully !";
				$_SESSION['status_code'] = "success";
				echo "<script>window.location.href='product.php?user_id={$userss}'</script>";
	
			}else{
				$_SESSION['status'] = "Data Failed!";
				$_SESSION['status_code'] = "error";
				header("location: group-product.php");
				echo "<script>window.location.href='group-product.php'</script>";
			}
        }
        
    }

    if(isset($_POST['btn-add-product-group'])){
        $groupidss = $_POST['groupidss'];
        $productlists = $_POST['productlists'];

        $checkgroupexits = "SELECT * FROM user_group WHERE groupid='$groupidss'";
        $res_u = mysqli_query($link, $checkgroupexits);

        if(empty($groupidss) || empty($productlists)){
            echo "<script>
            alert('Inputs are empty')      
			window.location.replace('list-user.php?group_id={$groupidss}');
            </script>";

        }else if($res_u){

            $select_userid = "SELECT * FROM user_group WHERE groupid='$groupidss'";
            $sql1 = mysqli_query($link, $select_userid);
            $row = mysqli_fetch_assoc($sql1);
            $userid = $row['userid'];

            if(mysqli_num_rows($res_u) > 0){

                $sql = mysqli_query($link, "SELECT * FROM group_product WHERE groupid = '$groupidss'");
                $array_inserted = array();
                while($datainserted = mysqli_fetch_array($sql))
                {
                    $array_inserted[] = $datainserted['product'];
                }
               // Delete code
                foreach($array_inserted as $k1=>$v1)
                {
                    if(!in_array($v1,$productlists))
                    {
                        $sql = mysqli_query($link, "DELETE FROM group_product WHERE groupid = '$groupidss' AND product = '$v1' ");
                    }
                }
                
                foreach($productlists as $productitems){

                    $sql11 = "INSERT INTO group_product (groupid, product) VALUES ('$groupidss', '$productitems')";
                    $query_run = mysqli_query($link, $sql11);
                    
                    if($query_run){

                        $sqlug = "INSERT INTO user_group (userid, groupid, product, up_id1) VALUES ('$userid', '$groupidss', '$productitems', '0')";
                        $query_run_ug = mysqli_query($link, $sqlug);

                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                        header("location: product-group.php?group_id={$groupidss}");
            
                    }else{
                        $_SESSION['status'] = "Data Failed!";
                        $_SESSION['status_code'] = "error";
                        header("location: group-product.php");
            
                    }

                
                }


                
            }else{

                $sql = mysqli_query($link, "SELECT * FROM group_product WHERE groupid = '$groupidss'");
                $array_inserted = array();
                while($datainserted = mysqli_fetch_array($sql))
                {
                    $array_inserted[] = $datainserted['product'];
                }
                // Delete code
                foreach($array_inserted as $k1=>$v1)
                {
                    if(!in_array($v1,$productlists))
                    {
                        $sql = mysqli_query($link, "DELETE FROM group_product WHERE groupid = '$groupidss' AND product = '$v1' ");
                    }
                }
                
                foreach($productlists as $productitems){
        
    
                    $sql11 = "INSERT INTO group_product (groupid, product) VALUES ('$groupidss', '$productitems')";
                    $query_run = mysqli_query($link, $sql11);
                    
                    if($query_run){
    
                        $_SESSION['status'] = "Data Saved Successfully !";
                        $_SESSION['status_code'] = "success";
                        header("location: product-group.php?group_id={$groupidss}");
            
                    }else{
                        $_SESSION['status'] = "Data Failed!";
                        $_SESSION['status_code'] = "error";
                        header("location: group-product.php");
            
                    }
    
                   
                }
            }

           

        }
        
    }

    // Edit group details
    if(isset($_POST['update_group'])){

        $id = $_POST['group_id'];
        $gname = $link -> real_escape_string($_POST['gname']);
        $gdate = $_POST['gdate'];

        $query_run = mysqli_query($link, "UPDATE `groups` SET `name` = '$gname', `date` = '$gdate' WHERE `group_id` = '$id'") or die(mysqli_error());

        if($query_run){
            $_SESSION['status'] = "Data Saved Successfully !";
            $_SESSION['status_code'] = "success";
            header("location: group-product.php");

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: group-product.php");

        }

    }

    // Edit user details
    if(isset($_POST['update_user'])){

        $id = $_POST['user_id'];

        $username = $_POST['username'];
        $name = $link -> real_escape_string($_POST['name']);
        $lastname = $link -> real_escape_string($_POST['lastname']); 
        $tel = $_POST['tel'];
         $address = $link -> real_escape_string($_POST['address']);
        $email = $_POST['email'];

        $checkusername = "SELECT * FROM user WHERE username='$username' LIMIT 1";
        $res_u = mysqli_query($link, $checkusername);

        if(mysqli_num_rows($res_u) > 0){

            $_SESSION['status'] = "Sorry, username already taken!";
            $_SESSION['status_code'] = "error";
            header("location: user.php");

        }else{
            
            $query_run = mysqli_query($link, "UPDATE `user` SET `username` = '$username' WHERE `id` = '$id'") or die(mysqli_error());
           
            if($query_run){
                $_SESSION['status'] = "Data Saved Successfully!";
                $_SESSION['status_code'] = "success";
               header("location: user.php");

            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: user.php");
    
            }

        }

        $query_run1 = mysqli_query($link, "UPDATE `user` SET `name` = '$name', `lastname` = '$lastname', `address` = '$address', `phone` = '$tel', `email` = '$email' WHERE `id` = '$id'") or die(mysqli_error());
        if($query_run1){
            $query_run_form1 = mysqli_query($link, "UPDATE `form_1` SET `name` = '$name', `lastname` = '$lastname', `address` = '$address', `phone` = '$tel', `email` = '$email' WHERE `id` = '$id'") or die(mysqli_error());

        }


    }

    // Create new admin
    if(isset($_POST['add-admin'])){
		
        $username = $_POST['username'];
        $password = $_POST['password'];

        $status = $_POST['status'];
        $role =  $_POST['role'];

        $email = $_POST['email'];
        $name = $link -> real_escape_string($_POST['name']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $tel = $_POST['tel'];
        $address = $link -> real_escape_string($_POST['address']);
        $inputCity = $_POST['inputCity'];
        $inputState = $_POST['inputState'];
        $inputZip = $_POST['inputZip'];
        $country = $_POST['country'];

        $c_id = $_POST['c_id'];
        $today = date("d/m/Y"); 
       
        $verify_token=md5(rand());

        $checkusername = "SELECT * FROM user WHERE username='$username' LIMIT 1";
        $res_u = mysqli_query($link, $checkusername);

        $checkemail = "SELECT * FROM user WHERE email='$email' LIMIT 1";
        $res_email = mysqli_query($link, $checkemail);

        if(mysqli_num_rows($res_u) > 0){
            $_SESSION['status'] = "Sorry, Username already Taken!";
            $_SESSION['status_code'] = "error";
           header("location: admin.php");
        }else if(mysqli_num_rows($res_email) > 0){
            $_SESSION['status'] = "Sorry, Email already Taken!";
            $_SESSION['status_code'] = "error";
           header("location: user.php");
        }else{

            $sqlr = "INSERT INTO register (company_id, date_register, status_reg) VALUES ('$c_id', '$today', '1')";
            $query_sqlr = mysqli_query($link, $sqlr);

            if($query_sqlr){
                $last_id = mysqli_insert_id($link);

                $sqlf1 = "INSERT INTO form_1 (user_id_f1, firstname_f1, lastname_f1, address_f1, hp_f1, emailc_f1) VALUES ('$last_id', '$name', '$lastname', '$address', '$tel', '$email')";
                $query_sqlf1 = mysqli_query($link, $sqlf1);

                $sqlfptb = "INSERT INTO form_ptb (form_ptb_userid) VALUES ('$last_id')";
                $query_sqlfptb = mysqli_query($link, $sqlfptb);

                $sqlf2 = "INSERT INTO form_2 (user_id_f2) VALUES ('$last_id')";
                $query_sqlf2 = mysqli_query($link, $sqlf2);

                $sqlf3 = "INSERT INTO form_3 (user_id_f3) VALUES ('$last_id')";
                $query_sqlf3 = mysqli_query($link, $sqlf3);

                $sqls = "INSERT INTO form_submit (user_id_f4) VALUES ('$last_id')";
                $query_sqls= mysqli_query($link, $sqls);

                $sql = "INSERT INTO user (username, password, name, lastname, address, phone, email, role, verify_token, status, date_approved, form_userid, companyidd) VALUES ('$username','$password','$name', '$lastname', '$address', '$tel', '$email', '$role', '$verify_token', '$status', '$today', '$last_id', '$c_id')";
                $query_sql = mysqli_query($link, $sql);

                $sql_com = "INSERT INTO comment (uc_id, c_status, send_email) VALUES ('$last_id', 'Approval', '1')";
                $sql_runc = mysqli_query($link, $sql_com);

                if($c_id == "2"){

                    try {
                        //Server settings
                        $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                        $mail->isSMTP();                                      // Set mailer to use SMTP
                        $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                        $mail->SMTPAuth = true;                               // Enable SMTP authentication
                        $mail->Username = $smtp_username;                 // SMTP username
                        $mail->Password = $smtp_password;                           // SMTP password
                        $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                        $mail->Port = $port;                                    // TCP port to connect to
            
                        //Recipients
                        $mail->setFrom($smtp_username, $smtp_username);
                        $mail->addAddress($email);
                        // $mail->addReplyTo($email, $name);
            
                        //Content
                        $mail->isHTML(true);                                  // Set email format to HTML
                        $mail->Subject =  "REGISTRATION";
                        $mail->Body    = '<!DOCTYPE html>
                            <html lang="en">
                                <head>
                                <title></title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                                </head>
                                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                    
                                        <img src="'.$domainURL.'img/company/intralogyc_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                        <br><br>
                                        <b>Dear '.$name.' '.$lastname.',</b> <br><br>
                                        Your user registration application has been approved.
            
                                        <br><br>
                                        Username: <b>'.$username.'</b><br>
                                        Password: <b>F$b1l$b@123</b>
                                        <br><br>
                                        
                                        You can reset your password by clicking the link below:
                                        <br>
                                        <a href="'.$domainURL.'password-change.php?token='.$verify_token.'"> Reset your password </a>
                                        <br><br>
                                        Thank you for reaching us.
                                    
                                    </div>
          
                                    
                                
                                    
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
                
                                        INTRA LOGYC SDN BHD
                            
                                    
                                    </div>
                                
                                </body>
                            </html>';
            
                        $mail->send();
                
                    } catch (Exception $e) {
                    ?>
                        <?php echo $mail->ErrorInfo; ?>
                        <?php
                    }
          
                    $_SESSION['status'] = "Email sent Successfully !";
                    $_SESSION['status_code'] = "success";
                    header( "Location: admin.php" );
          
          
                }else if($c_id == "1"){
          
                    try {
                        //Server settings
                        $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                        $mail->isSMTP();                                      // Set mailer to use SMTP
                        $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                        $mail->SMTPAuth = true;                               // Enable SMTP authentication
                        $mail->Username = $smtp_username;                 // SMTP username
                        $mail->Password = $smtp_password;                           // SMTP password
                        $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                        $mail->Port = $port;                                    // TCP port to connect to
            
                        //Recipients
                        $mail->setFrom($smtp_username, $smtp_username);
                        $mail->addAddress($email);
                        // $mail->addReplyTo($email, $name);
            
                        //Content
                        $mail->isHTML(true);                                  // Set email format to HTML
                        $mail->Subject =  "REGISTRATION";
                        $mail->Body    = '<!DOCTYPE html>
                            <html lang="en">
                                <head>
                                <title></title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                                </head>
                                <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                    
                                        <img src="'.$domainURL.'img/company/fronix_logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                        <br><br>
                                        <b>Dear '.$name.' '.$lastname.',</b> <br><br>
                                        Your user registration application has been approved.
            
                                        <br><br>
                                        Username: <b>'.$username.'</b><br>
                                        Password: <b>F$b1l$b@123</b>
                                        <br><br>
                                        
                                        You can reset your password by clicking the link below:
                                        <br>
                                        <a href="'.$domainURL.'password-change.php?token='.$verify_token.'"> Reset your password </a>
                                        <br><br>
                                        Thank you for reaching us.
                                    
                                    </div>
            
                                    
                                
                                    
                                    <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
                
                                        FRONIX SDN BHD
                            
                                    
                                    </div>
                                
                                </body>
                            </html>';
          
                      $mail->send();
              
                    } catch (Exception $e) {
                        ?>
                        <?php echo $mail->ErrorInfo; ?>
                        <?php
                    }
            
                    $_SESSION['status'] = "Email sent Successfully !";
                    $_SESSION['status_code'] = "success";
                    header( "Location: admin.php" );
          
          
                }


                $_SESSION['status'] = "Admin created Successfully !";
				$_SESSION['status_code'] = "success";
				header("location: admin.php");
            }
        }
    }

    // Edit admin details
    if(isset($_POST['update_admin'])){
        $id = $_POST['user_id'];
        $name = $link -> real_escape_string($_POST['name']);
        $username = $_POST['username'];
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $tel = $_POST['tel'];
        $address = $link -> real_escape_string($_POST['address']);
        $email = $_POST['email'];
        $status = $_POST['status'];

        $query_run = mysqli_query($link, "UPDATE `user` SET `name` = '$name', `lastname` = '$lastname', `address` = '$address', `phone` = '$tel', `email` = '$email' WHERE `id` = '$id'") or die(mysqli_error());

        if($query_run){

            $checkusername = "SELECT * FROM user WHERE username='$username' LIMIT 1";
            $res_u = mysqli_query($link, $checkusername);

            if(mysqli_num_rows($res_u) > 0){
                $_SESSION['status'] = "All Data Saved Successfully!";
                $_SESSION['status_code'] = "success";
               header("location: admin.php");
                       
            }else{

                $upd_username = mysqli_query($link, "UPDATE `user` SET `username` = '$username' WHERE `id` = '$id'") or die(mysqli_error());

                $_SESSION['status'] = "Data Saved Successfully !";
                $_SESSION['status_code'] = "success";
                header("location: admin.php");

            }

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: admin.php");

        }

    }

    if(isset($_POST['update_admin_user'])){
        $user_id_r = $_POST['user_id_r'];
        $name = $link -> real_escape_string($_POST['name']);
        $username = $_POST['username'];
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $tel = $_POST['tel'];
        $address = $link -> real_escape_string($_POST['address']);
        $email = $_POST['email'];

        $status = $_POST['status'];

        $query_runf1 = mysqli_query($link, "UPDATE `form_1` SET `firstname_f1` = '$name', `lastname_f1` = '$lastname', `address_f1` = '$address', `hp_f1` = '$tel', `emailc_f1` = '$email' WHERE `user_id_f1` = '$user_id_r'") or die(mysqli_error());

        $query_run = mysqli_query($link, "UPDATE `user` SET `username` = '$username', `name` = '$name', `lastname` = '$lastname', `address` = '$address', `phone` = '$tel', `email` = '$email' WHERE `form_userid` = '$user_id_r'") or die(mysqli_error());

        if($query_run){
            $_SESSION['status'] = "Data Saved Successfully !";
            $_SESSION['status_code'] = "success";
            header("location: admin.php");
        }
    }

    // Delete admin
    if(isset($_POST['delete_btn_set_admin'])){

        $del_id = $_POST['delete_id_admin'];

        $sql = "DELETE FROM user WHERE id='$del_id' AND role='1'";
        
        $res=mysqli_query($link, $sql);
    }

    // Delete group
    if(isset($_POST['delete_btn_set'])){

        $del_id = $_POST['delete_id'];

        $sql = "
        DELETE FROM groups WHERE group_id='$del_id';
        DELETE FROM group_product WHERE groupid='$del_id';
        DELETE FROM user_group WHERE groupid='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
    }

    if(isset($_POST['delete_btn_set_p_group'])){
		
        $del_id = $_POST['delete_id_p'];
        
        $sql = "DELETE FROM group_product WHERE product='$del_id'";
        $res=mysqli_query($link, $sql);
    }
	
    if(isset($_POST['delete_btn_set_p'])){
        $del_id = $_POST['delete_id_p'];
        $del_id1= $_POST['delete_id_u'];
        $sql = "
		DELETE FROM user_product WHERE product_id='$del_id' AND userid='$del_id1';
		DELETE FROM user_group WHERE product='$del_id' AND groupid='0' AND userid='$del_id1';";  
		
        $res=mysqli_multi_query($link, $sql);
    }
	
	
	if(isset($_POST['delete_btn_set_user_group'])){


        $del_id = $_POST['delete_id_user_group'];

        $sql = "DELETE FROM user_group WHERE groupid='$del_id' AND up_id1='0'";
        
        $res=mysqli_query($link, $sql);
    }

    if(isset($_POST['delete_btn_set_p_img'])){

        $del_id = $_POST['delete_id_p_img'];

        $sql = "
        DELETE FROM product WHERE p_id='$del_id';
        DELETE FROM user_group WHERE product='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
    }

    if(isset($_POST['delete_btn_set_user'])){

        $del_id = $_POST['delete_id_user'];

        $sql = "
        DELETE FROM register WHERE user_id ='$del_id';
        DELETE FROM form_1 WHERE user_id_f1 ='$del_id';
        DELETE FROM form_ptb WHERE form_ptb_userid ='$del_id';
        DELETE FROM form_2 WHERE user_id_f2 ='$del_id';
        DELETE FROM notification WHERE user_id_form ='$del_id';
        DELETE FROM form_2_asset WHERE user_id_f2a ='$del_id';
        DELETE FROM education_certificate WHERE user_id_c='$del_id';
        DELETE FROM form_return_asset WHERE form_return_asset_userid='$del_id';
        DELETE FROM form_return_asset_user WHERE fr_asset_return_userid='$del_id';
        DELETE FROM form_3 WHERE user_id_f3 ='$del_id';
        DELETE FROM signature WHERE user_id_s ='$del_id';
        DELETE FROM resignation_letter WHERE useridform_rl ='$del_id';
        DELETE FROM form_submit WHERE user_id_f4 ='$del_id';
        DELETE FROM user WHERE form_userid='$del_id';
        DELETE FROM user_product WHERE form_id_p='$del_id';
        DELETE FROM user_group WHERE form_id_gp='$del_id';";
        
        $res=mysqli_multi_query($link, $sql);
    }

    // Delete signature
    if(isset($_POST['delete_btn_set_signature'])){


        $del_id = $_POST['delete_id_user'];

        $sql = "
        DELETE FROM signature WHERE id_s='$del_id'";
        
        $res=mysqli_query($link, $sql);
    }

    // Add application
    if (isset($_POST['upload-img-product'])) {
        
        $target_dir = "img/";
		$pname = $link -> real_escape_string($_POST['pname']);
        $link11 = $link -> real_escape_string($_POST['link']);
        $category = $_POST['category'];
		$desc = $link -> real_escape_string($_POST['desc']);
        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        // $folder = $domainURL . "img/". $filename;
		$folder = $target_dir.$filename;

        // get the image extension
        $extension = substr($filename,strlen($filename)-4,strlen($filename));
        
        // allowed extensions
        $allowed_extensions = array(".jpg","jpeg",".png");
        
        // Validation for allowed extensions .in_array() function searches an array for a specific value.
        if(!in_array($extension,$allowed_extensions))
        {
            $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png format allowed !!";
            $_SESSION['status_code'] = "error";
            header("location: list-product.php");
        }else if(($_FILES["imgupload"]["size"] > 2000000)) {
            $_SESSION['status'] = "Image size exceeds 2MB !";
            $_SESSION['status_code'] = "error";
            header("location: list-product.php");
        }else{
            // Get all the submitted data from the form
            $sql = "INSERT INTO product (p_name, p_img, link, category_id, description) VALUES ('$pname', '$filename', '$link11', '$category', '$desc')";
            
            // Execute query
            mysqli_query($link, $sql);
            
            // Now let's move the uploaded image into the folder: image
            if (move_uploaded_file($tempname, $folder)) {
                $_SESSION['status'] = "Data Saved Successfully !";
                $_SESSION['status_code'] = "success";
                header("location: list-product.php");
            } else {
                $_SESSION['status'] = "Image already exits!";
                $_SESSION['status_code'] = "error";
                header("location: list-product.php");
            }
        }
    }

    // Edit product 
    if(isset($_POST['update_product_list'])){
        $p_id = $_POST['p_id'];
        $pname = $link -> real_escape_string($_POST['pname']);
        $link11 = $link -> real_escape_string($_POST['link']);
        $category_id = $_POST['category_id'];
        $desc = $link -> real_escape_string($_POST['desc']);

        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        $folder = "img/" . $filename;

        // get the image extension
        $extension = substr($filename,strlen($filename)-4,strlen($filename));
        
        // allowed extensions
        $allowed_extensions = array(".jpg","jpeg",".png");

		if($filename){
            // Validation for allowed extensions .in_array() function searches an array for a specific value.
            if(!in_array($extension,$allowed_extensions))
            {
                $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png format allowed !!";
                $_SESSION['status_code'] = "error";
                header("location: list-product.php");
            }else if(($_FILES["imgupload"]["size"] > 2000000)) {
                $_SESSION['status'] = "Image size exceeds 2MB !";
                $_SESSION['status_code'] = "error";
                header("location: list-product.php");
            }else{
                // Get all the submitted data from the form
			    $query_run = mysqli_query($link, "UPDATE `product` SET `p_name` = '$pname', `p_img` = '$filename', `link` = '$link11', `category_id` = '$category_id', `description` = '$desc' WHERE `p_id` = '$p_id'") or die(mysqli_error());
			
                // Now let's move the uploaded image into the folder: image
                if (move_uploaded_file($tempname, $folder)) {
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: list-product.php");
                } else {
                    $_SESSION['status'] = "Data Failed!";
                    $_SESSION['status_code'] = "error";
                    header("location: list-product.php");
                }
            }
			
		}else{
            
            // Get all the submitted data from the form
            $query_run = mysqli_query($link, "UPDATE `product` SET `p_name` = '$pname', `link` = '$link11', `category_id` = '$category_id', `description` = '$desc' WHERE `p_id` = '$p_id'") or die(mysqli_error());

            if($query_run){

                $_SESSION['status'] = "Data Saved Successfully !";
                $_SESSION['status_code'] = "success";
                header("location: list-product.php");

            }else{
                $_SESSION['status'] = "Data Failed!";
                $_SESSION['status_code'] = "error";
                header("location: list-product.php");
            }

        }

    }
	
    // Add new category
	if (isset($_POST['add-category'])) {

		$c_name = $link -> real_escape_string($_POST['c_name']);
       
        // Get all the submitted data from the form
        $sql1 = "INSERT INTO category (c_name) VALUES ('$c_name')";
        
        if(mysqli_query($link, $sql1)){

            $_SESSION['status'] = "Data Saved Successfully !";
            $_SESSION['status_code'] = "success";
            header("location: category.php");

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: category.php");
        }

    }

	// Edit category
    if(isset($_POST['update_category'])){
        $c_id = $_POST['c_id'];
        $c_name = $link -> real_escape_string($_POST['c_name']);

        // Get all the submitted data from the form
        $query_run = mysqli_query($link, "UPDATE `category` SET `c_name` = '$c_name' WHERE `c_id` = '$c_id'") or die(mysqli_error());

        if($query_run){

            $_SESSION['status'] = "Data Saved Successfully !";
            $_SESSION['status_code'] = "success";
            header("location: category.php");

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: category.php");
        }
    }
	
	// Delete category
    if(isset($_POST['delete_btn_set_c'])){
        $del_id = $_POST['delete_id_c'];

        $sql = "DELETE FROM category WHERE c_id='$del_id'";
        $res=mysqli_query($link, $sql);

        if($res){
            // Get all the submitted data from the form
            $query_run = mysqli_query($link, "UPDATE `product` SET `category_id` = '1' WHERE `category_id` = '$del_id'") or die(mysqli_error());
        }
    }

    // Delete document
    if(isset($_POST['delete_btn_set_u'])){

        $del_id = $_POST['delete_id_u'];

        $sql = "DELETE FROM employee_handbook WHERE eh_id='$del_id'";
        $res=mysqli_query($link, $sql);
    }

    if(isset($_POST['delete_btn_set_email_signature'])){
        $del_id = $_POST['delete_id_email_signature'];

        $sql = "DELETE FROM email_signature WHERE es_id='$del_id'";
        $res=mysqli_query($link, $sql);

    }

    // Delete asset return form
    if(isset($_POST['delete_btn_set_fr'])){

        $del_id = $_POST['delete_id_fr'];

        $sql = "DELETE FROM form_return_asset_user WHERE fr_return_asset_id_u='$del_id'";

        $res=mysqli_query($link, $sql);
        unset($_POST["delete_btn_set_fr"]);
    }

    if(isset($_POST['submit_return_form_2'])){

        $user = $_POST['fr_asset_return_userid'];
        $asset_return_name_u  = $_POST['asset_return_name_u'];
        $asset_tag_u  = $_POST['asset_tag_u'];
        $asset_desc_u  = $link -> real_escape_string($_POST['asset_desc_u']);

        if(!empty($asset_return_name_u)){
            $insert = "INSERT into form_return_asset_user(fr_asset_return_userid, asset_return_name_u,asset_tag_u,asset_desc_u) values('$user', '$asset_return_name_u','$asset_tag_u','$asset_desc_u')";
            if(mysqli_query($link, $insert)){
                $_SESSION['status'] = "Data Saved Successfully !";
                $_SESSION['status_code'] = "success";
            
                echo "<script>window.location.replace('asset_return_form.php?user={$user}');
                </script>";

            }
            else{
                echo 'Error: '.mysqli_error($link);
            }
        }else{
            $_SESSION['status'] = "Select asset to return !";
            $_SESSION['status_code'] = "error";
            
            echo "<script>window.location.replace('asset_return_form.php?user={$user}');
            </script>";
        }
    }

	// Upload favicon image
    // if (isset($_POST['upload-img-favicon'])) {
    //     $target_dir = "img/favicon/";
    //     $filename = $_FILES["uploadfile"]["name"];
    //     $tempname = $_FILES["uploadfile"]["tmp_name"];
	// 	$folder = $target_dir.$filename;

    //     // get the image extension
    //     $extension = substr($filename,strlen($filename)-4,strlen($filename));
        
    //     // allowed extensions
    //     $allowed_extensions = array(".jpg","jpeg",".png");
         
    //     // Validation for allowed extensions .in_array() function searches an array for a specific value.
    //     if(!in_array($extension,$allowed_extensions))
    //     {
    //         $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png format allowed !!";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else if(($_FILES["imgupload"]["size"] > 2000000)) {
    //         $_SESSION['status'] = "Image size exceeds 2MB !";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else{
    //         // Get all the submitted data from the form
    //         $sql = "INSERT INTO favicon (f_img) VALUES ('$filename')";
            
    //         // Execute query
    //         mysqli_query($link, $sql);
            
    //         // Now let's move the uploaded image into the folder: image
    //         if (move_uploaded_file($tempname, $folder)) {
    //             $_SESSION['status'] = "Data Saved Successfully !";
    //             $_SESSION['status_code'] = "success";
    //             header("location: theme.php");
    //         } else {
    //             $_SESSION['status'] = "Data Failed!";
    //             $_SESSION['status_code'] = "error";
    //             header("location: theme.php");
    //         }

    //     }

    // }
	
	// Upload dashboard image
    // if (isset($_POST['upload-img-dashboard'])) {
        
    //     $target_dir = "img/logo/";
    //     $filename = $_FILES["uploadfile"]["name"];
    //     $tempname = $_FILES["uploadfile"]["tmp_name"];
	// 	$folder = $target_dir.$filename;

    //     // get the image extension
    //     $extension = substr($filename,strlen($filename)-4,strlen($filename));
        
    //     // allowed extensions
    //     $allowed_extensions = array(".jpg","jpeg",".png");
         
    //     // Validation for allowed extensions .in_array() function searches an array for a specific value.
    //     if(!in_array($extension,$allowed_extensions))
    //     {
    //         $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png format allowed !!";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else if(($_FILES["imgupload"]["size"] > 2000000)) {
         
    //         $_SESSION['status'] = "Image size exceeds 2MB !";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else{
        
    //         // Get all the submitted data from the form
    //         $sql = "INSERT INTO dashboard (d_img) VALUES ('$filename')";
            
    //         // Execute query
    //         mysqli_query($link, $sql);
            
    //         // Now let's move the uploaded image into the folder: image
    //         if (move_uploaded_file($tempname, $folder)) {
    //             $_SESSION['status'] = "Data Saved Successfully !";
    //             $_SESSION['status_code'] = "success";
    //             header("location: theme.php");
    //         } else {
    //             $_SESSION['status'] = "Data Failed!";
    //             $_SESSION['status_code'] = "error";
    //             header("location: theme.php");
    //         }
    //     }

    // }

    // Upload logo image
    // if (isset($_POST['upload-img-logo'])) {
        
    //     $target_dir = "img/logo/";
    //     $filename = $_FILES["uploadfile"]["name"];
    //     $tempname = $_FILES["uploadfile"]["tmp_name"];
	// 	$folder = $target_dir.$filename;

    //     // get the image extension
    //     $extension = substr($filename,strlen($filename)-4,strlen($filename));

    //     // allowed extensions
    //     $allowed_extensions = array(".jpg","jpeg",".png");
        
    //     // Validation for allowed extensions .in_array() function searches an array for a specific value.
    //     if(!in_array($extension,$allowed_extensions))
    //     {
    //         $_SESSION['status'] = "Invalid format. Only jpg / jpeg/ png format allowed !!";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else if(($_FILES["imgupload"]["size"] > 2000000)) {
    //         $_SESSION['status'] = "Image size exceeds 2MB !";
    //         $_SESSION['status_code'] = "error";
    //         header("location: theme.php");
    //     }else{
         
    //         // Get all the submitted data from the form
    //         $sql = "INSERT INTO logo (logo_img) VALUES ('$filename')";
            
    //         // Execute query
    //         mysqli_query($link, $sql);
            
    //         // Now let's move the uploaded image into the folder: image
    //         if (move_uploaded_file($tempname, $folder)) {
    //             $_SESSION['status'] = "Data Saved Successfully !";
    //             $_SESSION['status_code'] = "success";
    //             header("location: theme.php");
    //         } else {
    //             $_SESSION['status'] = "Data Failed!";
    //             $_SESSION['status_code'] = "error";
    //             header("location: theme.php");
    //         }
    //     }

    // }

    // copy selected row
    if(isset($_POST["copy_application"])){
        $copy_application = $_POST['copy_application'];             // p_id
        
        $select = "INSERT INTO copy_product (p_name_c, p_img_c, link_c, category_id_c, description_c)
        SELECT p_name, p_img, link, category_id, description FROM product  
        WHERE p_id = '$copy_application';  ";

        $query_run = mysqli_query($link, $select);

        if($query_run){

            $iddd = mysqli_insert_id($link);
    
            $select_copy_product = "SELECT p_name_c, p_img_c, link_c, category_id_c, description_c FROM copy_product WHERE id_cp = '$iddd'";
            $query_select_copy_product = mysqli_query($link, $select_copy_product);
    
            while($row = mysqli_fetch_array($query_select_copy_product)){

                $p_name_c = $row['p_name_c'];
                $p_img_c = $row['p_img_c'];
                $link_c = $link -> real_escape_string($row['link_c']);
                $category_id_c = $row['category_id_c'];
                $description_c = $link -> real_escape_string($row['description_c']);

                $insert_product = "INSERT INTO product (p_name, p_img, link, category_id, description) VALUES ('$p_name_c', '$p_img_c', '$link_c', '$category_id_c', '$description_c')";
                $query_run_p = mysqli_query($link, $insert_product);

                if($query_run_p){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: list-product.php");
        
                }else{
                    $_SESSION['status'] = "Data Failed!";
                    $_SESSION['status_code'] = "error";
                    header("location: list-product.php");
        
                }
            }
            
        }
    }

    // Change status/approved
    if(isset($_POST['update_status_comment'])){

        $id = $_POST['id'];
        $email = $_POST['email'];
        $c_username = $_POST['c_username'];
        $c_status = $_POST['c_status'];
        $name = $link -> real_escape_string($_POST['name']);
        $lastname = $link -> real_escape_string($_POST['lastname']);
        $c_comment = $link -> real_escape_string($_POST['c_comment']);
        $date_approved = $_POST['date_approved'];
        $verify_token = $_POST['verify_token'];

        $update_username = mysqli_query($link, "UPDATE `user` SET `username` = '$c_username' WHERE `id` = '$id'") or die(mysqli_error());

        if($update_username){

            if($c_status == "Approval"){

                try {
                    //Server settings
                    $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                    $mail->isSMTP();                                      // Set mailer to use SMTP
                    $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                    $mail->SMTPAuth = true;                               // Enable SMTP authentication
                    $mail->Username = $smtp_username;                 // SMTP username
                    $mail->Password = $smtp_password;                           // SMTP password
                    $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                    $mail->Port = $port;                                           // TCP port to connect to
        
                    //Recipients
                    $mail->setFrom($smtp_username,$smtp_username);
                    $mail->addAddress($email);
                    // $mail->addReplyTo($email, $name);
        
                    //Content
                    $mail->isHTML(true);                                  // Set email format to HTML
                    $mail->Subject =  "APPROVE";
                    $mail->Body    = '<!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <title></title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            </head>
                            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                
                                    <img src="https://portal.intralogyc.com/img/intra-logyc-logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                

                                    <b>Dear '.$name.' '.$lastname.',</b> <br>
                                    Your user registration portal has been approved.
        
                                    <br><br>
                                    Username: <b>'.$c_username.'</b><br>
                                    
                                    <br>
                                    
                                    You can reset your password by clicking the link below:
                                    <br>
                                    <a href="https://portal.intralogyc.com/change-password.php?token='.$verify_token.'&email='.$email.'&username='.$c_username.'"> Reset your password </a>
                                    <br><br>
                                    Thank You for reaching us.
                                
                                </div>

                                
                            
                                
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                                    INTRA LOGYC | SINGLE SIGN ON
                        
                                
                                </div>
                            
                            </body>
                        </html>';
        
                    $mail->send();
            
                } catch (Exception $e) {
                ?>
                    <?php echo $mail->ErrorInfo; ?>
                    <?php
                }

                $query_update_app = mysqli_query($link, "UPDATE user u JOIN comment c ON (u.id=c.uc_id) SET u.status = '1', u.date_approved = '$date_approved', c.c_comment = '$c_comment', c.c_status = '$c_status' WHERE u.id = '$id'") or die(mysqli_error());

                if($query_update_app){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: user.php");
                }

            }else if($c_status == "Rejected"){

                try {
                    //Server settings
                    $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                    $mail->isSMTP();                                      // Set mailer to use SMTP
                    $mail->Host = $smtp_server;  // Specify main and backup SMTP servers
                    $mail->SMTPAuth = true;                               // Enable SMTP authentication
                    $mail->Username = $smtp_username;                 // SMTP username
                    $mail->Password = $smtp_password;                           // SMTP password
                    $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                    $mail->Port = $port;                                           // TCP port to connect to
        
                    //Recipients
                    $mail->setFrom($smtp_username,$smtp_username);
                    $mail->addAddress($email);
                    // $mail->addReplyTo($email, $name);
        
                    //Content
                    $mail->isHTML(true);                                  // Set email format to HTML
                    $mail->Subject =  "REJECTED";
                    $mail->Body    = '<!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <title></title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            </head>
                            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                            
                                <img src="https://portal.intralogyc.com/img/intra-logyc-logo.png" style="width:100px;height:100px;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
                                <br>
                                <b>Dear '.$name.' '.$lastname.',</b> <br>
                                Sorry, Your request for the User Registration Portal has been rejected.

                                <br><br>
                                Reason: '.$c_comment.'
                                <br><br>
                                Thank You for reaching us.

                            
                                </div>
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:5px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                                INTRA LOGYC | SINGLE SIGN ON
                        
                                
                                </div>
                            
                            </body>
                        </html>';
        
                    $mail->send();
            
                } catch (Exception $e) {
                ?>
                    <?php echo $mail->ErrorInfo; ?>
                    <?php
                }

                $query_update_rej = mysqli_query($link, "UPDATE user u JOIN comment c ON (u.id=c.uc_id) SET u.status = 'Rejected', c.c_comment = '$c_comment', c.c_status = '$c_status' WHERE u.id = '$id'") or die(mysqli_error());

                if($query_update_rej){
                    $_SESSION['status'] = "Data Saved Successfully !";
                    $_SESSION['status_code'] = "success";
                    header("location: awaiting-approval.php");
                }

            }else{
                $_SESSION['status'] = "Account already approved !";
                $_SESSION['status_code'] = "error";
                header("location: awaiting-approval.php");
            }

        }else{
            $_SESSION['status'] = "Data Failed!";
            $_SESSION['status_code'] = "error";
            header("location: awaiting-approval.php");
        }

    }

    // Delete certificate
    if(isset($_POST['delete_btn_set_certificate'])){

        $del_id = $_POST['delete_id_ct'];

        $sql = "DELETE FROM education_certificate WHERE ec_id='$del_id'";

        $res=mysqli_query($link, $sql); 
    }

    // Delete group of user
    if(isset($_POST['delete_btn_set_gu']))
    {
        $del_id = $_POST['delete_id_gu'];
        $del_id1 = $_POST['delete_id_u'];
        $sql = "DELETE FROM user_group WHERE groupid='$del_id' AND userid='$del_id1'";  
        
        $res=mysqli_query($link, $sql);
    }


    // Checking validation username
    if(isset($_POST['check_submit_btn'])){
        $username_id = $_POST['username_id'];

        $email_query = "SELECT * FROM user WHERE username='$username_id'";
        $email_query_run = mysqli_query($link, $email_query);
        if(mysqli_num_rows($email_query_run) > 0){
            
            echo "Username Aready Exits. Please try another !";
        }
    }


    // Checking validation email
    if(isset($_POST['check_submit_btn_email'])){
        $email_id = $_POST['email_id'];

        $email_query = "SELECT * FROM user WHERE email='$email_id'";
        $email_query_run = mysqli_query($link, $email_query);
        if(mysqli_num_rows($email_query_run) > 0){
            
        echo "Email Aready Exits. Please try another !";
        }
    }

    // Checking validation staffid
    if(isset($_POST['check_submit_btn_staffid'])){
        $staffid = $_POST['staffid'];

        $email_query = "SELECT * FROM form_1 WHERE staffid_f1='$staffid'";
        $email_query_run = mysqli_query($link, $email_query);
        if(mysqli_num_rows($email_query_run) > 0){
            
            echo "Staff ID Aready Exits. Please try another !";
        }
    }

    if(isset($_POST['update_emp_details'])){

        $user = $_POST['user'];
        $staffid_f1 = $_POST['staffid_f1'];
        $firstname_f1 = $link -> real_escape_string($_POST['firstname_f1']);
        $lastname_f1 = $link -> real_escape_string($_POST['lastname_f1']);
        $designation_f2 = $link -> real_escape_string($_POST['designation_f2']);
        $hp_f1 = $_POST['hp_f1'];
        $emailc_f1 = $_POST['emailc_f1'];
        $start_date_work = $_POST['start_date_work'];
        $end_date_work = $_POST['end_date_work'];

        $user_status = $_POST['user_status'];

        $query_runu = mysqli_query($link, "UPDATE `user` SET `name` = '$firstname_f1', `lastname` = '$lastname_f1', `phone` = '$hp_f1', `email` = '$emailc_f1', `start_date_work` = '$start_date_work', `end_date_work` = '$end_date_work' WHERE `form_userid` = '$user'") or die(mysqli_error());

        $query_runf1 = mysqli_query($link, "UPDATE `form_1` SET `staffid_f1` = '$staffid_f1', `firstname_f1` = '$firstname_f1', `lastname_f1` = '$lastname_f1', `hp_f1` = '$hp_f1', `emailc_f1` = '$emailc_f1' WHERE `user_id_f1` = '$user'") or die(mysqli_error());

        $query_runf2 = mysqli_query($link, "UPDATE `form_2` SET `designation_f2` = '$designation_f2' WHERE `user_id_f2` = '$user'") or die(mysqli_error());


        if($user_status == "Active"){
            $query_run = mysqli_query($link, "UPDATE `user` SET `status` = '1', `user_status` = '$user_status', end_date_work = NULL WHERE `form_userid` = '$user'") or die(mysqli_error()); 
            $_SESSION['status'] = "Successfully update details!";
            $_SESSION['status_code'] = "success";
            echo "<script>window.location.href='employee-detail.php?user={$user}'</script>";
        }else{
    
            $query_run = mysqli_query($link, "UPDATE `user` SET `status` = '0', `user_status` = '$user_status' WHERE `form_userid` = '$user'") or die(mysqli_error());
            $_SESSION['status'] = "Successfully update details!";
            $_SESSION['status_code'] = "success";
            echo "<script>window.location.href='employee-detail.php?user={$user}'</script>";
        }

    
        
    
    }

    // Toggle switch form
    if(isset($_POST['btn_set_toggle_f1'])){

        $user_id_f1 = $_POST['user_id_f1'];

        $sql = "SELECT * FROM form_1 WHERE user_id_f1='$user_id_f1'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $permission_f1 = $data['permission_f1'];

        if($permission_f1 == '1'){
            $permission_f1 = '0';
        }else{
            $permission_f1 = '1';
        }

        $update = "UPDATE form_1 SET permission_f1 = '$permission_f1' WHERE user_id_f1 = '$user_id_f1'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $permission_f1;
        }
    }

    if(isset($_POST['btn_set_toggle_fptb'])){

        $form_ptb_userid = $_POST['form_ptb_userid'];

        $sql = "SELECT * FROM form_ptb WHERE form_ptb_userid='$form_ptb_userid'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $ptbform_permission = $data['ptbform_permission'];

        if($ptbform_permission == '1'){
            $ptbform_permission = '0';
        }else{
            $ptbform_permission = '1';
        }

        $update = "UPDATE form_ptb SET ptbform_permission = '$ptbform_permission' WHERE form_ptb_userid = '$form_ptb_userid'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $ptbform_permission;
        }
    }

    if(isset($_POST['btn_set_toggle_f2'])){

        $user_id_f2 = $_POST['user_id_f2'];

        $sql = "SELECT * FROM form_2 WHERE user_id_f2='$user_id_f2'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $permission_f2 = $data['permission_f2'];

        if($permission_f2 == '1'){
            $permission_f2 = '0';
        }else{
            $permission_f2 = '1';
        }

        $update = "UPDATE form_2 SET permission_f2 = '$permission_f2' WHERE user_id_f2 = '$user_id_f2'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $permission_f2;
        }
    }


    if(isset($_POST['btn_set_toggle_f3'])){

        $user_id_f3 = $_POST['user_id_f3'];

        $sql = "SELECT * FROM form_3 WHERE user_id_f3='$user_id_f3'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $permission_f3 = $data['permission_f3'];

        if($permission_f3 == '1'){
            $permission_f3 = '0';
        }else{
            $permission_f3 = '1';
        }

        $update = "UPDATE form_3 SET permission_f3 = '$permission_f3' WHERE user_id_f3 = '$user_id_f3'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $permission_f3;
        }
    }

    if(isset($_POST['btn_set_toggle_freturn'])){

        $form_return_asset_userid = $_POST['form_return_asset_userid'];

        $sql = "SELECT * FROM form_return_asset WHERE form_return_asset_userid='$form_return_asset_userid'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $permission_return_asset = $data['permission_return_asset'];

        if($permission_return_asset == '1'){
            $permission_return_asset = '0';
        }else{
            $permission_return_asset = '1';
        }

        $update = "UPDATE form_return_asset SET permission_return_asset = '$permission_return_asset' WHERE form_return_asset_userid = '$form_return_asset_userid'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $permission_return_asset;
        }
    }

    if(isset($_POST['btn_set_toggle_rl'])){

        $useridform_rl = $_POST['useridform_rl'];

        $sql = "SELECT * FROM resignation_letter WHERE useridform_rl='$useridform_rl'";
        $result = mysqli_query($link, $sql);
        $data = mysqli_fetch_assoc($result);
        $permission_resign = $data['permission_resign'];

        if($permission_resign == '1'){
            $permission_resign = '0';
        }else{
            $permission_resign = '1';
        }

        $update = "UPDATE resignation_letter SET permission_resign = '$permission_resign' WHERE useridform_rl = '$useridform_rl'";
        $result1 = mysqli_query($link, $update);

        if($result1){
            echo $permission_resign;
        }
    }

?>