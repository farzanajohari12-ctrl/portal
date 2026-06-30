<?php
  // Include header, sidebar, database connection file
  include('header.php');
  include('sidebar.php');
  include_once 'database/db.php';

  //Check if the user is logged in, if not then redirect him to login page
  if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
  }

?>
  <main id="main" class="main">

    <!-- Start Page Title -->
    <div class="pagetitle">
      <h1>List of Applications</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">List of Applications</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section>
      <!-- Group list -->
      <div class="col-12">
        <div class="card recent-sales overflow-auto">
          <div class="card-body">
            <!-- Heading and "Add Applications" button -->
            <h5 class="card-title">List of Applications</span></h5>
            <div style="text-align: right;">
              <a href="#add-app" type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add Applications</a>
            </div>

            <!-- Table displaying application information -->
            <table id="example" class="table table-hover table-borderless datatable">
              <thead>
                <!-- Table header row -->
                <tr>
                  <th scope="col">No</th>
                  <th></th>
                  <th scope="col">Applications Name</th>
                  <th scope="col">Description</th>
                  <th scope="col">URL</th>
                  <th scope="col">Category</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  // Fetching application data from the database
                  $listg = mysqli_query($link, "SELECT * FROM product JOIN category ON product.category_id=category.c_id ORDER BY p_id DESC");
                  $count = 0;

                  // Checking if there are rows in the result set
                  if(mysqli_num_rows($listg) > 0){
                    while($row = mysqli_fetch_array($listg)){
                      $count++;
                      $img = "img/" . $row['p_img'];
                    
                ?>
                <!-- Table row for each application -->
                <tr id="<?php echo $row['p_id'] ?>">
                  <th scope="row"><?php echo $count; ?></th>
                  <td><img class="rounded-circle profile-user" src="<?php echo $img; ?>" style="width: 50px; height; 50px;"></td>
                  <td><?php echo $row['p_name'] ?></td>
                  <td><?php echo $row['description'] ?></td>
                  <td style="width:350px; word-break:break-all;"><?php echo $row['link'] ?></td>
                  <td><?php echo $row['c_name'] ?></td>
                  <td>
                    <!-- Edit, Delete, and Copy buttons for each application -->
                    <a class="btn btn-success font-button" title="edit" data-bs-toggle="modal" data-bs-target="#basicModal<?php echo $row['p_id'] ?>" href="#"><i class="bi bi-pencil-square"></i></a>
                   
                    <input type="hidden" class="delete_id_value_p_img" value="<?php echo $row['p_id']; ?>">
                    <a href="javascript:void(0)" onClick="deletelistproduct(<?php echo $row['p_id']; ?>)" type="button" class="btn btn-danger font-button delete_btn_ajax_p_img"><i class="bi bi-trash"></i></a>

                    <button data-consignmentId="<?php echo $row['p_id']; ?>" title="copy" class="btn btn-warning btn-packets font-button"><i class="bi bi-clipboard"></i></button>
                    
                  </td>
                </tr>

                <!-- Include modal for updating application details -->
                <?php include('product-update-modal.php'); ?>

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

    <section class="section">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <!-- Heading for the form -->
            <h5 class="card-title" id="add-app">Add Applications</h5>

            <!-- Form for adding applications -->
            <form method="post" action="process.php" enctype="multipart/form-data">
              <?php
                // Query to fetch categories from the database
                $query = "SELECT * FROM category WHERE c_name IS NOT NULL";
                $result = mysqli_query($link, $query);
              ?>

              <!-- Input field for Application Name -->
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Applications Name <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="text" name="pname" id="pname" class="form-control" required>
                </div>
              </div>

              <!-- Input field for URL -->
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">URL <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="url" name="link" id="link" class="form-control" required>
                </div>
              </div>
              
              <!-- Input field for Icon Image -->
              <div class="row mb-3">
                <label for="inputDate" class="col-sm-2 col-form-label">Icon Image <span class="required">*</span></label>
                <div class="col-sm-10">
                  <input type="file" name="uploadfile" id="uploadfile" class="form-control" required>
                </div>
              </div>
      
              <!-- Dropdown for selecting Category -->
              <div class="row mb-3">
                <label for="category" class="col-sm-2 col-form-label">Category <span class="required">*</span></label>
                <div class="col-sm-10">
                  <select required id="category" style="width: 100% !important;" name="category" class="form-select">
                    <option selected disabled value="">Choose...</option>
                    <?php while($row = mysqli_fetch_array($result)):;?>
                      <option value="<?php echo $row['c_id'];?>"><?php echo $row['c_name']; ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>
      
              <!-- Textarea for Description -->
              <div class="row mb-3">
                <label for="desc" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                  <textarea id="desc" name="desc" class="form-control" name="desc" rows="3" cols="50"></textarea>
                </div>
              </div>

              <!-- Submit button for form submission -->
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label"></label>
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary" name="upload-img-product">Save Changes </button>
                </div>
              </div>

            </form>

          </div>
        </div>
      </div>
    </section>
    
  </main><!-- End #main -->

<?php
  // Include footer file
  include('footer.php');
?>

