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

  // Get user ID from the session
  $user = $_GET['user'];

?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Company Forms</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="company-forms-intralogyc.php">Company Forms</a></li>
          <li class="breadcrumb-item active">Form</li>

        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">
              <?php
                // Get the employee handbook ID from the URL
                $id = $_GET['id'];

                // Query to retrieve information about the employee handbook file
                $file_eh = mysqli_query($link, "SELECT * FROM employee_handbook WHERE eh_id='$id' LIMIT 1");

                // Check if there is at least one row in the result set
                if(mysqli_num_rows($file_eh) > 0){
                  // Loop through the result set
                  while($row = mysqli_fetch_array($file_eh)){
                    // Check if the 'eh_name' column has a value
                    if($row['eh_name']){
                      // Construct the file path for the employee handbook file
                      $fileeh = "employee_handbook/" . $row['eh_name'];
                    }else{
                      // Set an empty file path if 'eh_name' is not available
                      $fileeh = "";
                    }
                
              ?>

                <!-- Display an iframe to show the employee handbook file -->
                <iframe src="<?php echo $fileeh; ?>" width="100%" height="1200px"></iframe>

              <?php
                    }
                }else{
                    // Display a message if no file is available
                    echo "<br> No File Available !";
                }
              ?>

            </div>
          </div>
        </div>
      </div>
    </section>
             
  </main><!-- End #main -->

<?php
  // Including the footer to display footer content
  include('footer.php');
?>