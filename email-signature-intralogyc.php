<?php
    // Including the header, sidebar, and define files
    include('header.php');
    include('sidebar.php');
    include 'define.php';

    // Check if the user is logged in, if not then redirect him to login page
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
      header("location: login.php");
      exit;
    }

    // Retrieve the 'user' parameter from the GET request
    $user = $_GET['user'];

    // Upload emai signature
    if(isset($_POST['upload-email-signature'])){
      // Count total files
      $totalfiles = count($_FILES['file']['name']);

      $filename = $_FILES['file']['name'][$i];

      // the physical file on a temporary uploads directory on the server
      $file = $_FILES['file']['tmp_name'];
      $size = $_FILES['file']['size'];
  
      // get the file extension
      $extension = pathinfo($filename, PATHINFO_EXTENSION);
  
      // allowed extensions
      $allowed_extensions = array(".pdf",".docx");

        // Looping over all files
        for($i=0;$i<$totalfiles;$i++){
            $filename = $_FILES['file']['name'][$i];
    
            ## Location
            $location = "email_signature/".$filename;
            $extension = pathinfo($location,PATHINFO_EXTENSION);
            $extension = strtolower($extension);

            ## File upload allowed extensions
            $valid_extensions = array("pdf","docx");

            $response = 0;

            ## Check file extension
            if(in_array(strtolower($extension), $valid_extensions)) {
            
                // Upload files and store in database
                if(move_uploaded_file($_FILES["file"]["tmp_name"][$i],$location))
                {
                    // Image db insert sql
                    $insert = "INSERT into email_signature(es_name, es_dateupload, signature_company) values('$filename',now(), '2')";
                    if(mysqli_query($link, $insert)){
                    $_SESSION['status'] = "File Upload successfully !";
                    $_SESSION['status_code'] = "success";
                    }
                    else{
                        echo 'Error: '.mysqli_error($link);
                    }
        
                    
                }else{
        
                $_SESSION['status'] = "Please upload your file !";
                $_SESSION['status_code'] = "error";
        
                } 

            }else{
                $_SESSION['status'] = "Invalid format. Only pdf/docx format allowed !";
                $_SESSION['status_code'] = "error";

            }
        } 
    
    
    }


?>
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Email Signature</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Email Signature</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <?php
        // Check if the user role is "2"
        if($role == "2"){
            ?>
                <!-- Display a section if the user role is "2" -->
                <section>
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">List of Signature</span></h5>

                                <!-- Display a table for signature list -->
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Fetch signatures from the database
                                        $ctg = mysqli_query($link, "SELECT * FROM email_signature WHERE signature_company='2'");
                                        $count = 0;

                                        // Check if there are records in the result set
                                        if(mysqli_num_rows($ctg) > 0){
                                            while($row = mysqli_fetch_array($ctg)){
                                            $count++;
                                        ?>

                                        <!-- Display each row of the table -->
                                        <tr id="<?php echo $row['es_id'] ?>">
                                            <th scope="row"><?php echo $count; ?></th>
                                            <td>
                                                <!-- Create a link to download the signature file -->
                                                <a href="email_signature/<?php echo $row['es_name']; ?>" download>
                                                    <?php echo $row['es_name']; ?>
                                                </a>
                                            </td>
                                        </tr>
                                        
                                        <?php
                                            }
                                        }else{
                                            // Display a message if there are no results
                                            echo "0 results";
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            <?php
        }
    ?>
   

    <?php
        // Check if the user role is "1"
        if($role == "1"){
            ?>
                <!-- Display a section if the user role is "1" -->
                <section>
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">List of Signature</span></h5>

                                <!-- Display a table for signature list -->
                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            // Fetch email signatures from the database
                                            $ctg = mysqli_query($link, "SELECT * FROM email_signature WHERE signature_company='2'");
                                            $count = 0;

                                            // Check if there are records in the result set
                                            if(mysqli_num_rows($ctg) > 0){
                                                while($row = mysqli_fetch_array($ctg)){
                                                $count++;
                                                
                                            
                                        ?>
                                            <!-- Display each row of the table -->
                                            <tr id="<?php echo $row['es_id'] ?>">
                                                <th scope="row"><?php echo $count; ?></th>
                                            
                                                <td>
                                                    <!-- Create a link to download the signature file -->
                                                    <a href="email_signature/<?php echo $row['es_name']; ?>" download>
                                                        <?php echo $row['es_name']; ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <!-- Hidden input field to store the ID for deletion -->
                                                    <input type="hidden" class="delete_id_value_email_signature" value="<?php echo $row['es_id']; ?>">

                                                    <!-- Button for triggering the deleteemailsignature function with the corresponding ID -->
                                                    <a href="javascript:void(0)" onClick="deleteemailsignature(<?php echo $row['es_id']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_c_img"><i class="bi bi-trash"></i></a>

                                                </td>
                                            </tr>
                                        
                                        <?php
                                            }
                                        }else{
                                            // Display a message if there are no results
                                            echo "0 results";
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Signature upload section -->
                <section id="document">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <br>
                                <!-- Section title for uploading email signatures -->
                                <h5>Upload Email Signature <span class="required">*</span></h5>

                                <!-- Display status message, e.g., success or error -->
                                <?php echo $msg; ?>

                                <!-- Form for uploading email signatures -->
                                <form method="post" action="" enctype="multipart/form-data">
                                    <!-- File input for selecting one or more files -->
                                    <div class="row mb-3">
                                        <div class="col-sm-12">
                                            <input type="file" class="form-control" id="file" name="file[]" multiple required>
                                        </div>
                                    </div>

                                    <!-- Button to submit the form and upload email signatures -->
                                    <div class="row mb-3">
                                        <label class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary" name="upload-email-signature">Save Change</button>
                                        </div>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </section>

            <?php
        }
    ?>
   
   

  </main><!-- End #main -->

<?php
    // Including the footer to display footer content
    include('footer.php');
?>