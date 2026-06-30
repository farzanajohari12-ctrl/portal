<?php
  // Include the database connection file
  require_once 'database/db.php';
  
  // Get user information from the session
  $id = $_SESSION["id"];
  $user = $_SESSION['form_userid'];

  // Retrieve user details from the 'user' table
  $sql ="SELECT * FROM user WHERE id='".$id."'";
  $res = mysqli_query($link, $sql);
  $row=mysqli_fetch_array($res);
  $role = $row["role"];

  // Count the number of users with role '2'
  $cUser = "SELECT * FROM user WHERE role='2'";
  $resultcUser = mysqli_query($link, $cUser);
	$cUserC = mysqli_num_rows($resultcUser);

  // Retrieve the latest employee handbook information for the current user
  $select1 ="SELECT * FROM employee_handbook JOIN user ON employee_handbook.handbook_company=user.companyidd WHERE id='$id' ORDER BY eh_id DESC LIMIT 1";
  $sql1 = mysqli_query($link, $select1);
  $row1 = mysqli_fetch_assoc($sql1);

  // Retrieve the latest email signature for the current user
  $select_email_signature ="SELECT * FROM email_signature JOIN user ON email_signature.signature_company=user.companyidd WHERE id='$id' ORDER BY es_id DESC LIMIT 1";
  $sql_email_signature = mysqli_query($link, $select_email_signature);
  $row_email_signature = mysqli_fetch_assoc($sql_email_signature);
  
?>

 
  <aside id="sidebar" class="sidebar">
    <!-- ======= Sidebar for ADMIN ======= -->
    <?php
    if($role == "1"){
      ?>
        <ul class="sidebar-nav" id="sidebar-nav">
          <li class="nav-item">
            <a class="nav-link " href="index">
            <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
          </li><!-- End Dashboard Nav -->

          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-gear"></i><span>System Settings</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="ldap-setting">
                  <i class="bi bi-circle"></i><span>LDAP Settings</span>
                </a>
              </li>
              <li>
                <a href="email-setting">
                  <i class="bi bi-circle"></i><span>Email Setting</span>
                </a>
              </li>
              <li>
                <a href="theme">
                  <i class="bi bi-circle"></i><span>Theme</span>
                </a>
              </li>          
            </ul>
          </li><!-- End system setting Nav -->
        
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#category-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-app"></i><span>Applications</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="category-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="category">
                  <i class="bi bi-bookmark-plus"></i><span>Category List</span>
                </a>
              </li>
              <li>
                <a href="list-product">
                  <i class="bi bi-app"></i><span>Applications List</span>
                </a>
              </li>
              <li>
                <a href="group-product">
                  <i class="bi bi-collection"></i><span>Application Groups</span>
                </a>
              </li>
            </ul>
          </li><!-- End Apps Nav -->   
        
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#user-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-person"></i><span>User Settings</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="user-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="user">
                  <i class="bi bi-circle"></i><span>Users </span>
                </a>
              </li>
              <li>
                <a href="admin">
                  <i class="bi bi-circle"></i><span>Admin</span>
                </a>
              </li>
              <li>
                <a href="awaiting-approval">
                  <i class="bi bi-circle"></i><span>Awaiting Approval</span>
                </a>
              </li>
            </ul>
          </li><!-- End user setting Nav -->   

          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#company-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-list"></i><span>Employee</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="company-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="fronix_sdn_bhd">
                  <i class="bi bi-circle"></i><span>Fronix Sdn Bhd</span>
                </a>
              </li>
              <li>
                <a href="intra_logyc_sdn_bhd">
                  <i class="bi bi-circle"></i><span>IntraLogyc Sdn Bhd</span>
                </a>
              </li>
              <li>
                <a href="1st_mical_solution_sdn_bhd">
                  <i class="bi bi-circle"></i><span>1st Mical Solution Sdn Bhd</span>
                </a>
              </li>
            </ul>
          </li><!-- End employee Nav -->  

          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#handbook-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-list"></i><span>Company Forms</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="handbook-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="company-forms-fronix">
                  <i class="bi bi-circle"></i><span>Fronix Sdn Bhd</span>
                </a>
              </li>
              <li>
                <a href="company-forms-intralogyc">
                  <i class="bi bi-circle"></i><span>IntraLogyc Sdn Bhd</span>
                </a>
              </li>
              <li>
                <a href="company-forms-1st-mical-solution">
                  <i class="bi bi-circle"></i><span>1st Mical Solution Sdn Bhd</span>
                </a>
              </li>
            </ul>
          </li><!-- End company Forms Nav -->  

        </ul>

        <!-- ======= Sidebar for USERS ======= -->
      <?php
    }else if($role == "2"){
      ?>
        <ul class="sidebar-nav" id="sidebar-nav">

          <li class="nav-item">
            <a class="nav-link " href="index">
              <i class="bi bi-grid"></i>
            
              <span>Dashboard</span>
            </a>
          </li><!-- End Dashboard Nav -->

          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-person"></i><span>Personal</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="details">
                  <i class="bi bi-circle"></i><span>Profile Details</span>
                </a>
              </li>
            </ul>
          </li>
          <!-- End profile details Nav -->

          <li class="nav-item">
            <a class="nav-link collapsed" href="employee-detail.php?user=<?php echo $user; ?>">
              <i class="bi bi-list"></i><span>Employee Forms</span>
            </a>
          </li>
          <!-- End employee form Nav -->

          <li class="nav-item">
            <?php
              if($row1['handbook_company'] == "1"){
                ?>
                  <a class="nav-link collapsed" href="company-forms-fronix.php?user=<?php echo $user; ?>">
                    <i class="bi bi-book"></i><span>Company Forms</span>
                  </a>
                <?php
              }else if($row1['handbook_company'] == "2"){
                ?>
                <a class="nav-link collapsed" href="company-forms-intralogyc.php?user=<?php echo $user; ?>">
                    <i class="bi bi-book"></i><span>Company Forms</span>
                  </a>
                <?php

              }else if($row1['handbook_company'] == "3"){
                ?>
                <a class="nav-link collapsed" href="company-forms-1st-mical-solution.php?user=<?php echo $user; ?>">
                    <i class="bi bi-book"></i><span>Company Forms</span>
                  </a>
                <?php

              }
            ?>
          </li>
          <!-- End company form Nav -->
          
        </ul>

      <?php
    }
    ?>
  </aside><!-- End Sidebar-->