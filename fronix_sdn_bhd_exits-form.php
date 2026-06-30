<?php
  // Include the header and sidebar files
  include('header.php');
  include('sidebar.php');

  // Include the database connection file
  include_once 'database/db.php';

?>
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Fronix Sdn Bhd</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Staff</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- User list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">

          <div class="card-body">
            <h5 class="card-title">List of Staff</span></h5>

            <!-- User List Table -->
            <table id="myT" class="table datatable">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Staff ID</th>
                  <th scope="col">Username</th>
                  <th scope="col">Full Name</th>
                  <th scope="col">Designation</th>
                  <th scope="col">Mobile</th>
                  <th scope="col">Email</th>
                  <th scope="col">List of Form</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  // Fetch user data from the database
                  $result = mysqli_query($link, "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 JOIN form_2 ON form_2.user_id_f2=user.form_userid WHERE role = '2' AND companyidd = '1' AND status = '1'");
                  $count = 0;

                  // Loop through the results and display user information
                  while($rowu = mysqli_fetch_array($result)){
                    $array_inserted = array();
                      $count++;
                    
                ?>
                <tr>
                  <!-- Display user information in a table row -->
                  <td scope="row"><?php echo $count; ?></td>
                  <td><?php echo $rowu['staffid_f1'] ?></td>
                  <td><?php echo $rowu['username'] ?></td>
                  <td><?php echo $rowu['name'] ?> <?php echo $rowu['lastname'] ?></td>
                  <td><?php echo $rowu['designation_f2'] ?></td>
                  <td><?php echo $rowu['phone'] ?></td>
                  <td><?php echo $rowu['email'] ?></td>
                  <td>
                    <ol>
                      <!-- Asset Return Form link with Print option -->
                      <li style="font-size: 15px; line-height: 1.5em;"><a href="asset_return_form.php?user=<?php echo $rowu['form_userid']; ?>">Asset Return Form</a> <a style="color: black;" href="print/asset_return_form_fronix.php?user=<?php echo $rowu['form_userid']; ?>" target="_blank">[Print]</a></li>

                      <!-- Resignation Letter Template link with Print option -->
                      <li style="font-size: 15px; line-height: 1.5em;"><a href="resignation-letter-template.php?user=<?php echo $rowu['form_userid']; ?>">Resignation Letter Template</a> <a style="color: black;" href="print/resignation-letter-fronix.php?user=<?php echo $rowu['form_userid']; ?>" target="_blank">[Print]</a></li>
                    </ol>  
                  </td>
                </tr>
                <?php
                  }
                ?>
                
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?php
  // Include the footer file to display the footer content
  include('footer.php');
?>

