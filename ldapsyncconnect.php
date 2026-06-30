<?php
  // Include header and sidebar
  include('header.php');
  include('sidebar.php');

  // Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

  require_once "database/db.php"; // Database connection file
  $id = $_SESSION['id']; // Retrieving session ID

  // Edit ldap setting
  if(isset($_POST['edit'])){

    $server = $_POST['server'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $basedn = $_POST['basedn'];
  
    // Update LDAP settings in the database
    $update1 = "UPDATE ldap_setting SET setting_value='$server' where setting_name='LDAP_SERVER'";
    $sql1 = mysqli_query($link, $update1);
  
    $update2 = "UPDATE ldap_setting SET setting_value='$username' where setting_name='LDAP_USERNAME'";
    $sql2 = mysqli_query($link, $update2);
  
    $update3 = "UPDATE ldap_setting SET setting_value='$password' where setting_name='LDAP_PASSWORD'";
    $sql3 = mysqli_query($link, $update3);
  
    $update4 = "UPDATE ldap_setting SET setting_value='$basedn' where setting_name='LDAP_BASEDN'";
    $sql4 = mysqli_query($link, $update4);

    if($sql1){
      // Redirect to if the update is successful
      $_SESSION['status'] = "Data Saved Successfully";
      $_SESSION['status_code'] = "success";
      header("location: ldap-setting.php");

    }else{
      header('location: index.php');
    }

  }

?>

  <main id="main" class="main">
    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>LDAP Settings</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">System Settings</li>
          <li class="breadcrumb-item active">LDAP Testing</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body pt-3">
              <?php
                $select1 ="SELECT * FROM ldap_setting WHERE setting_name='LDAP_USERNAME'";
                $sql1 = mysqli_query($link, $select1);
                $row1 = mysqli_fetch_assoc($sql1);

                $select11 ="SELECT * FROM ldap_setting WHERE setting_name='LDAP_PASSWORD'";
                $sql11 = mysqli_query($link, $select11);
                $row11 = mysqli_fetch_assoc($sql11);

                $select111 ="SELECT * FROM ldap_setting WHERE setting_name='LDAP_SERVER'";
                $sql111 = mysqli_query($link, $select111);
                $row111 = mysqli_fetch_assoc($sql111);

                $select2 ="SELECT * FROM ldap_setting WHERE setting_name='LDAP_BASEDN'";
                $sql2 = mysqli_query($link, $select2);
                $row2 = mysqli_fetch_assoc($sql2);

                $ldap_columns = NULL;
                $ldap_connection = NULL;
                $ldap_password = trim($row11['setting_value']);

                $ldap_username = trim($row1['setting_value']);

                if($row111['setting_value'] !="" && $ldap_password !="" && $ldap_username !="") 
                {  
                  
                  $ldap_connection = ldap_connect(trim($row111['setting_value']));

                  if (FALSE === $ldap_connection){
                  echo ("<p>Failed to connect to the LDAP server</p>");
                  }
                  
                  ldap_set_option($ldap_connection, LDAP_OPT_PROTOCOL_VERSION, 3) or die('Unable to set LDAP protocol version');
                  ldap_set_option($ldap_connection, LDAP_OPT_REFERRALS, 0); // We need this for doing an LDAP search.

                  if (TRUE !== @ldap_bind($ldap_connection, $ldap_username, $ldap_password)){
                  echo ('<p>Failed to bind to LDAP server.</p>');
                  }
                  else{
                  echo ('<p>Connected to LDAP server.</p>');
                  }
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