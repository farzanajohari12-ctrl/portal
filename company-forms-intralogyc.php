<?php
  // Including the header, sidebar, and database connection files
  include('header.php');
  include('sidebar.php');
  include 'define.php';

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  // Get the 'user' parameter from the URL and assign it to the $user variable
  $user = $_GET['user'];

  // Check if the form for uploading employee handbooks is submitted
  if(isset($_POST['upload-employee-handbook'])){
  
    // Count total files
    $totalfiles = count($_FILES['file']['name']);
    // $path = "certificate_upload/";
    $filename = $_FILES['file']['name'][$i];
    // the physical file on a temporary uploads directory on the server
    $file = $_FILES['file']['tmp_name'];
    $size = $_FILES['file']['size'];

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);

    // allowed extensions
    $allowed_extensions = array(".pdf",".docx", ".xlsx", ".xls");

    // Looping over all files
    for($i=0;$i<$totalfiles;$i++){
      $filename = $_FILES['file']['name'][$i];

      ## Location
      $location = "employee_handbook/".$filename;
      $extension = pathinfo($location,PATHINFO_EXTENSION);
      $extension = strtolower($extension);

      ## File upload allowed extensions
      $valid_extensions = array("pdf","docx", "xlsx", "xls");

      $response = 0;

      ## Check file extension
      if(in_array(strtolower($extension), $valid_extensions)) {
      
        // Upload files and store in database
        if(move_uploaded_file($_FILES["file"]["tmp_name"][$i],$location))
        {
          // Image db insert sql
          $insert = "INSERT into employee_handbook(eh_name, eh_dateupload, handbook_company) values('$filename',now(), '2')";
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
        $_SESSION['status'] = "Invalid format. Only pdf/docx/xlsx/xls format allowed !";
        $_SESSION['status_code'] = "error";
      }
    } 
  
  
  }


?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Company Forms</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Company Forms</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <?php
      if($role == "1"){
    ?>
      <section>
        <div class="col-12">
          <div class="card recent-sales overflow-auto">
            <div class="card-body">
              <h5 class="card-title">List of Company Forms</span></h5>

              <div style="text-align: right;">
                <!-- Button to trigger form upload modal with a Bootstrap icon -->
                <a href="#document" type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Upload</a>

              </div>

              <!-- Table to display company forms -->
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
                    // Query to select company forms from the database for company with ID '2'
                    $ctg = mysqli_query($link, "SELECT * FROM employee_handbook WHERE handbook_company='2'");
                    $count = 0;

                    // Check if there are rows in the result set
                    if(mysqli_num_rows($ctg) > 0){
                      while($row = mysqli_fetch_array($ctg)){
                        $count++;
                        
                      
                  ?>
                  <!-- Displaying each row in the table with form details -->
                  <tr id="<?php echo $row['eh_id'] ?>">
                    <th scope="row"><?php echo $count; ?></th>
                    
                    <!-- Link to the document page with the form's ID as a parameter -->
                    <td><a href="document-intralogyc.php?id=<?php echo $row['eh_id']; ?>"><?php echo $row['eh_name'] ?></a></td>
                    
                    <td>
                      
                      <!-- Hidden input for the form's ID and a button to trigger the delete function -->
                      <input type="hidden" class="delete_id_value_c_img" value="<?php echo $row['eh_id']; ?>">
                      <a href="javascript:void(0)" onClick="deletedocument(<?php echo $row['eh_id']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_c_img"><i class="bi bi-trash"></i></a>

                    </td>
                  </tr>
                  
                  <?php
                      }
                    }else{
                      echo "0 results";
                    }
                  ?>
                  
                </tbody>

                
              </table>
            </div>
          </div>
        </div>
      </section>

      <section id="document">
        
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <br>
              <h5>Upload Company Form <span class="required">*</span></h5>

              <!-- Display any messages, such as success or error messages -->
              <?php echo $msg; ?>

              <!-- General Form Elements -->
              <form method="post" action="" enctype="multipart/form-data">
              
                <div class="row mb-3">
                  
                  <div class="col-sm-12">
                    <!-- File input field for uploading forms, allowing multiple files -->
                    <input type="file" class="form-control" id="file" name="file[]" multiple required>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-12">
                    <!-- Submit button to upload the selected forms -->
                    <button type="submit" class="btn btn-primary" name="upload-employee-handbook">Save Change</button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>
      </section>

    <?php
      }else{
        ?>
          <section>
            <div class="col-12">
              <div class="card recent-sales overflow-auto">
                <div class="card-body">
                  <h5 class="card-title">List of Document</span></h5>
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">No</th>
                        <th scope="col">Name</th> 
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        // Query to select employee handbook from the database for handbook company with ID '2'
                        $ctg = mysqli_query($link, "SELECT * FROM employee_handbook WHERE handbook_company='2'");
                        $count = 0;

                        // Check if there are rows in the result set
                        if(mysqli_num_rows($ctg) > 0){
                          while($row = mysqli_fetch_array($ctg)){
                            $count++;
                           
                          
                      ?>

                      <!-- Displaying each row in the table with form details -->
                      <tr id="<?php echo $row['eh_id'] ?>">
                        <th scope="row"><?php echo $count; ?></th>
                       
                        <!-- Link to the document page with the form's ID as a parameter -->
                        <td><a href="document-intralogyc.php?id=<?php echo $row['eh_id']; ?>"><?php echo $row['eh_name'] ?></a></td>
                       
                        
                      </tr>
                      
                      <?php
                          }
                        }else{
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

  </main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>