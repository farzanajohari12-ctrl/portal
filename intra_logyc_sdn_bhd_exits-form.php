<?php
  // Include header, sidebar, and database connection
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

?>
  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>Intra Logyc Sdn Bhd</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Staff</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- user list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">

          <div class="card-body">
            <!-- Card title -->
            <h5 class="card-title">List of Staff</span></h5>

            <!-- Staff table -->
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

                  // Fetch data from the database for users with role 2, company id 2, and status 1
                  $result = mysqli_query($link, "SELECT * FROM user JOIN form_1 ON user.form_userid=form_1.user_id_f1 JOIN form_2 ON form_2.user_id_f2=user.form_userid WHERE role = '2' AND companyidd = '2' AND status = '1'");
                  $count = 0;

                  while($rowu = mysqli_fetch_array($result)){
                    $array_inserted = array();
                      $count++;
                    
                ?>
                <tr>
                  <td scope="row"><?php echo $count; ?></td>
                  <td><?php echo $rowu['staffid_f1'] ?></td>
                  <td><?php echo $rowu['username'] ?></td>
                  <td><?php echo $rowu['name'] ?> <?php echo $rowu['lastname'] ?></td>
                  <td><?php echo $rowu['designation_f2'] ?></td>
                  <td><?php echo $rowu['phone'] ?></td>
                  <td><?php echo $rowu['email'] ?></td>
                  <td>
                    <ol>
                      <li style="font-size: 15px; line-height: 1.5em;"><a href="asset_return_form.php?user=<?php echo $rowu['form_userid']; ?>">Asset Return Form</a> <a style="color: black;" href="print/asset_return_form_intralogyc.php?user=<?php echo $rowu['form_userid']; ?>" target="_blank">[Print]</a></li>
                      <li style="font-size: 15px; line-height: 1.5em;"><a href="resignation-letter-template.php?user=<?php echo $rowu['form_userid']; ?>">Resignation Letter Template</a> <a style="color: black;" href="print/resignation-letter-intralogyc.php?user=<?php echo $rowu['form_userid']; ?>" target="_blank">[Print]</a></li>  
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
  // Include footer file
  include('footer.php');
?>

