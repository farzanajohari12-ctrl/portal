<?php
  // Include header, sidebar, define file
  include('header.php');
  include('sidebar.php');
  include 'define.php';

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  $user = $_GET['user'];  // Assuming you are working with an integer value
?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Resignation Letter</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="employee-detail.php?user=<?php echo $user; ?>">Employee Details</a></li>
          <li class="breadcrumb-item active">Resignation Letter</li>

        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">
              <?php
                $id = $_GET['user'];
                
                // Query to fetch the latest uploaded resignation letter file for the user
                $file_eh = mysqli_query($link, "SELECT * FROM letter_resignation_upload WHERE userid_resign='$id' ORDER BY resignation_letter_id DESC LIMIT 1");
                
                // Check if there are rows in the result set
                if(mysqli_num_rows($file_eh) > 0){
                  while($row = mysqli_fetch_array($file_eh)){
                    // Check if the 'file_name' column has a value
                    if($row['file_name']){
                      $fileeh = "resignation_letter/" . $row['file_name'];
                    }else{
                      $fileeh = ""; // Set $fileeh to an empty string if 'file_name' is empty
                    }
                
              ?>
              <!-- Embed an iframe to display the file -->
              <iframe src="<?php echo $fileeh; ?>" width="100%" height="1200px"></iframe>

              <?php
                  }
                }else{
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
  // Include footer file
  include('footer.php');
?>